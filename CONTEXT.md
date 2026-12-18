# Dishub Kalteng

Website dan sistem internal Dinas Perhubungan Provinsi Kalimantan Tengah. Konteks ini mencakup Pelaporan Transportasi: simpul-simpul transportasi melaporkan operasional hariannya, lalu laporan itu digabung menjadi dashboard publik.

## Language

### Simpul dan pelapor

**Simpul**:
Satu titik layanan transportasi yang dipantau, seperti bandara, pelabuhan, atau terminal. Dikelola oleh Admin Pelaporan. Simpul yang berhenti beroperasi dinonaktifkan, tidak dihapus.
_Avoid_: titik pantau, fasilitas, node

**Titik Lokasi**:
Lintang dan bujur sebuah Simpul, dipakai untuk menaruh markernya di Peta Sebaran Simpul. Boleh kosong; bila diisi, keduanya wajib ada dan titiknya harus di dalam Kalimantan Tengah. Diisi oleh Admin Pelaporan di form Simpul. Tempat tidak punya Titik Lokasi (lihat ADR 0002).
_Avoid_: koordinat (di label untuk publik), geotag

**Peta Sebaran Simpul**:
Peta di tab Status Simpul pada dashboard yang menampilkan satu marker per Simpul yang lolos filter dan punya Titik Lokasi. Ikon marker menunjukkan Moda, cincin merah menandai Belum Lapor, dan abu-abu menandai Simpul nonaktif. Simpul tanpa Titik Lokasi tidak tampil; jumlahnya hanya diberitahukan kepada Admin Pelaporan.

**Moda**:
Kelompok jenis transportasi sebuah Simpul: Udara, Laut & Sungai, atau Darat.
_Avoid_: matra

**Operator Simpul**:
Akun yang terikat ke tepat satu Simpul dan bertugas mengisi laporannya. Satu Simpul boleh punya beberapa Operator Simpul.
_Avoid_: petugas, akun simpul

**Admin Pelaporan**:
Akun staf Dishub yang mengelola Simpul, akun Operator Simpul, dan Periode Pemantauan, serta boleh mengubah semua Laporan Harian. Berbeda dari peran admin website yang khusus menulis blog.
_Avoid_: admin (tanpa keterangan)

### Pelaporan

**Laporan Harian**:
Laporan operasional satu Simpul untuk satu tanggal. Hanya ada satu per Simpul per tanggal, dan langsung tampil tanpa verifikasi.
_Avoid_: lap-har, laporan monitoring

**Perjalanan**:
Satu keberangkatan atau kedatangan kendaraan di sebuah Simpul pada tanggal Laporan Harian, misalnya satu penerbangan PKY-CGK, satu pelayaran, atau satu trip bus. Setiap Perjalanan punya satu Status Operasional.
_Avoid_: pergerakan, flight, trip

**Tempat**:
Satu entri dalam daftar baku asal dan tujuan perjalanan, misalnya Bandara Soekarno-Hatta (CGK), Pelabuhan Tanjung Perak, Terminal Banjarmasin, atau desa tempat bus berhenti seperti Parahangan. Dipakai untuk Tempat Lawan, Persinggahan, dan tujuan Divert. Setiap Tempat punya kode (unik dalam satu Moda, sehingga PKY Udara dan PKY Darat adalah dua Tempat), Moda, dan satu kabupaten/kota dari daftar baku wilayah, sehingga Perjalanan bisa dirangkum per Tempat, per kabupaten/kota, atau per provinsi. Setiap Simpul juga tercatat sebagai satu Tempat. Dikelola oleh Admin Pelaporan. Tempat yang tidak dipakai lagi dinonaktifkan, tidak dihapus.
_Avoid_: kota tujuan, bandara tujuan, lokasi

**Tempat Lawan**:
Tempat di ujung lain sebuah Perjalanan: tujuan akhir bila Berangkat, asal bila Datang. Ujung yang satunya selalu Simpul itu sendiri. Penerbangan transit dicatat sebagai dua Perjalanan, yaitu satu Datang dan satu Berangkat.
_Avoid_: rute (untuk menyebut satu tempat saja)

