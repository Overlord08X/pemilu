#!/bin/sh
set -e
cd /var/www/html

export HOME=/home/laravel

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views \
         storage/logs storage/app/public bootstrap/cache

if [ "${SKIP_BOOT_TASKS:-0}" = "1" ]; then
    while [ ! -f vendor/autoload.php ] || [ ! -f .env ]; do
        sleep 2
    done
    exec "$@"
fi

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ] || ! cmp -s composer.lock vendor/.composer.lock 2>/dev/null; then
    if [ "${APP_ENV:-local}" = "production" ]; then
        composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader --classmap-authoritative
    else
        composer install --no-interaction --prefer-dist --no-progress
    fi
    cp composer.lock vendor/.composer.lock
fi

if ! grep -q '^APP_KEY=base64' .env; then
    php artisan key:generate --force
fi

php artisan storage:link >/dev/null 2>&1 || true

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
    composer dump-autoload --no-dev --optimize --classmap-authoritative --no-interaction
    php artisan optimize:clear >/dev/null 2>&1 || true
    php artisan optimize
else
    php artisan optimize:clear >/dev/null 2>&1 || true
fi

exec "$@"
