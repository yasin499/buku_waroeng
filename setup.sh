#!/usr/bin/env bash
# Memasang kerangka Laravel + Breeze di folder ini lalu menyatukannya dengan kode BukuWaroeng.
# Berkas BukuWaroeng yang sudah ada TIDAK ditimpa oleh kerangka Laravel/Breeze.
set -euo pipefail

for cmd in php composer node npm; do
  command -v "$cmd" >/dev/null || { echo "Perlu $cmd terpasang (lihat README.md)."; exit 1; }
done

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

echo "==> 1/5 Membuat kerangka Laravel terbaru"
composer create-project laravel/laravel "$TMP/app" --prefer-dist --no-interaction

echo "==> 2/5 Memasang Laravel Breeze (Blade)"
( cd "$TMP/app" && composer require laravel/breeze --dev --no-interaction && php artisan breeze:install blade --no-interaction )

echo "==> 3/5 Menyatukan dengan kode BukuWaroeng"
if command -v rsync >/dev/null; then
  rsync -a --ignore-existing --exclude node_modules --exclude vendor --exclude public/build "$TMP/app/" "$HERE/"
else
  cp -an "$TMP/app/." "$HERE/" && rm -rf "$HERE/node_modules" "$HERE/vendor" "$HERE/public/build"
fi
cd "$HERE"

echo "==> 4/5 Mengatur .env, bahasa Indonesia, dan zona waktu"
for f in .env .env.example; do
  sed -i.bak -E \
    -e 's/^APP_NAME=.*/APP_NAME=BukuWaroeng/' \
    -e 's/^APP_LOCALE=.*/APP_LOCALE=id/' \
    -e 's/^APP_FALLBACK_LOCALE=.*/APP_FALLBACK_LOCALE=en/' \
    -e 's/^APP_FAKER_LOCALE=.*/APP_FAKER_LOCALE=id_ID/' \
    -e 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/' \
    -e 's/^#? ?DB_HOST=.*/DB_HOST=127.0.0.1/' \
    -e 's/^#? ?DB_PORT=.*/DB_PORT=3306/' \
    -e 's/^#? ?DB_DATABASE=.*/DB_DATABASE=bukuwaroeng/' \
    -e 's/^#? ?DB_USERNAME=.*/DB_USERNAME=root/' \
    -e 's/^#? ?DB_PASSWORD=.*/DB_PASSWORD=/' "$f"
  rm -f "$f.bak"
done
sed -i.bak "s#'timezone' => 'UTC'#'timezone' => 'Asia/Jakarta'#" config/app.php && rm -f config/app.php.bak

echo "==> 5/5 Memasang dependensi dan membangun aset"
composer install --no-interaction
npm install
npm run build
php artisan optimize:clear >/dev/null

cat <<'MSG'

Selesai. Langkah berikutnya:

  1. Buat database (sesuaikan DB_USERNAME/DB_PASSWORD di .env bila perlu):
       mysql -u root -p -e "CREATE DATABASE bukuwaroeng CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
  2. Migrasi dan data contoh:
       php artisan migrate --seed
  3. Jalankan:
       php artisan serve        (buka http://localhost:8000)
  4. Login demo: demo@bukuwaroeng.test / password
  5. Uji:
       php artisan test
MSG
