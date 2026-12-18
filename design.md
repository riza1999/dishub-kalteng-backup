# Design System: Mudik Gratis Dishub Kalteng

Diukur dari DOM dan computed CSS halaman live (`antislop-pixel`, mode Link). Nilai yang tidak terukur dihilangkan.

## 1. Sumber & Kanvas
- **Sumber:** `https://mudikgratis.kalteng.go.id/` (komponen Inertia `beranda`)
- **Viewport capture:** 1520 × 848 CSS px, DSF 1.25. Halaman penuh 1520 × 1362 CSS px.
- **Hanya satu keadaan yang ditangkap** (base). Tidak ada ukuran breakpoint mobile, hover, atau fokus yang terukur.

## 2. Token (`:root`)

```css
:root {
  /* Permukaan */
  --color-bg: oklch(0.975 0.004 265);          /* latar halaman (body) */
  --color-surface: oklch(1 0 0);               /* kartu, badge putih */
  --color-brand: oklch(0.3704 0.1548 265.82);  /* header + hero (biru tua) */
  --color-accent: oklch(0.7858 0.1598 85.31);  /* CTA utama + badge hero (kuning) */
  --color-brand-tint: oklch(0.95 0.012 265);   /* tombol sekunder */
  --color-success-bg: oklch(0.95 0.05 155);    /* banner pendaftaran dibuka */
  --color-danger-bg: oklch(0.95 0.025 25);     /* badge "Ditutup" */

  /* Teks */
  --color-text: oklch(0.22 0.03 265);          /* teks utama */
  --color-text-muted: oklch(0.46 0.025 265);   /* label, sub-judul */
  --color-text-on-brand: oklch(1 0 0);         /* teks di atas biru */
  --color-text-on-accent: oklch(0.27 0.11 265.82); /* teks di atas kuning */
  --color-success-text: oklch(0.36 0.09 155);
  --color-danger-text: oklch(0.44 0.16 27);

  /* Garis */
  --color-border: oklch(0.9 0.01 265);

  /* Tipografi */
  --font-body: "Instrument Sans Variable", ui-sans-serif, system-ui, sans-serif;

  /* Radius */
  --radius-md: 8px;    /* tombol, logo */
  --radius-card: 14px; /* kartu */
  --radius-pill: 9999px; /* badge */

  /* Elevasi */
  --shadow-card: 0 1px 2px 0 rgba(0, 0, 0, 0.05);

  /* Layout */
  --container-max: 768px;
  --container-pad: 16px;
}
```

`--radius-card` diambil dari nilai 14px yang muncul 2×. Radius 10px muncul 1× dan tidak diberi token. `3.35544e+07px` dari capture adalah pil penuh, ditulis `9999px`.

## 3. Peran warna
| Peran | Token | Dipakai pada |
|---|---|---|
| Latar halaman | `--color-bg` | `body` |
| Biru brand | `--color-brand` | `header` (tinggi 76) dan `section` hero (tinggi 434) |
| Aksen kuning | `--color-accent` | tombol "Daftar sekarang", badge "Mudik Gratis dari Palangkaraya" |
| Tombol sekunder | `--color-brand-tint` + teks `--color-brand` | "Cek status pendaftaran" |
| Sukses | `--color-success-bg` + `--color-success-text` | banner "Pendaftaran dibuka sampai ..." |
| Bahaya | `--color-danger-bg` + `--color-danger-text` | badge "Ditutup" |
| Border | `--color-border` | tepi kartu dan pemisah baris rute (3 kemunculan) |

Pasangan kontras yang dipakai: putih di atas biru, biru tua (`oklch(0.27 0.11 265.82)`) di atas kuning, hijau tua di atas hijau muda, merah tua di atas merah muda. Rasio kontras belum dihitung.

## 4. Tipografi
Font: **Instrument Sans Variable**, bobot 400–700.

| Peran | Elemen | Ukuran | Bobot | Line height |
|---|---|---|---|---|
| Judul hero | `h1` | 36px | 700 | 40px |
| Nama brand header | `span` | 18px | 700 | 28px |
| Nilai kartu info | `dd` | 18px / 16px | 600 | 28px / 24px |
| Judul kartu | `div` | 18px | 600 | 28px |
| Nama rute tujuan | `div` | 16px | 600 | 24px |
| Subjudul hero | `p` | 16px | 400 | 24px |
| Teks isi | `p` | 14px | 400 | 21px |
| Label kartu | `dt` | 14px | 400 | 20px |
| Link panduan / tombol | `a` | 14px | 500 | 20px |
| Badge, keterangan kecil | `span` | 12px | 500 / 400 | 16px |

Letter spacing: `normal` di semua entri.

## 5. Layout
- **Kontainer:** `max-width: 768px`, dipusatkan (x = 376 pada viewport 1520), padding horizontal 16px. Header, hero, dan isi memakai kontainer yang sama.
- **Header:** latar biru, tinggi 76px. Logo 130 × 52 (radius 8, latar putih), di sampingnya nama brand 18px/700 dan instansi 12px/400.
- **Hero:** tinggi 434px, latar biru. Dua ornamen 288 × 288 di pojok kiri atas dan kanan bawah. Foto dua pejabat di sisi kanan. Isi teks kolom kiri selebar 356px.
- **Urutan konten:** hero → banner status → kartu jadwal (dua kolom `dt`/`dd`) → kartu "Sisa kuota per rute" → footer.
- **Gap flex/grid:** 4px (10×), 8px (8×), 10px (6×), 12px (4×), 16px (2×), 20px, 24px.

## 6. Komponen
- **Tombol utama:** tinggi 40, lebar 152, radius 8, latar `--color-accent`, teks `--color-text-on-accent`.
- **Tombol sekunder:** tinggi 40, lebar 208, radius 8, latar `--color-brand-tint`, ikon pencarian 16 × 16 di kiri, teks `--color-brand`.
- **Gap antar tombol:** 12px (556 − 544).
- **Badge hero:** pil, tinggi 22, latar `--color-accent`, teks 12px.
- **Link panduan:** teks putih, bergaris bawah, ikon buku di kiri.
- **Banner status:** latar `--color-success-bg`, ikon centang di kiri, teks tebal `--color-success-text`.
- **Kartu:** latar putih, border `--color-border`, radius 14, `--shadow-card`.
- **Baris rute:** label kecil "Palangkaraya →" di atas nama tujuan; di kanan salah satu dari badge "Ditutup" atau angka sisa kursi tebal diikuti "kursi kosong dari N". Pemisah antar baris `--color-border`.
- **Footer:** garis atas, teks `--color-text-muted` dipusatkan.

## 7. Elevasi
Satu bayangan terukur (2×): `0 1px 2px 0 rgba(0,0,0,0.05)`, sisanya nol. Kedalaman datang dari border dan kontras permukaan, bukan bayangan.

## 8. Gerak
Tidak terukur. `capture.py` hanya mengambil keadaan base, tanpa transisi atau animasi.

## 9. Deviasi & batas
- Satu halaman, satu keadaan. Hover, fokus, dan tampilan mobile belum diambil.
- Logo dan foto diperlakukan sebagai aset, tidak ada ukuran lain selain kotaknya.
- OCR tidak dipakai (`pytesseract` tidak terpasang). Semua nilai teks dan warna berasal dari DOM.
