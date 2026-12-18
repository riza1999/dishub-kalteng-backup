#!/usr/bin/env bash
# Deploy di server: jalankan sebagai pemakai deploy dari mana saja.
#   scripts/deploy.sh
# Variabel opsional:
#   APP_DIR=/var/www/dishub-kalteng  REMOTE=new-origin  BRANCH=main  PHP_FPM=php8.4-fpm
#   BACKUP_DIR=/var/backups/dishub   (bila diisi: mysqldump dibuat sebelum migrasi)
set -Eeuo pipefail

APP_DIR="${APP_DIR:-/var/www/dishub-kalteng}"
REMOTE="${REMOTE:-new-origin}"
BRANCH="${BRANCH:-main}"
PHP_FPM="${PHP_FPM:-php8.4-fpm}"
BACKUP_DIR="${BACKUP_DIR:-}"

cd "$APP_DIR"

langkah() { printf '\n==> %s\n' "$*"; }

MAINTENANCE=0
MIGRASI_JALAN=0
selesai_gagal() {
    local kode=$? baris=$1
    printf '\nDEPLOY GAGAL di baris %s (kode %s).\n' "$baris" "$kode" >&2
    if [ "$MAINTENANCE" = 1 ] && [ "$MIGRASI_JALAN" = 0 ]; then
        # Skema belum disentuh: aman membuka kembali situs dengan kode lama.
        echo 'Migrasi belum jalan; situs dibuka kembali.' >&2
        php artisan up || true
    elif [ "$MAINTENANCE" = 1 ]; then
        echo 'Migrasi sudah jalan, situs dibiarkan dalam mode maintenance. Periksa lalu jalankan "php artisan up".' >&2
    fi
    exit "$kode"
}
trap 'selesai_gagal $LINENO' ERR

langkah "Periksa working tree"
if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
    echo 'Ada perubahan lokal pada file yang dilacak git; deploy dibatalkan.' >&2
    git status --short --untracked-files=no >&2
    exit 1
fi
SEBELUM="$(git rev-parse --short HEAD)"

langkah "Mode maintenance"
php artisan down --retry=60
MAINTENANCE=1

langkah "Ambil kode ($REMOTE/$BRANCH)"
git pull "$REMOTE" "$BRANCH" --ff-only

langkah "Composer"
composer install --no-dev --optimize-autoloader --no-interaction

langkah "Build aset"
npm ci
npm run build

if [ -n "$BACKUP_DIR" ]; then
    langkah "Cadangkan database ke $BACKUP_DIR"
    env_nilai() { grep -E "^$1=" .env | head -n1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
    mkdir -p "$BACKUP_DIR"
    MYSQL_PWD="$(env_nilai DB_PASSWORD)" mysqldump --single-transaction \
        -h "$(env_nilai DB_HOST)" -P "$(env_nilai DB_PORT)" -u "$(env_nilai DB_USERNAME)" \
        "$(env_nilai DB_DATABASE)" | gzip > "$BACKUP_DIR/dishub-$(date +%F-%H%M%S)-$SEBELUM.sql.gz"
fi

langkah "Migrasi database"
MIGRASI_JALAN=1
php artisan migrate --force

langkah "Cache konfigurasi"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

langkah "Buka situs"
php artisan up
MAINTENANCE=0

langkah "Restart $PHP_FPM"
sudo systemctl restart "$PHP_FPM"

printf '\nSelesai: %s -> %s\n' "$SEBELUM" "$(git rev-parse --short HEAD)"
