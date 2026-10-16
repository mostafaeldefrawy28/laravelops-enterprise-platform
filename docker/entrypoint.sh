#!/bin/sh
set -eu

cd /var/www

if [ -z "${APP_KEY:-}" ]; then
    printf '%s\n' 'APP_KEY is required. Use scripts/local-up.sh for local development.' >&2
    exit 78
fi

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    /tmp/nginx/client_body /tmp/nginx/proxy /tmp/nginx/fastcgi /tmp/nginx/uwsgi /tmp/nginx/scgi
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi
if [ ! -w storage ] || [ ! -w bootstrap/cache ]; then
    printf '%s\n' 'storage and bootstrap/cache must be writable by the runtime user.' >&2
    exit 78
fi

php artisan config:clear >/dev/null

if [ "${1:-}" = "serve" ]; then
    php-fpm --daemonize
    exec nginx -g 'daemon off;'
fi

exec "$@"
