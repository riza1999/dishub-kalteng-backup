# Deploy ke server

Panduan memasang aplikasi Dishub Kalteng (website + Pelaporan Transportasi) di server Linux baru, lengkap dengan
data awal: Simpul, Tempat, riwayat Nataru 2025/26 dari Excel, serta akun Admin dan Operator Simpul.

Perintah di bawah ditulis untuk Ubuntu 22.04/24.04 + Nginx + MySQL/MariaDB. Sesuaikan bila memakai distro atau
web server lain. Konfigurasi Nginx dan Supervisor di bawah adalah templat umum Laravel dan belum diuji di server Dishub.

## 1. Kebutuhan server

| Komponen | Versi | Catatan |
|---|---|---|
| PHP | 8.3 atau lebih baru (dikembangkan di 8.4) | ekstensi: `bcmath ctype curl dom fileinfo gd intl mbstring mysql openssl pdo tokenizer xml zip` |
| Composer | 2.x | |
| MySQL / MariaDB | 8.x / 10.6+ | |
| Node.js | 20+ | hanya untuk `npm run build`; boleh build di laptop lalu unggah `public/build` |
| Nginx | | document root harus `public/` |

## 2. Ambil kode dan pasang dependensi

```bash
sudo mkdir -p /var/www/dishub-kalteng && sudo chown $USER: /var/www/dishub-kalteng
git clone git@github.com:riza1999/dishub-kalteng-backup.git /var/www/dishub-kalteng
cd /var/www/dishub-kalteng
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

`npm run build` menghasilkan `public/build` (dua entri: website Livewire dan Pelaporan React).

## 3. Database dan `.env`

```sql
CREATE DATABASE dishub_kalteng CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dishub'@'localhost' IDENTIFIED BY 'GANTI-PASSWORD-KUAT';
GRANT ALL PRIVILEGES ON dishub_kalteng.* TO 'dishub'@'localhost';
```

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alamat-resmi-situs

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dishub_kalteng
DB_USERNAME=dishub
DB_PASSWORD=GANTI-PASSWORD-KUAT

# Email Superadmin (login website). Dipakai sekali oleh seeder di langkah 4.
SEED_SUPERADMIN_EMAIL=email-superadmin@instansi
```

> `.env.example` saat ini punya spasi di depan baris `DB_HOST` sampai `DB_PASSWORD`. Hapus spasi itu di `.env`,
> kalau tidak, nilainya tidak terbaca.

Sesi, cache, dan antrean memakai tabel database (`SESSION_DRIVER=database`, `CACHE_STORE=database`,
`QUEUE_CONNECTION=database`), jadi tidak perlu Redis. Aplikasi tidak memakai pekerjaan antrean untuk fitur Pelaporan,
jadi worker antrean tidak wajib.

## 4. Migrasi dan data awal

```bash
php artisan migrate --force
php artisan db:seed --class=ProduksiSeeder --force
```

**Jangan** menjalankan `php artisan db:seed` tanpa `--class`: `DatabaseSeeder` membuat akun `superadmin@gmail.com`
dan `admin@gmail.com` berpassword `123456`. Jangan pula menjalankan `DataDummyPelaporanSeeder` di produksi: seeder itu
membuat data karangan dan menimpa Laporan Harian pada tanggal Nataru.

`ProduksiSeeder` aman dijalankan ulang dan mengisi:

| Data | Isi |
|---|---|
| Peran | `superadmin`, `admin`, `admin-pelaporan`, `operator-simpul` |
| Wilayah | 38 provinsi dan 514 kabupaten/kota (dari migrasi) |
| Tempat | daftar baku asal/tujuan (bandara, pelabuhan, terminal, desa) dari `TempatSeeder` |
| Simpul | 15 Simpul awal + **Terminal Sanggu Buntok** (ada di Excel Nataru, belum di 15 awal) = 16 |
| Periode Pemantauan | **Nataru 2025/26**: 18 Des 2025 – 5 Jan 2026, Hari-H 25 Des 2025 |
| Riwayat | Laporan Harian dan Perjalanan Nataru 2025/26 untuk 11 Simpul yang punya data di Excel |
| Akun | `superadmin` (bila `SEED_SUPERADMIN_EMAIL` diisi), `adminpelaporan`, dan satu operator per Simpul |
| Website | visi dan misi awal (hanya bila tabel masih kosong) |

