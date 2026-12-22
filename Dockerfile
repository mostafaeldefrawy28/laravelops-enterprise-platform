# Node 22.23.3 / npm 10.9.9, pinned to the verified image digest.
FROM node:22.23.3-bookworm-slim@sha256:c3de60bf2f9dd0ac6370e6117950ff62d6e339527e7472301c9c78a017978392 AS frontend

WORKDIR /build

COPY app/package.json app/package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY app/resources/ ./resources/
RUN npm run production

# PHP 8.3.35 on Alpine 3.23, pinned to the verified image digest.
FROM php:8.3.35-fpm-alpine3.23@sha256:1ea39a587abe12a0ef4b02c3b2d26e718780dde34de2a7f296fb599cdb845597 AS php-extensions

# Compile extensions outside the runtime image so compilers, headers, and
# development libraries are not shipped in production.
# hadolint ignore=DL3018,SC2086
RUN apk add --no-cache --virtual .php-build-deps $PHPIZE_DEPS oniguruma-dev libpng-dev \
    && docker-php-ext-install bcmath exif gd mbstring pcntl pdo_mysql

FROM php-extensions AS composer-production

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_HOME=/tmp/composer

# hadolint ignore=DL3018
RUN apk add --no-cache git unzip

# Composer 2.7.9, pinned independently of the PHP runtime.
COPY --from=composer:2.7@sha256:cb3483dc851665462a66c59982577dfbbde0ae2059e8b5550c2f49f44b8c333e /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY app/composer.json app/composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader

COPY app/ ./
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --no-dev --optimize

FROM composer-production AS composer-testing

RUN composer install --prefer-dist --no-interaction --no-progress --no-scripts \
    && composer dump-autoload --optimize

FROM php:8.3.35-fpm-alpine3.23@sha256:1ea39a587abe12a0ef4b02c3b2d26e718780dde34de2a7f296fb599cdb845597 AS application

ARG APP_ENV=production

ENV APP_ENV=${APP_ENV}

# nginx serves static assets and forwards PHP to local FPM. PHP build
# dependencies stay in the earlier stages.
# hadolint ignore=DL3018
RUN deluser www-data \
    && addgroup -S -g 33 www-data \
    && adduser -S -D -H -u 33 -G www-data -s /sbin/nologin www-data \
    && apk upgrade --no-cache \
    && apk add --no-cache libpng nginx

COPY --from=php-extensions /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-extensions /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/

WORKDIR /var/www

COPY --from=composer-production --chown=www-data:www-data /var/www/ ./
COPY --from=frontend --chown=www-data:www-data /build/public/css/app.css ./public/css/app.css
COPY --from=frontend --chown=www-data:www-data /build/public/js/app.js ./public/js/app.js
COPY --from=frontend --chown=www-data:www-data /build/public/mix-manifest.json ./public/mix-manifest.json
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN mkdir -p /tmp/nginx \
    && ln -s ../storage/app/public public/storage \
    && chown -R www-data:www-data /tmp/nginx /var/lib/nginx /var/log/nginx \
    && chmod -R ug+rw storage bootstrap/cache \
    && sed -i 's/^user = /; user = /; s/^group = /; group = /' /usr/local/etc/php-fpm.d/www.conf \
    && chmod +x /usr/local/bin/entrypoint.sh

# Use the numeric UID and GID assigned to www-data above.
USER 33:33
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD ["curl", "-fsS", "-o", "/dev/null", "http://127.0.0.1:8080/health"]
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["serve"]

# Optional test image; the default final image keeps production dependencies.
FROM application AS testing
HEALTHCHECK NONE
USER 0
# The test-only image installs Composer tooling so the independent import
# application can resolve its own checked-in lock file during CI.
# hadolint ignore=DL3018
RUN apk add --no-cache git unzip
COPY --from=composer:2.7@sha256:cb3483dc851665462a66c59982577dfbbde0ae2059e8b5550c2f49f44b8c333e /usr/bin/composer /usr/bin/composer
COPY --from=composer-testing --chown=www-data:www-data /var/www/vendor/ ./vendor/
USER 33:33
ENTRYPOINT ["php", "vendor/bin/phpunit"]
CMD []

FROM application AS runtime
