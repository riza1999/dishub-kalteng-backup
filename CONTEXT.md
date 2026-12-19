# Dishub Kalteng

Website dan sistem internal Dinas Perhubungan Provinsi Kalimantan Tengah. Konteks ini mencakup Pelaporan Transportasi: simpul-simpul transportasi melaporkan operasional hariannya dan posko terpadu kabupaten/kota melaporkan pengawasannya, lalu laporan itu digabung menjadi dashboard publik.

## Language

### Simpul dan pelapor

**Simpul**:
Satu titik layanan transportasi yang dipantau, seperti bandara, pelabuhan, atau terminal. Dikelola oleh Admin Pelaporan. Simpul yang berhenti beroperasi dinonaktifkan, tidak dihapus.
_Avoid_: titik pantau, fasilitas, node

**Titik Lokasi**:
Lintang dan bujur sebuah Simpul, Posko, atau CCTV, dipakai untuk menaruh markernya di peta dashboard. Pada Simpul dan Posko boleh kosong, sedangkan pada CCTV wajib diisi. Bila diisi, keduanya wajib ada dan titiknya harus di dalam Kalimantan Tengah. Diisi di form Simpul, Posko, atau CCTV. Tempat tidak punya Titik Lokasi (lihat ADR 0002).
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
Akun staf Dishub yang mengelola Simpul, akun Operator Simpul, akun Operator Posko, Instansi, dan Periode Pemantauan, serta boleh mengubah semua Laporan Harian, Posko, dan Laporan Posko. Berbeda dari peran admin website yang khusus menulis blog.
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
Peristiwa penting di satu Simpul atau satu Posko pada satu tanggal, dengan judul, uraian, dan jam. Satu tanggal boleh punya banyak. Hanya Admin Pelaporan yang bisa menyembunyikannya dari dashboard.
_Avoid_: insiden, dampak nyata

**Dokumentasi**:
Foto yang dilampirkan ke Laporan Harian, Laporan Posko, atau Kejadian Menonjol.

### Posko

**Posko**:
Satu titik posko terpadu milik sebuah kabupaten/kota untuk mengawasi lalu lintas dan melayani masyarakat, misalnya posko di ruas jalan atau rest area. Punya nama, kabupaten/kota, keterangan lokasi, dan Titik Lokasi yang boleh kosong. Dikelola oleh Operator Posko kabupaten/kota itu dan oleh Admin Pelaporan. Posko bukan Simpul: tidak punya Moda, Perjalanan, atau Tempat (lihat ADR 0003). Posko yang tidak dipakai lagi dinonaktifkan, tidak dihapus.
_Avoid_: pos pantau, posko simpul, titik posko (di label ringkas)

**Masa Operasional**:
Rentang tanggal sebuah Posko buka, misalnya selama Nataru. Satu Posko boleh punya beberapa Masa Operasional yang tidak saling tumpang-tindih, satu per musim. Laporan Posko hanya bisa diisi untuk tanggal di dalam Masa Operasional. Masa Operasional tidak bisa dipersempit atau dihapus bila memotong tanggal yang sudah punya Laporan Posko.
_Avoid_: masa angkutan, periode posko (Periode Pemantauan adalah hal lain)

**Operator Posko**:
Akun yang terikat ke tepat satu kabupaten/kota dan mengisi Laporan Posko untuk semua Posko di daerah itu. Satu kabupaten/kota boleh punya beberapa Operator Posko. Akunnya dibuat oleh Admin Pelaporan.
_Avoid_: akun kabupaten, petugas posko, operator (tanpa keterangan)

**Laporan Posko**:
Laporan pengawasan satu Posko untuk satu tanggal di dalam Masa Operasional-nya. Hanya ada satu per Posko per tanggal, langsung tampil tanpa verifikasi, dan tanggal lampau boleh diubah kapan saja. Dianggap masuk begitu Kondisi Lalu Lintas dan Kondisi Cuaca terisi; sebelum itu Posko tersebut Belum Lapor pada tanggal itu. Hanya Admin Pelaporan yang boleh menghapusnya, tanpa batas tanggal; penghapusan permanen dan mengembalikan tanggal itu ke Belum Lapor. Personil dan Dokumentasi laporan ikut terhapus, sedangkan Kejadian Menonjol Posko pada tanggal itu tetap ada.
_Avoid_: laporan harian (itu milik Simpul), laporan pengawasan

**Kondisi Lalu Lintas**:
Kondisi arus kendaraan terpadat yang teramati di sekitar Posko pada satu tanggal, dari tujuh tingkat: Lengang, Lancar, Ramai Lancar, Ramai Padat/Tersendat, Padat Merayap, Macet, dan Macet Total.
_Avoid_: status jalan, kepadatan