### Akun yang dibuat

Password **diacak (12 karakter) dan ditampilkan sekali** di layar saat seeder berjalan. Salin tabelnya ke pengelola
kata sandi, bagikan ke masing-masing pemilik, lalu minta mereka mengganti password setelah login pertama
(halaman `/pelaporan/password`). Menjalankan seeder lagi tidak mengubah atau menampilkan ulang password
akun yang sudah ada. Bila lupa, reset lewat Admin Pelaporan atau:

```bash
php artisan tinker --execute="App\Models\User::where('username','operator-udara-pky')->update(['password'=>Hash::make('PASSWORD-BARU')]);"
```

| Username | Peran | Login lewat |
|---|---|---|
| `superadmin` | superadmin: mengelola Admin Pelaporan, plus modul website | `/login-pelaporan` (username) dan `/akses-internal` (email) |
| `adminpelaporan` | Admin Pelaporan: kelola Simpul, Tempat, Periode, Operator, semua Laporan Harian | `/login-pelaporan` |
| `operator-udara-pky`, `operator-udara-smq`, `operator-udara-pkn`, `operator-udara-hms`, `operator-udara-tbs`, `operator-udara-kkr`, `operator-udara-klp`, `operator-udara-sgu`, `operator-udara-pcu` | Operator Simpul bandara | `/login-pelaporan` |
| `operator-laut-kumai`, `operator-laut-sampit`, `operator-laut-bahaur` | Operator Simpul pelabuhan | `/login-pelaporan` |
| `operator-darat-pky`, `operator-darat-pbun`, `operator-darat-smpt`, `operator-darat-buntok` | Operator Simpul terminal | `/login-pelaporan` |

Satu Simpul boleh punya beberapa operator tambahan: buat dari menu Operator di Pelaporan.

## 5. Penyelesaian

