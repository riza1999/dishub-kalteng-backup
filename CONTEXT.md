# Dishub Kalteng

Website dan sistem internal Dinas Perhubungan Provinsi Kalimantan Tengah. Konteks ini mencakup Pelaporan Transportasi: simpul-simpul transportasi melaporkan operasional hariannya, lalu laporan itu digabung menjadi dashboard publik.

## Language

### Simpul dan pelapor

**Simpul**:
Satu titik layanan transportasi yang dipantau, seperti bandara, pelabuhan, atau terminal. Dikelola oleh Admin Pelaporan. Simpul yang berhenti beroperasi dinonaktifkan, tidak dihapus.
_Avoid_: titik pantau, fasilitas, node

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

**Belum Lapor**:
Keadaan sebuah Simpul aktif yang belum memiliki Laporan Harian untuk suatu tanggal. Berbeda dari laporan berisi nol Perjalanan.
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
