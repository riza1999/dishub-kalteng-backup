# Titik Lokasi disimpan di Simpul, bukan di Tempat

Peta Sebaran Simpul butuh lintang dan bujur setiap Simpul. Setiap Simpul juga tercatat sebagai satu Tempat, sehingga koordinat bisa saja disimpan di Tempat dan dibaca lewat `simpuls.tempat_id`. Kami memilih menyimpannya langsung di tabel `simpuls` (`latitude`, `longitude`, keduanya nullable) dan mengisinya di form Simpul.

Alasannya: peta yang diminta hanya menampilkan Simpul, `tempat_id` boleh kosong sehingga sebagian Simpul tidak bisa mengambil koordinat dari Tempat, dan Admin Pelaporan sudah terbiasa mengelola Simpul di satu form.

## Considered Options

- Koordinat di Tempat: memungkinkan garis Rute (Simpul ke Tempat Lawan) di peta nanti. Ditolak untuk sekarang karena garis Rute belum diminta dan ratusan Tempat Lawan perlu diisi koordinatnya agar bermanfaat.

## Consequences

Bila peta Rute dibuat kelak, Tempat perlu koordinat sendiri. Koordinat Simpul saat itu bisa disalin ke Tempat-nya, lalu salah satu sumber dijadikan acuan agar tidak ada dua nilai yang berbeda untuk satu lokasi.