```bash
php artisan storage:link          # foto Dokumentasi dan unggahan website
# Izin tulis untuk dua pemakai sekaligus: pemakai deploy (yang menjalankan artisan/composer) dan PHP-FPM (www-data).
# Hanya `chown www-data` membuat artisan gagal ("Permission denied" di storage/logs/laravel.log).
sudo apt install -y acl
sudo setfacl -R  -m u:$USER:rwX -m u:www-data:rwX storage bootstrap/cache
sudo setfacl -dR -m u:$USER:rwX -m u:www-data:rwX storage bootstrap/cache

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

Jalankan `db:seed` (langkah 4) **sebelum** `config:cache`; setelah itu `env()` tidak lagi terbaca dari `.env`.

### Nginx (templat)

```nginx
server {
    listen 80;
    server_name alamat-resmi-situs;
    root /var/www/dishub-kalteng/public;
    index index.php;
    client_max_body_size 20M;   # unggah foto Dokumentasi

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;   # sesuaikan versi PHP
    }
    location ~ /\.(?!well-known) { deny all; }
}
```

Pasang HTTPS (mis. `certbot --nginx`) sebelum dibuka ke publik, karena login mengirim password.

## 6. Cek hasil

```bash
php artisan about --only=environment
php artisan tinker --execute="echo App\Models\LaporanHarian::count().' laporan, '.App\Models\Perjalanan::count().' perjalanan';"
```

Harus muncul **209 laporan** (11 Simpul × 19 hari). Lalu buka:

1. `/dashboard-transportasi` (dashboard publik): pilih Periode **Nataru 2025/26**; total bandara Tjilik Riwut berangkat 26.290 dan datang 23.534 penumpang.
2. `/login-pelaporan`: masuk sebagai `adminpelaporan`, lalu sebagai satu operator (harus langsung melihat Laporan Harian Simpulnya).

## 7. Data historis dari Excel

Sumber: `DATA NATARU 2025_26.xlsx`, diekstrak ke `database/data/nataru-2025-26.json` (sudah di repositori; server tidak
butuh Excel maupun Python). Cakupan tanggal H-7 sampai H+11 (18 Des 2025 – 5 Jan 2026).

| Simpul (kode Tempat) | Penumpang berangkat / datang | Perjalanan berangkat / datang | Kargo kg berangkat / datang |
|---|---|---|---|
| Bandara Tjilik Riwut (PKY) | 26.290 / 23.534 | 195 / 197 | 210.869 / 649.959 |
| Bandara H. Asan (SMQ) | 4.733 / 4.533 | 41 / 41 | 5.592 / 23.111 |
| Bandara Iskandar (PKN) | 15.508 / 14.574 | 122 / 122 | 11.251 / 13.505 |
| Bandara H. Muhammad Sidik (HMS) | 1.198 / 1.058 | 32 / 32 | – |
| Pelabuhan Kumai | 8.235 / 8.301 | 29 / 29 | – |
| Pelabuhan Sampit | 2.837 / 2.577 | 11 / 12 | – |
| Pelabuhan Bahaur | 196 / 284 | 0 / 0 (lihat catatan) | – |
| Terminal Tipe A WA Gara (PKY) | 10.772 / 10.121 | 426 / 404 | – |
| Terminal Tipe B Natai Suka (P.BUN) | 6.418 / 5.977 | 229 / 217 | – |
| Terminal Sanggu Buntok (BUNTOK) | 73 / 81 | 23 / 23 | – |
| Terminal Tipe C Patih Rumbih (SMPT) | 1.504 / 1.552 | 0 / 0 (lihat catatan) | – |

Bandara perintis (Tumbang Samba, Kuala Kurun, Kuala Pembuang, Sanggu, Puruk Cahu) dan Simpul tanpa baris di Excel
tidak punya riwayat; akunnya tetap dibuat.

### Cara data Excel dipetakan

- **Total** penumpang, kargo, dan jumlah Perjalanan (Armada) per Simpul, hari, dan arah mengikuti lembar
  `ANGKUTAN PESAWAT`, `KAPAL LAUT`, `ANGKUTAN BUS`. Total kargo mengikuti penjumlahan baris harian; baris TOTAL di
  Excel untuk beberapa Simpul berbeda dari penjumlahan harinya (mis. kargo H. Asan 5.437 di Excel vs 5.592 dari baris harian).
- **Tempat Lawan dan Persinggahan** dari lembar `OD PESAWAT`, `OD KAPAL LAUT`, `OD BUS Update`. Penumpang agregat dibagi
  menurut porsi tiap Rute (angka OD tidak selalu sama dengan agregat, mis. Bandara Iskandar sekitar 7% lebih tinggi;
  yang dipakai agregat).
- Satu Perjalanan per Rute, sisa Armada dibagi menurut porsi penumpang. Jika Rute berpenumpang lebih banyak daripada
  Armada hari itu, setiap Rute tetap mendapat satu Perjalanan.
- Semua Perjalanan berstatus **Normal**; Excel tidak mencatat Delay, Cancel, atau Divert. Kendaraan dan jam tidak ada di Excel, jadi kosong.
- Keterangan "Carter Flight HMS-BPN" di Excel disimpan sebagai Catatan Laporan Harian.

### Batasan yang perlu diketahui

- **Bandara Tjilik Riwut dan Terminal Patih Rumbih tidak punya Tempat Lawan**: lembar OD Excel kosong untuk keduanya.
  Perjalanannya tetap dihitung di total dan Armada, tetapi tidak muncul di analisis Rute/asal-tujuan. Admin Pelaporan
  perlu melengkapinya bila datanya ada.
- **Terminal Patih Rumbih, Pelabuhan Bahaur**: Excel mencatat penumpang tetapi Armada 0. Setiap hari yang berpenumpang
  diimpor sebagai satu Perjalanan (Armada 1) supaya penumpangnya tidak hilang.
- Rute **BTK–T.KNLN** (Terminal Buntok, 23 berangkat dan 20 datang): singkatan "T.KNLN" tidak ada di daftar Tempat dan
  tidak dikenali, jadi penumpangnya tidak diimpor. Tambahkan Tempat-nya dari menu Tempat bila artinya sudah dipastikan,
  lalu perbarui ekstraksi.
- **Nataru 2024/25 tidak diimpor**: Excel hanya memuat total penumpang per hari tanpa arah, Rute, atau Armada. Karena itu
  Periode Pembanding belum terisi. Total tahunan per moda ada di lembar `Sheet3` (2022/23 – 2025/26) tetapi tidak
  punya tempat di model data saat ini.
- Lembar `KOMBINASI MODA` dan `Sheet3` (rekap dan perbandingan tahunan) tidak diimpor; keduanya turunan dari data harian.

### Mengimpor ulang atau memperbarui dari Excel

```bash
python3 -m venv .venv && .venv/bin/pip install openpyxl
.venv/bin/python scripts/ekstrak_nataru_2025_26.py "/path/DATA NATARU 2025_26.xlsx"
php artisan db:seed --class=RiwayatNataru202526Seeder --force
```

Skrip mencetak total per Simpul dan peringatan bila angka OD berbeda jauh dari agregat. Seeder menimpa Laporan Harian
pada tanggal yang sama (Perjalanan dibuat ulang), jadi koreksi manual atas tanggal Nataru 2025/26 ikut hilang.

## 8. Setelah deploy: yang dikerjakan Admin Pelaporan

1. Login sebagai `adminpelaporan`, ganti password.
2. Buat Periode **Nataru 2026/27** (18 Des 2026 – 5 Jan 2027, Hari-H 25 Des 2026) dan pilih **Nataru 2025/26** sebagai Periode Pembanding.
3. Bagikan akun operator ke tiap Simpul; minta mengganti password.
4. Opsional: isi Jadwal Rutin tiap Simpul supaya operator bisa mengisi laporan sekali tekan.

## 9. Memperbarui aplikasi di server

```bash
/var/www/dishub-kalteng/scripts/deploy.sh
```

Skrip menjalankan: cek working tree bersih, `php artisan down`, `git pull --ff-only`, `composer install --no-dev`,
`npm ci && npm run build`, `migrate --force`, cache konfigurasi/rute/view/event, `php artisan up`, lalu restart PHP-FPM
(butuh `sudo` tanpa password untuk `systemctl restart php8.4-fpm`). Jika gagal sebelum migrasi, situs dibuka kembali
otomatis; jika gagal setelah migrasi, situs dibiarkan dalam mode maintenance supaya Anda memeriksanya dulu.

Variabel opsional (nilai bawaan di kurung): `APP_DIR` (`/var/www/dishub-kalteng`), `REMOTE` (`new-origin`),
`BRANCH` (`main`), `PHP_FPM` (`php8.4-fpm`), dan `BACKUP_DIR` (kosong). Bila `BACKUP_DIR` diisi, skrip membuat
`mysqldump` terkompresi sebelum migrasi:

```bash
BACKUP_DIR=/var/backups/dishub /var/www/dishub-kalteng/scripts/deploy.sh
```

Cadangkan juga folder `storage/app/public` (foto). Untuk membatalkan rilis: `git checkout <commit-lama>`, ulangi
composer/npm/cache; migrasi yang sudah jalan tidak dibatalkan otomatis, jadi pulihkan dari cadangan bila skema berubah.

## 10. Relay CCTV (MediaMTX)

Tab CCTV memutar video lewat relay MediaMTX di server yang sama (alasan dan pilihan lain: `docs/adr/0005-relay-cctv-mediamtx-on-demand.md`). Laravel mendaftarkan setiap CCTV ke relay lewat Control API. Path yang didaftarkan hilang saat relay restart, jadi systemd menjalankan `php artisan cctv:daftar-ulang-relay` setiap relay menyala.

### 10.1 Pasang MediaMTX dan ffmpeg

```bash
sudo apt install -y ffmpeg      # hanya dipakai CCTV yang "Transcode ke H.264" menyala
```

Unduh rilis `linux_amd64` terbaru dari https://github.com/bluenviron/mediamtx/releases, lalu:

```bash
tar -xzf mediamtx_*_linux_amd64.tar.gz mediamtx
sudo install -m 755 mediamtx /usr/local/bin/mediamtx
sudo mkdir -p /etc/mediamtx
mediamtx --version
```

### 10.2 `/etc/mediamtx/mediamtx.yml`

Ganti `IP-PUBLIK-SERVER` dengan IP publik server. Relay hanya boleh dijangkau dari luar lewat Nginx (WebRTC dan HLS) dan port UDP ICE.

```yaml
logLevel: info

