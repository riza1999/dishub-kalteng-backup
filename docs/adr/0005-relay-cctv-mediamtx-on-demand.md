# Video CCTV disajikan lewat relay MediaMTX on-demand, H.265 diteruskan kecuali di-transcode per CCTV

Browser tidak bisa memutar RTSP dari DVR Hikvision, dan URL RTSP berisi username serta password DVR. Kami menjalankan MediaMTX di server Dishub sebagai relay. MediaMTX menarik RTSP dari DVR hanya selama ada penonton, lalu menyajikannya ke browser lewat WebRTC dengan HLS sebagai cadangan. Kredensial tetap di server: Laravel menyimpan URL terenkripsi dan mendaftarkan setiap CCTV ke relay lewat Control API MediaMTX, yang hanya terbuka dari 127.0.0.1. Dengan begitu CCTV baru langsung tayang tanpa restart.

Semua kanal DVR yang ada memakai H.265, padahal banyak browser tidak bisa memutar H.265, terutama lewat WebRTC dan di Firefox. Kami belum punya akses untuk mengubah codec Sub Stream di DVR ke H.264. Karena itu Sub Stream diteruskan dalam format aslinya secara default, dan Admin Pelaporan bisa menyalakan "Transcode ke H.264" per CCTV. Bila dinyalakan, relay menjalankan ffmpeg selama CCTV itu ditonton. Main Stream (2560×1440) tidak pernah di-transcode karena terlalu berat.

Bukti: branch `prototype/cctv-relay` (README di `prototype/cctv-relay/`). Diuji 19 Des 2026 dari jaringan kantor: latensi WebRTC di bawah 1 detik, HLS 1–2 detik, dan transcode Sub Stream memakan 7–19% satu core per CCTV di Mac Apple Silicon. Di server produksi (4 core, 8 GB RAM), satu transcode Sub Stream memakan 13,3% satu core (sekitar 3,3% dari total) dan sekitar 97 MB memori, dari satu cuplikan `top` yang diambil tak lama setelah ffmpeg mulai (issue #39). Port RTSP DVR terjangkau dan `ffprobe` membaca Sub Stream dari server produksi.

## Considered Options

- Hikvision WebSDK atau plugin di browser: browser terhubung langsung ke DVR, sehingga kredensial DVR terbuka ke setiap pengunjung. Ditolak.
- Snapshot JPEG berkala: paling ringan, tetapi bukan video. Ditolak.
- Ubah Sub Stream di DVR ke H.264: pilihan terbaik (tanpa beban CPU, bisa diputar di semua browser), tetapi belum ada akses ke pengaturan DVR. Bila nanti ada akses, CCTV itu cukup dikembalikan ke mode teruskan.
- Selalu transcode semua CCTV: semua browser bisa memutar, tetapi beban CPU server terus naik seiring jumlah CCTV, termasuk untuk CCTV yang formatnya sudah H.264. Ditolak sebagai default.

## Consequences

- Server menjalankan service MediaMTX tambahan (systemd). Path yang didaftarkan lewat API hilang saat relay restart, jadi Laravel harus mendaftarkan ulang semua CCTV aktif saat relay menyala.
- Konfigurasi default MediaMTX mengizinkan siapa pun publish. Di produksi, publish dan API dibatasi ke 127.0.0.1, dan publik hanya boleh menonton.
- Player harus mendeteksi browser yang tidak bisa memutar H.265 dan menampilkan pesan khusus, supaya CCTV tidak terlihat mati dan admin tahu CCTV itu perlu di-transcode.
- Tombol Main Stream hanya jalan di browser yang bisa memutar H.265.