**Rute**:
Pasangan Simpul dan Tempat Lawan sebuah Perjalanan, ditulis ASAL-TUJUAN, misalnya PKY-CGK. Analisis asal-tujuan dihitung dari pasangan ini.
_Avoid_: OD (di label untuk publik), trayek

**Persinggahan**:
Tempat yang dilewati sebuah Perjalanan di antara Simpul dan Tempat Lawan, misalnya SMPT pada PKY-SMPT-P.BUN. Hanya untuk keterangan dan tidak ikut dihitung dalam analisis asal-tujuan.
_Avoid_: transit, via

**Berangkat / Datang**:
Arah sebuah Perjalanan atau penumpang atau kargo relatif terhadap Simpul. "Gabungan" adalah jumlah keduanya.
_Avoid_: naik/turun, keberangkatan/kedatangan (di label ringkas)

**Armada**:
Jumlah Perjalanan terjadwal dalam suatu rentang, termasuk yang Cancel dan Divert. Bukan jumlah unit kendaraan yang dimiliki.
_Avoid_: pergerakan, jumlah pesawat/bus

**Kargo**:
Muatan barang yang diangkut, selalu dalam kilogram.

**Status Operasional**:
Kondisi pelaksanaan satu Perjalanan: Normal, Divert, Delay, atau Cancel. RTB (return to base) termasuk Divert.
_Avoid_: Normal Terbatas, Tunda, Batal (pakai label baku)

**Catatan**:
Teks bebas pada Laporan Harian tentang kondisi Simpul hari itu. Hanya untuk internal.

**Jadwal Rutin**:
Daftar Perjalanan baku sebuah Simpul beserta hari-hari berlakunya. Operator Simpul memakainya untuk mengisi Laporan Harian sekali tekan. Jadwal Rutin tidak pernah membuat Laporan Harian sendiri, jadi tidak mengubah status Belum Lapor.
_Avoid_: jadwal tetap, template

**Belum Lapor**:
Keadaan sebuah Simpul aktif yang pada suatu tanggal belum memiliki Perjalanan sama sekali di Laporan Harian-nya. Laporan Harian yang ada tetapi berisi nol Perjalanan tetap Belum Lapor, karena barisnya dibuat otomatis saat laporan dibuka. Operator bisa menyelesaikan laporan tanpa keberangkatan dan kedatangan (tanda `tanpa_perjalanan`) bila hari itu memang tidak ada Perjalanan; hari itu tidak lagi Belum Lapor. Menambah Perjalanan menghapus tanda itu.
_Avoid_: kosong, nihil

**Kejadian Menonjol**:
Peristiwa penting di satu Simpul pada satu tanggal, dengan judul, uraian, dan jam. Satu tanggal boleh punya banyak.
_Avoid_: insiden, dampak nyata

**Dokumentasi**:
Foto yang dilampirkan ke Laporan Harian atau ke Kejadian Menonjol.

### Waktu

**Periode Pemantauan**:
Rentang tanggal bernama dengan satu Hari-H, misalnya Nataru 2025/26 atau Tanggap Darurat Karhutla 2026. Dipakai sebagai preset filter dan label H±n. Pelaporan harian tidak bergantung padanya.
_Avoid_: event, masa angkutan

**Hari-H**:
Tanggal acuan dalam Periode Pemantauan. Tanggal lain diberi label relatif, misalnya H-7 atau H+3.

**Periode Pembanding**:
Periode Pemantauan sebelumnya yang dipasangkan oleh Admin Pelaporan ke sebuah Periode Pemantauan, misalnya Nataru 2025/26 untuk Nataru 2026/27. Keduanya dibandingkan hari demi hari menurut label H±n yang sama, bukan menurut tanggal kalender.
_Avoid_: tahun lalu, YoY (di label untuk publik)
