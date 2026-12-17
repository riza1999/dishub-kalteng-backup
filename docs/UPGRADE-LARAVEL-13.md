# Panduan Upgrade Laravel 12 ke Laravel 13 (Server Production)

Panduan ini untuk menerapkan upgrade Laravel 13 di server secara manual.
Perubahan kodenya sudah ada di repository (composer.json, composer.lock,
config/cache.php). Di server Anda tinggal menarik kode, memasang paket, dan
membersihkan cache.

Upgrade ini **tidak mengubah database**, jadi tidak ada migrasi yang perlu
dijalankan.

---

## 1. Ringkasan perubahan

| Paket | Sebelum | Sesudah |
|---|---|---|
| PHP (minimal) | 8.2 | **8.3** |
| laravel/framework | 12.30 | **13.48** |
| laravel/tinker | 2.10 | **3.2** |
| livewire/livewire | 3.6.4 | **3.8.15** (masih Livewire 3) |
| spatie/laravel-permission | 6.21 | **6.25** (masih versi 6) |
| phpunit/phpunit (dev) | 11.5 | 12.5 |
| nunomaduro/collision (dev) | 8.8 | 8.9 |

File yang berubah di repository:

- `composer.json`: batas versi paket di atas.
- `composer.lock`: versi persis yang sudah diuji.
- `config/cache.php`: tambahan `'serializable_classes' => false` (opsi
  keamanan baru di Laravel 13).

Bagian aplikasi yang **tidak perlu diubah** (sudah dicek):

- CSRF: di Laravel 13 middleware `VerifyCsrfToken` berganti nama menjadi
  `PreventRequestForgery` dan sekarang juga memeriksa header `Sec-Fetch-Site`.
  Aplikasi ini tidak memakai nama lama itu secara langsung. Form login
  Livewire sudah diuji dan tetap berjalan.
- `upsert()` di MySQL: aplikasi ini tidak memakainya.
- Cache: aplikasi hanya menyimpan angka atau array (rate limiter, cache
  permission Spatie), jadi aman dengan `serializable_classes => false`.

---

## 2. Persiapan sebelum upgrade

### 2.1 Cek versi PHP di server

```bash
php -v
```

Versinya harus **8.3 atau lebih baru**. Jika masih 8.2 atau lebih rendah,
upgrade PHP dulu (lihat bagian 6). Pastikan juga PHP yang dipakai web server
(PHP-FPM/Apache) versinya sama, bukan hanya PHP di command line:

```bash
php-fpm8.3 -v        # atau sesuai nama service di server
```

Ekstensi PHP yang dibutuhkan Laravel 13: ctype, curl, dom, fileinfo, filter,
hash, mbstring, openssl, pcre, pdo (pdo_mysql), session, tokenizer, xml.
Cek dengan:

```bash
php -m
```

### 2.2 Cek versi Composer

```bash
composer --version
```

Gunakan Composer 2.x. Jika masih versi 1, jalankan `composer self-update --2`.

### 2.3 Backup

Lakukan backup sebelum mulai, supaya bisa kembali jika ada masalah:

```bash
cd /path/ke/aplikasi

# Backup database
mysqldump -u USER -p NAMA_DATABASE > ~/backup-db-$(date +%F).sql

# Backup folder aplikasi (tanpa vendor dan node_modules supaya kecil)
tar --exclude=vendor --exclude=node_modules -czf ~/backup-app-$(date +%F).tar.gz .

# Catat commit yang sedang aktif, untuk rollback
git rev-parse HEAD > ~/commit-sebelum-upgrade.txt
```

---

## 3. Langkah upgrade

Jalankan dari folder aplikasi di server.

### 3.1 Aktifkan maintenance mode

```bash
php artisan down
```

### 3.2 Ambil kode terbaru

```bash
git pull origin main
```

### 3.3 Hapus file cache lama

Dulu isi folder `bootstrap/cache` (`config.php`, `routes-v7.php`,
`packages.php`, `services.php`, `events.php`) ikut ter-commit. Sekarang file
itu sudah dikeluarkan dari git dan di-ignore, sehingga `git pull` di langkah
3.2 biasanya sudah menghapusnya. File cache lama dibuat oleh Laravel 12, dan
`config.php` bisa berisi path dari komputer developer. Untuk memastikan,
hapus sisanya sebelum memasang paket baru supaya Laravel 13 membuat ulang
cache yang benar:

```bash
rm -f bootstrap/cache/*.php
```

### 3.4 Pasang paket Composer

Gunakan `install`, bukan `update`, supaya versi yang terpasang sama persis
dengan yang sudah diuji di `composer.lock`:

```bash
composer install --no-dev --optimize-autoloader
```

Jika muncul error *"Your requirements could not be resolved"* atau
*"requires php ^8.3"*, berarti PHP di server belum 8.3. Kembali ke bagian 2.1.

### 3.5 Build asset frontend