**Kondisi Cuaca**:
Cuaca terburuk di Posko pada satu tanggal: Cerah, Berawan, Hujan, atau Ekstrem.

**Instansi**:
Satu entri dalam daftar baku lembaga yang menempatkan personil di Posko, misalnya Dinas Perhubungan, TNI, Polri, Dinas Kesehatan, Satpol PP, Jasa Raharja, dan BPBD. Dikelola oleh Admin Pelaporan. Instansi yang tidak dipakai lagi dinonaktifkan, tidak dihapus, dan tetap tampil di Laporan Posko yang sudah mencatatnya.
_Avoid_: unsur, lembaga, stakeholder

**Personil**:
Jumlah orang dari satu Instansi yang berjaga di Posko pada tanggal Laporan Posko. Untuk rentang beberapa hari, personil tidak dijumlahkan antarhari; yang dipakai adalah jumlah terbanyak dalam sehari.
_Avoid_: petugas, SDM

**Pelayanan Masyarakat**:
Jumlah orang yang dilayani Posko pada satu tanggal, dalam empat jenis: Pengunjung Posko, Pelayanan Kesehatan, Pelayanan Informasi, dan Penggunaan Rest Area. Untuk rentang beberapa hari, angkanya dijumlahkan.

**Peta Posko**:
Peta di tab Posko pada dashboard yang menampilkan satu marker per Posko yang lolos filter dan punya Titik Lokasi. Warna marker menunjukkan Kondisi Lalu Lintas pada tanggal terakhir rentang filter, cincin merah menandai Belum Lapor pada tanggal itu, dan abu-abu menandai Posko yang tidak sedang dalam Masa Operasional pada tanggal itu.

**Catatan Petugas**:
Teks bebas pada Laporan Posko tentang keadaan posko hari itu. Hanya untuk internal: terlihat oleh Operator Posko daerah itu dan Admin Pelaporan, tidak pernah di dashboard.
_Avoid_: catatan (itu milik Laporan Harian), keterangan

### CCTV

**CCTV**:
Satu kamera pemantau lalu lintas di suatu lokasi jalan, misalnya simpang atau ruang terbuka hijau, yang videonya ditayangkan langsung di tab CCTV pada dashboard dan bisa ditonton siapa pun tanpa login. Punya nama, Titik Lokasi yang wajib diisi, Sub Stream yang wajib, dan Main Stream yang boleh kosong. Daftar CCTV di dashboard mengikuti urutan tampil yang diatur Admin Pelaporan, dan CCTV pertama langsung diputar saat tab dibuka. CCTV bukan Simpul dan bukan Posko, dan tidak terikat ke keduanya. Dikelola oleh Admin Pelaporan. CCTV yang tidak dipakai lagi dinonaktifkan, tidak dihapus, dan tidak tampil di dashboard.
_Avoid_: kamera, SP (singkatan "simpang" di nama CCTV, bukan Simpul)

**Sub Stream**:
Siaran CCTV berkualitas rendah yang hemat bandwidth. Inilah yang ditonton pengunjung dashboard.

**Main Stream**:
Siaran CCTV berkualitas tinggi. Hanya bisa dipilih oleh akun Pelaporan yang login (Operator Simpul, Operator Posko, Admin Pelaporan), untuk melihat detail seperti pelat nomor.
_Avoid_: HD (di luar label tombol)

**Transcode ke H.264**:
Pilihan per CCTV agar Sub Stream-nya diubah ke format H.264 sebelum dikirim ke pengunjung, sehingga bisa diputar di semua browser. Defaultnya mati: Sub Stream diteruskan dalam format aslinya. Dinyalakan oleh Admin Pelaporan bila videonya tidak bisa diputar di sebagian browser, dengan konsekuensi menambah beban server selama CCTV itu ditonton. Main Stream tidak pernah di-transcode. Bila browser pengunjung tidak bisa memutar format asli, player memberitahukannya, bukan menampilkan CCTV sebagai mati.
_Avoid_: konversi, encode ulang

### Waktu

**Periode Pemantauan**:
Rentang tanggal bernama dengan satu Hari-H, misalnya Nataru 2025/26 atau Tanggap Darurat Karhutla 2026. Dipakai sebagai preset filter dan label H±n. Pelaporan harian tidak bergantung padanya.
_Avoid_: event, masa angkutan

**Hari-H**:
Tanggal acuan dalam Periode Pemantauan. Tanggal lain diberi label relatif, misalnya H-7 atau H+3.

**Periode Pembanding**:
Periode Pemantauan sebelumnya yang dipasangkan oleh Admin Pelaporan ke sebuah Periode Pemantauan, misalnya Nataru 2025/26 untuk Nataru 2026/27. Keduanya dibandingkan hari demi hari menurut label H±n yang sama, bukan menurut tanggal kalender.
_Avoid_: tahun lalu, YoY (di label untuk publik)
