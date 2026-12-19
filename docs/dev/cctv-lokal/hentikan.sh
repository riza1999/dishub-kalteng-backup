#!/usr/bin/env bash
# Menghentikan MediaMTX dan Nginx yang dijalankan jalankan.sh. Tidak menyentuh Nginx Herd atau proses lain.
cd "$(dirname "$0")"
PID_NGINX=/tmp/nginx-cctv-lokal.pid

# Nginx lokal: lewat pid file miliknya sendiri.
if [[ -f "$PID_NGINX" ]] && kill -0 "$(cat "$PID_NGINX")" 2>/dev/null; then
  nginx -c "$PWD/nginx.conf" -p "$PWD" -s quit 2>/dev/null || kill "$(cat "$PID_NGINX")"
  echo "Nginx lokal dihentikan."
else
  echo "Nginx lokal tidak berjalan."
fi

# jalankan.sh keluar sendiri setelah Nginx berhenti dan trap-nya menghentikan MediaMTX.
sleep 1

# Cadangan: MediaMTX yang masih hidup dan berjalan dari folder ini.
ditemukan=0
for pid in $(pgrep -x mediamtx || true); do
  if lsof -a -p "$pid" -d cwd -Fn 2>/dev/null | grep -qx "n$PWD"; then
    kill "$pid" && ditemukan=1
  fi
done
if pgrep -f "cctv-lokal/jalankan.sh" >/dev/null; then pkill -f "cctv-lokal/jalankan.sh"; fi

if [[ $ditemukan -eq 1 ]] || ! pgrep -x mediamtx >/dev/null; then echo "MediaMTX lokal dihentikan."; fi
rm -f "$PID_NGINX"