Folder `public/build` tidak ada di repository (masuk `.gitignore`), jadi
asset harus di-build di server atau di-upload dari komputer lokal.

Jika server punya Node.js (versi 20.19+ atau 22.12+, kebutuhan Vite 7):

```bash
npm ci
npm run build
```

Jika server tidak punya Node.js: jalankan `npm run build` di komputer lokal,
lalu upload folder `public/build` ke server.

> Catatan: Tailwind dan Swiper sekarang hanya dimuat dari build Vite (CDN
> sudah dihapus di commit `0149a6d`). Tanpa `public/build` yang baru,
> slider di landing dan halaman error tidak akan tampil dengan benar.

### 3.6 Bersihkan dan bangun ulang cache

```bash
php artisan optimize:clear
php artisan optimize
```

`optimize` membuat cache config, route, event, dan view. Jika setelah
langkah ini ada error terkait route atau config, jalankan
`php artisan optimize:clear` saja, tanpa `optimize`, lalu cek lagi.

### 3.7 Restart service

```bash
# Restart worker queue (QUEUE_CONNECTION=database)
php artisan queue:restart

# Restart PHP-FPM supaya OPcache memuat kode baru (sesuaikan nama service)
sudo systemctl restart php8.3-fpm
```

Jika queue dijalankan lewat Supervisor:

```bash
sudo supervisorctl restart all
```

### 3.8 Matikan maintenance mode

```bash
php artisan up
```

---

## 4. Pengecekan setelah upgrade

```bash
php artisan about --only=environment
```

Pastikan `Laravel Version` menunjukkan **13.x** dan `PHP Version` 8.3 atau
lebih baru.

Lalu cek di browser:

- [ ] Halaman utama (`/`): slider hero dan slider berita bergeser normal.
- [ ] `/blog` dan halaman detail berita.
- [ ] `/galery/foto` dan `/galery/video`.
- [ ] Halaman login (`/akses-internal?key=...`): login dengan akun admin
      berhasil, tidak muncul error **419 Page Expired**.
- [ ] Dashboard Admin dan SuperAdmin: menu sesuai role, bisa membuat dan
      mengedit berita.
- [ ] Upload gambar di blog/galeri.
- [ ] Halaman yang tidak ada menampilkan halaman 404 custom.

Pantau log selama beberapa menit pertama:

```bash
tail -f storage/logs/laravel.log
```

---

## 5. Rollback (jika ada masalah)

```bash
php artisan down

# Kembali ke commit sebelum upgrade
git checkout $(cat ~/commit-sebelum-upgrade.txt)

rm -f bootstrap/cache/*.php
composer install --no-dev --optimize-autoloader
php artisan optimize:clear
php artisan queue:restart
sudo systemctl restart php8.3-fpm   # sesuaikan

php artisan up
```

Karena upgrade ini tidak mengubah database, backup database biasanya tidak
perlu dipulihkan. Backup itu hanya cadangan jika ada hal lain yang salah.

Setelah masalahnya beres, kembali ke branch utama dengan
`git checkout main`.

---

## 6. Lampiran: upgrade PHP ke 8.3 (Ubuntu/Debian)

Lakukan hanya jika `php -v` masih di bawah 8.3. Contoh untuk Ubuntu dengan
repository `ondrej/php`:

```bash
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.3 php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl php8.3-gd
```

Setelah terpasang:

1. Arahkan web server ke PHP 8.3:
   - Nginx: ubah `fastcgi_pass` ke socket PHP 8.3, misalnya
     `unix:/run/php/php8.3-fpm.sock`, lalu `sudo systemctl reload nginx`.
   - Apache: `sudo a2dismod php8.2 && sudo a2enmod php8.3`, lalu
     `sudo systemctl restart apache2`.
2. Jadikan PHP 8.3 default di command line:
   `sudo update-alternatives --set php /usr/bin/php8.3`
3. Salin pengaturan khusus dari `php.ini` lama (misalnya `upload_max_filesize`,
   `post_max_size`, `memory_limit`) ke `/etc/php/8.3/fpm/php.ini`.

Jika server memakai cPanel/Plesk, ganti versi PHP lewat menu
*MultiPHP Manager* atau *PHP Settings* di panel tersebut.

---

## 7. Catatan untuk developer

- Test bawaan `tests/Feature/ExampleTest.php` gagal karena database test
  (SQLite in-memory) tidak memiliki tabel `rate_limit_logs`. Ini sudah terjadi
  sebelum upgrade dan tidak berhubungan dengan Laravel 13. Perbaikannya:
  tambahkan trait `RefreshDatabase` di test tersebut.
- Jangan menaikkan ke Livewire 4 atau Spatie Permission 7/8 bersamaan dengan
  upgrade ini. Keduanya versi major baru yang memiliki breaking change dan
  perlu dikerjakan terpisah.
- Referensi resmi: <https://laravel.com/docs/13.x/upgrade>
