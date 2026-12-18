# Screenshot Panduan dibuat otomatis dari data demo, bukan diambil manual

Halaman Panduan Operator Simpul dan Operator Posko memakai screenshot di setiap langkah. UI Pelaporan masih sering berubah, sehingga screenshot manual cepat tidak cocok lagi dengan layar yang dilihat operator. Kami memilih membuat screenshot dengan skrip (`npm run panduan:screenshot`) yang login sebagai akun demo, memotret tiap langkah di viewport HP, dan menyimpan hasilnya ke `public/images/panduan/{simpul|posko}/` sebagai WebP yang di-commit ke repo.

Skrip memakai database SQLite sendiri (`storage/app/panduan/panduan.sqlite`) yang diisi `PanduanDemoSeeder`, dan server PHP di port 8765. Database dev dan server dev biasa tidak tersentuh, jadi Posko atau Laporan hasil uji coba tidak ikut terpotret dan hasilnya sama setiap kali dijalankan. Tanggal di gambar mengikuti hari skrip dijalankan. Elemen yang dimaksud langkah diberi outline oranye oleh skrip sebelum dipotret, tanpa mengubah kode aplikasi.

Isi langkah ada di `resources/js/pelaporan/panduan/{simpul,posko}.json`, dengan `id` yang sama dengan nama file gambar. Format JSON dipilih agar test PHP bisa memeriksa bahwa setiap gambar yang dirujuk ada di `public/images/panduan/`, tanpa mengurai JavaScript.

## Considered Options

- Screenshot diambil manual sekali dan disimpan sebagai PNG: tanpa dependency baru, tetapi gambar jadi usang dengan tiap perubahan UI dan tidak ada yang mengingatkan. Ditolak.
- Skrip memakai database dev: tidak perlu seeder demo, tetapi data uji coba ikut terpotret dan hasilnya berubah-ubah. Ditolak.
- Database MySQL terpisah (`dishub_panduan`): setara dengan SQLite, tetapi butuh kredensial dan server MySQL yang menyala. SQLite dipilih karena suite test sudah berjalan di SQLite, jadi skema dan seeder pasti jalan di sana.

## Consequences

Dua dev dependency baru: `playwright-core` (memakai Chrome yang sudah terpasang, tanpa mengunduh Chromium) dan `sharp` (konversi ke WebP). Server produksi tidak menjalankan keduanya. Perubahan pada halaman operator wajib disertai `npm run panduan:screenshot` dan pembaruan teks panduan bila alurnya berubah (aturan ini ada di `CLAUDE.md`). Selektor skrip memakai label tombol, jadi mengganti label tombol tanpa memperbarui skrip membuat skrip gagal dengan jelas, tidak diam-diam memotret yang salah.

Teks "Choose Files / No file chosen" pada isian foto tampil dalam bahasa Inggris di screenshot, karena itu bagian bawaan Chrome dan mengikuti bahasa antarmuka browsernya.
