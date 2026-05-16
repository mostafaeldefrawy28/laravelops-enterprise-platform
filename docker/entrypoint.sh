#!/bin/sh
set -e

cd /var/www

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi
chmod -R ug+rw storage bootstrap/cache

if [ -n "${APP_KEY:-}" ]; then
    php artisan config:clear >/dev/null 2>&1 || true
fi

exec "$@"