# Setiap permintaan ditanyakan ke Laravel. Route ini hanya melayani pemanggil dari 127.0.0.1.
authMethod: http
authHTTPAddress: http://127.0.0.1:8081/internal/relay/otorisasi

# Control API: hanya dari mesin ini.
api: true
apiAddress: 127.0.0.1:9997

# RTSP hanya untuk ffmpeg transcode di mesin ini.
rtspAddress: 127.0.0.1:8554
rtmp: false
srt: false

hls: true
hlsAddress: 127.0.0.1:8888
hlsVariant: lowLatency

webrtc: true
webrtcAddress: 127.0.0.1:8889
webrtcLocalUDPAddress: :8189
webrtcAdditionalHosts:
  - IP-PUBLIK-SERVER

# Tidak ada path statis: Laravel menambahkannya lewat Control API.
paths: {}
```

### 10.3 Unit systemd `/etc/systemd/system/mediamtx.service`

Ganti `deploy` dengan pemakai yang menjalankan artisan (lihat langkah 5, izin tulis `storage`).

```ini
[Unit]
Description=MediaMTX relay CCTV
After=network-online.target
Wants=network-online.target

[Service]
ExecStart=/usr/local/bin/mediamtx /etc/mediamtx/mediamtx.yml
# Tunggu Control API siap, lalu daftarkan ulang semua CCTV aktif. Gagal di sini tidak mematikan relay.
ExecStartPost=-/bin/bash -c 'for i in $(seq 1 20); do curl -fs http://127.0.0.1:9997/v3/config/global/get >/dev/null && break; sleep 0.5; done; sudo -u deploy php /var/www/dishub-kalteng/artisan cctv:daftar-ulang-relay'
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now mediamtx
```

Karena `Restart=always`, relay yang jatuh langsung menyala lagi dan mendaftarkan ulang CCTV. Perintah daftar ulang aman dijalankan berulang kali (path yang sudah ada ditimpa) dan melewati CCTV nonaktif. Bila `sudo` untuk pemakai `deploy` meminta password, ubah `sudo -u deploy` menjadi `User=deploy` di bagian `[Service]` dan hapus `sudo -u deploy` dari baris `ExecStartPost`.

### 10.4 Nginx

Tambahkan ke server yang sudah ada (langkah 5). Semua endpoint video ada di bawah satu prefix, `/relay/`, di domain yang sama, jadi browser tidak butuh CORS atau port tambahan.

```nginx
    # WebRTC (WHEP) ke MediaMTX. Path asli: /cctv-{id}/whep
    location ~ ^/relay/(cctv-\d+(?:-main)?/(whep.*))$ {
        proxy_pass http://127.0.0.1:8889/$1$is_args$args;
        proxy_set_header Host $host;
        proxy_buffering off;
    }

    # HLS ke MediaMTX. Path asli: /cctv-{id}/index.m3u8 dan segmennya
    location ~ ^/relay/(cctv-\d+(?:-main)?/.*)$ {
        proxy_pass http://127.0.0.1:8888/$1$is_args$args;
        proxy_set_header Host $host;
        proxy_buffering off;
    }
