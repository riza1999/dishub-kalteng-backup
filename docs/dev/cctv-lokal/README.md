# Menguji CCTV di lokal

Satu kali: `brew install nginx`. `mediamtx` dan `ffmpeg` sudah ada.

1. Di `.env`, isi `RELAY_CCTV_BASE_URL=/relay` (default) dan `RELAY_CCTV_API_URL=http://127.0.0.1:9997`.
2. Jalankan Laravel: `php artisan serve` (port 8000). Untuk aset, `npm run dev` atau `npm run build`.
3. Jalankan relay dan Nginx: `docs/dev/cctv-lokal/jalankan.sh`.
4. Buka **http://127.0.0.1:8080** (bukan :8000, supaya `/relay/` terhubung ke MediaMTX).
5. Di `/pelaporan/cctv`, tambah CCTV dengan URL RTSP DVR (jaringan harus bisa menjangkau DVR).
   `curl http://127.0.0.1:9997/v3/config/paths/list` harus memuat `cctv-{id}`.

Cara pakai sama dengan pengecekan tiket #43: Chrome memutar yang diteruskan; Firefox menampilkan pesan khusus
bila Transcode mati, dan memutar video bila Transcode menyala (`ps aux | grep ffmpeg` menunjukkan prosesnya).

Konfigurasi relay ini memakai `authMethod: internal`, jadi route otorisasi Laravel tidak ikut diuji.
