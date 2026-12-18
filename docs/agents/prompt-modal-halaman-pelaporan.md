# Prompt: terapkan pola modal ke halaman Pelaporan

Pola acuan: halaman Simpul (`pages/Simpul/Index.jsx`, `components/FormSimpul.jsx`) dan halaman Operator
(`pages/Operator/Index.jsx`, `components/FormAkun.jsx`, `components/FormResetPassword.jsx`).
Aturannya ada di `CLAUDE.md` bagian "UI Pelaporan". Kerjakan satu halaman per sesi, mulai dari yang paling kecil.

Urutan yang disarankan: Admin Pelaporan, Tempat, Periode, Jadwal Rutin.

Ketentuan umum yang berlaku di semua prompt (sudah disebut tiap prompt, ini untuk ringkasnya):
- Pakai komponen shadcn, jangan `<input>`, `<select>`, `<table>`, `<button>`, atau `<Link>` bergaya manual.
- Mobile first: kartu di bawah `md`, tabel shadcn di `md` ke atas, toolbar bertumpuk di mobile.
- Tambah/Ubah lewat `ResponsiveModal`. Konfirmasi (nonaktifkan, hapus) lewat `AlertDialog`, bukan `window.confirm`/`window.prompt`.
- Jangan hapus route `create`/`edit` dan halaman `Form.jsx` lama kecuali diminta, tapi pastikan tetap bisa di-build.
- Selesai: `npm run build` dan `php artisan test --filter=Pelaporan` harus hijau. Jangan commit sebelum diminta.

---

## 1. Admin Pelaporan

```
Kerjakan halaman /pelaporan/admin-pelaporan seperti halaman /pelaporan/simpul.

File: resources/js/pelaporan/pages/AdminPelaporan/Index.jsx (dan Form.jsx).
Acuan: pages/Operator/Index.jsx, yang juga memakai components/FormAkun.jsx.

Yang dikerjakan:
- Index: ganti <table>, <Link>, dan <button> mentah dengan komponen shadcn (Table, Button, Badge), mobile first: kartu di bawah md, tabel di md ke atas.
- Tombol "Tambah Admin Pelaporan" membuka ResponsiveModal berisi FormAkun (action="/pelaporan/admin-pelaporan", onSelesai, batal), bukan pindah ke /create.
- Bila ada aksi lain per baris (nonaktifkan, atur ulang password, dll.), samakan dengan Operator: atur ulang password lewat ResponsiveModal + FormResetPassword, nonaktifkan lewat AlertDialog. Cek AdminPelaporanController dan routes/web.php dulu untuk tahu aksi apa saja yang ada; jangan menambah aksi baru.
- Form.jsx tetap ada dan harus tetap berfungsi.

Verifikasi: npm run build, php artisan test --filter=Pelaporan. Jangan commit.
```

## 2. Tempat

```
Kerjakan halaman /pelaporan/tempat seperti halaman /pelaporan/simpul.

File: resources/js/pelaporan/pages/Tempat/Index.jsx dan Tempat/Form.jsx, app/Http/Controllers/Pelaporan/TempatController.php.
Acuan: pages/Simpul/Index.jsx dan components/FormSimpul.jsx.

Yang dikerjakan:
- Ekstrak isian Tempat/Form.jsx menjadi components/FormTempat.jsx: satu komponen untuk Tambah dan Ubah (put bila ada prop tempat, post bila tidak), menerima onSelesai dan batal. Pakai Input, Label, Select shadcn. Form.jsx lama memakai FormTempat di dalam kartu.
- TempatController::index() ikut mengirim opsi dropdown yang dibutuhkan form (mis. modaOptions) dan atribut record yang dibutuhkan form Ubah (id, nama, kode, moda, dst.).
- Index: kartu di bawah md, Table shadcn di md ke atas, Badge status, tombol shadcn.
- "Tambah Tempat" dan "Ubah" membuka ResponsiveModal. State `tambah` (boolean) dan `ubah` (record/null); beri key={ubah.id} pada form Ubah agar nilai awal terisi ulang.
- Nonaktifkan/aktifkan: ganti window.confirm dengan AlertDialog (nonaktifkan butuh konfirmasi, aktifkan langsung).
- Pertimbangkan filter moda dan kolom cari seperti di halaman Simpul hanya bila datanya cukup banyak; kalau ragu, lewati dan sebut di laporan.

Verifikasi: npm run build, php artisan test --filter=Pelaporan. Jangan commit.
```

## 3. Periode Pemantauan

```
Kerjakan halaman /pelaporan/periode seperti halaman /pelaporan/simpul.

File: resources/js/pelaporan/pages/Periode/Index.jsx dan Periode/Form.jsx, app/Http/Controllers/Pelaporan/ (controller Periode).
Acuan: pages/Simpul/Index.jsx dan components/FormSimpul.jsx.

Yang dikerjakan:
- Ekstrak isian Periode/Form.jsx menjadi components/FormPeriode.jsx untuk Tambah dan Ubah (put/post, onSelesai, batal). Pakai komponen shadcn; field tanggal pakai komponen yang sudah ada di components/ui (mis. calendar + popover) bila form lama memakai input tanggal mentah.
- Controller index() mengirim atribut record yang dibutuhkan form Ubah (nama, tanggal mulai/selesai, dst.) dan opsi dropdown bila ada.
- Index: kartu di bawah md, Table shadcn di md ke atas, tombol shadcn.
- "Tambah Periode" dan "Ubah" membuka ResponsiveModal (state tambah/ubah, key={ubah.id}).
- Hapus: ganti window.confirm dengan AlertDialog bergaya destruktif seperti di Simpul.

Verifikasi: npm run build, php artisan test --filter=Pelaporan. Jangan commit.
```

## 4. Jadwal Rutin

```
Rapikan halaman /pelaporan/jadwal-rutin/{simpul} agar sesuai aturan UI Pelaporan di CLAUDE.md.

File: resources/js/pelaporan/pages/JadwalRutin/Index.jsx, app/Http/Controllers/Pelaporan/ (controller Jadwal Rutin).
Acuan: pages/Simpul/Index.jsx dan pages/Operator/Index.jsx.

Kondisi sekarang: form Tambah/Ubah berupa <form> inline di halaman, dan Hapus memakai window.confirm.

Yang dikerjakan:
- Pindahkan form inline ke components/FormJadwalRutin.jsx (Tambah dan Ubah, onSelesai, batal) dan tampilkan lewat ResponsiveModal; tombol "Tambah Jadwal" dan "Ubah" membuka modal. Beri key={ubah.id} pada form Ubah.
- Hapus: ganti window.confirm dengan AlertDialog destruktif.
- Daftar jadwal: kartu di bawah md, Table shadcn di md ke atas. Pemilih Simpul tetap Select shadcn.
- Jangan ubah logika bisnis (validasi, arah, tempat tujuan); hanya presentasi dan alur modal.

Verifikasi: npm run build, php artisan test --filter=Pelaporan. Jangan commit.
```
