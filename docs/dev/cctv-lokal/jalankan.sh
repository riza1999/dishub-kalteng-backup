#!/usr/bin/env bash
# Menjalankan MediaMTX dan Nginx lokal untuk menguji CCTV. Hentikan dengan Ctrl+C.
set -euo pipefail
cd "$(dirname "$0")"

for perintah in mediamtx nginx; do
  command -v "$perintah" >/dev/null || { echo "Belum terpasang: $perintah (brew install $perintah)"; exit 1; }
done

mediamtx ./mediamtx.yml &
RELAY=$!
trap 'kill $RELAY 2>/dev/null' EXIT

echo "Buka http://127.0.0.1:8080/dashboard-transportasi (Laravel harus jalan di :8000)"
nginx -c "$PWD/nginx.conf" -p "$PWD"
