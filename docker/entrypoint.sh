#!/bin/sh
set -e
cd /var/www/html

export HOME=/home/laravel

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views \
         storage/logs storage/app/public bootstrap/cache

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    if [ "${APP_ENV:-local}" = "production" ]; then
        composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader
    else
        composer install --no-interaction --prefer-dist --no-progress
    fi
fi

if ! grep -q '^APP_KEY=base64' .env; then
    php artisan key:generate --force
fi

php artisan storage:link --relative >/dev/null 2>&1 || php artisan storage:link >/dev/null 2>&1 || true

if [ ! -f public/build/manifest.json ]; then
    [ -x node_modules/.bin/vite ] || npm install --no-audit --no-fund
    npm run build
fi

# DB container is healthy before start, retry briefly for safety.
i=0
until php artisan migrate --force; do
    i=$((i + 1))

    if [ "$i" -ge 10 ]; then
        echo "Migrasi gagal: pastikan container db sehat." >&2
        exit 1
    fi

    sleep 3
done

if [ "${APP_ENV:-local}" = "production" ]; then
    php artisan optimize
else
    php artisan optimize:clear >/dev/null 2>&1 || true
fi

exec "$@"
