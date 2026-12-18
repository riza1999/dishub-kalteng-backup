# Posko dicatat sebagai entitas sendiri, bukan sebagai jenis Simpul

Posko terpadu kabupaten/kota juga melapor per hari, tampil di peta, dan punya Kejadian Menonjol serta Dokumentasi, sama seperti Simpul. Posko bisa saja dimasukkan ke tabel Simpul dengan Moda baru "Posko" dan memakai Laporan Harian yang sudah ada. Kami memilih membuat Posko, Laporan Posko, dan Operator Posko sebagai entitas terpisah.

Alasannya, isi laporannya hampir tidak beririsan. Laporan Harian berisi Perjalanan, Rute, Armada, dan Kargo. Laporan Posko berisi Kondisi Lalu Lintas, Kondisi Cuaca, Personil per Instansi, dan Pelayanan Masyarakat. Pelapornya pun berbeda: Operator Simpul terikat ke satu Simpul, sedangkan Operator Posko terikat ke satu kabupaten/kota dan mengisi semua Posko di daerahnya. Posko juga hanya buka selama Masa Operasional, sementara Simpul dianggap buka setiap hari. Kalau Posko dijadikan Simpul, setiap rekap Simpul (Tren, Rute, Status Simpul, Belum Lapor) harus selalu mengecualikan Posko, dan Laporan Harian harus menampung dua bentuk isian yang tidak saling terkait.

Yang dipakai bersama hanyalah konsep yang memang sama: Kejadian Menonjol dan Dokumentasi bisa dimiliki Simpul maupun Posko, aturan tanggal (tidak boleh lewat hari ini, WIB) sama, dan Titik Lokasi memakai aturan yang sama.

## Considered Options

- Posko sebagai Simpul dengan Moda "Posko": paling sedikit tabel baru, tetapi mencampur dua bentuk laporan dan memaksa setiap rekap Simpul menyaring Posko. Ditolak.
- Satu laporan per kabupaten/kota tanpa entitas Posko: lebih sederhana, tetapi kabupaten dengan beberapa titik posko tidak bisa melaporkan kondisi tiap titik, dan Posko tidak bisa ditaruh di peta. Ditolak.

## Consequences

Dashboard punya tab Posko sendiri dengan filter kabupaten/kota. Filter Moda dan Simpul tidak berlaku di tab itu. Di tab Kejadian dan Dokumentasi, data Posko dan Simpul tampil bersama dengan label sumber, dan data Posko tersaring keluar saat filter Moda atau Simpul dipakai.