```

Callback otorisasi memakai listener sendiri yang hanya terbuka di 127.0.0.1, supaya tidak tertahan pengalihan HTTPS atau `server_name`. Tambahkan server terpisah:

```nginx
server {
    listen 127.0.0.1:8081;
    root /var/www/dishub-kalteng/public;
    index index.php;

    location = /internal/relay/otorisasi { try_files $uri /index.php?$query_string; }
    location = /index.php {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;   # sesuaikan versi PHP
    }
    location / { return 404; }
}
```

```bash
sudo nginx -t && sudo systemctl reload nginx
```

### 10.5 Firewall

Buka satu port UDP untuk ICE WebRTC (nilai `webrtcLocalUDPAddress`). Port lain (`9997`, `8554`, `8888`, `8889`, `8081`) tidak boleh dibuka ke luar.

```bash
sudo ufw allow 8189/udp
```

Bila server berada di belakang NAT atau firewall penyedia (cloud), buka juga `8189/udp` di sana dan pastikan `webrtcAdditionalHosts` berisi IP yang terlihat dari luar.

### 10.6 Isian `.env`

```dotenv
RELAY_CCTV_API_URL=http://127.0.0.1:9997
RELAY_CCTV_BASE_URL=/relay
```

Keduanya sudah menjadi nilai bawaan. Jalankan `php artisan config:cache` bila Anda mengubahnya.

### 10.7 Cek relay berjalan

```bash
systemctl status mediamtx
journalctl -u mediamtx -n 50 --no-pager
curl -s http://127.0.0.1:9997/v3/config/paths/list     # harus memuat cctv-{id} untuk setiap CCTV aktif
cd /var/www/dishub-kalteng && php artisan cctv:daftar-ulang-relay
```

Uji ketahanan: `sudo systemctl restart mediamtx`, tunggu beberapa detik, lalu `paths/list` harus memuat CCTV aktif lagi. Terakhir buka `/pelaporan/cctv`; video harus tayang tanpa menyimpan ulang CCTV. Tabel di langkah 11 memuat gejala yang sering muncul.

Panduan ini sengaja tidak memuat IP, URL, atau kredensial DVR. URL RTSP diisi Admin Pelaporan lewat halaman CCTV dan disimpan terenkripsi.

## 11. Masalah umum

| Gejala | Sebab dan solusi |
|---|---|
| Halaman putih / 500 | Lihat `storage/logs/laravel.log`; periksa izin tulis `storage` dan `bootstrap/cache` |
| `artisan` gagal: `laravel.log could not be opened ... Permission denied` | pemakai deploy tidak boleh menulis `storage`. Jalankan perintah `setfacl` di langkah 5 (ganti `$USER` dengan nama pemakai bila lewat `sudo`) |
| `SQLSTATE ... Access denied` | `.env` salah, atau spasi di depan `DB_*`; jalankan `php artisan config:clear` |
| Tampilan berantakan, JS tidak jalan | `public/build` belum ada; jalankan `npm run build` |
| Foto Dokumentasi tidak tampil | `php artisan storage:link` belum dijalankan |
| Login "Akun Anda belum terikat ke Simpul" | operator tanpa `simpul_id`; ikat dari menu Operator |
| Seeder: "Akun adminpelaporan belum ada" | jalankan `ProduksiSeeder` (bukan `RiwayatNataru202526Seeder` sendirian) pada database kosong |
| Terkena blokir IP setelah salah login | middleware `block.ip` memblokir setelah 10 pelanggaran rate limit; hapus baris IP di tabel `rate_limit_logs` |
| CCTV hilang dari relay setelah restart, atau `cctv:daftar-ulang-relay` gagal | relay belum siap atau API salah. Cek `systemctl status mediamtx` dan `RELAY_CCTV_API_URL`, lalu jalankan ulang perintahnya |
| Video WebRTC tidak tayang tetapi HLS jalan | port UDP `8189` belum terbuka, atau `webrtcAdditionalHosts` bukan IP publik server |
