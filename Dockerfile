# Node 16.20.2 / npm 8.19.4, pinned to the verified image digest.
FROM node:16-bullseye@sha256:cd59a61258b82b86c1ff0ead50c8a689f6c3483c5ed21036e11ee741add419eb AS frontend

WORKDIR /build

COPY app/package.json app/package-lock.json ./
RUN npm ci --legacy-peer-deps --no-audit --no-fund

COPY app/resources/ ./resources/
COPY app/webpack.mix.js ./
RUN npm run production

# PHP 8.0.30: the compatibility baseline for this Laravel 6 application.
FROM php:8.0-fpm@sha256:b07b8df17506cdb370945d942c5f12356af2d078005ded8b195f7e17129de9d1 AS application

ARG APP_ENV=production

ENV APP_ENV=${APP_ENV} \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_HOME=/tmp/composer

# PHP 8.0 is frozen on Debian's 2023 snapshot. This keeps the legacy Laravel 6
# baseline reproducible until the framework is upgraded to a supported release.
# hadolint ignore=DL3008
RUN sed -i \
        -e 's|^deb http://deb.debian.org|# &|' \
        -e 's|^# deb http://snapshot.debian.org|deb [check-valid-until=no] http://snapshot.debian.org|' \
        /etc/apt/sources.list \
    && apt-get -o Acquire::Check-Valid-Until=false update \
    && apt-get install -y --no-install-recommends \
    curl \
    git \
    libonig-dev \
    libpng-dev \
    libxml2-dev \
    nginx \
    supervisor \
    unzip \
    zip \
    && docker-php-ext-install bcmath exif gd mbstring pcntl pdo_mysql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer 2.7.9, pinned independently of the PHP runtime.
COPY --from=composer:2.7@sha256:cb3483dc851665462a66c59982577dfbbde0ae2059e8b5550c2f49f44b8c333e /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY app/composer.json app/composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader

COPY app/ ./
COPY --from=frontend /build/public/css/app.css ./public/css/app.css
COPY --from=frontend /build/public/js/app.js ./public/js/app.js
COPY --from=frontend /build/public/mix-manifest.json ./public/mix-manifest.json
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /tmp/composer /tmp/nginx \
    && composer dump-autoload --no-dev --optimize \
    && ln -s ../storage/app/public public/storage \
    && chown -R www-data:www-data /var/www /tmp/composer /tmp/nginx /var/lib/nginx /var/log/nginx \
    && chmod -R ug+rw storage bootstrap/cache \
    && sed -i 's/^user = /; user = /; s/^group = /; group = /' /usr/local/etc/php-fpm.d/www.conf \
    && chmod +x /usr/local/bin/entrypoint.sh

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD curl -fsS http://127.0.0.1:8080/health >/dev/null || exit 1
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]

# Optional test image; the default final image keeps production dependencies.
FROM application AS testing
HEALTHCHECK NONE
USER root
RUN composer install --prefer-dist --no-interaction --no-progress --no-scripts \
    && chown -R www-data:www-data vendor
USER www-data
ENTRYPOINT ["php", "vendor/bin/phpunit"]
CMD []

FROM application AS runtime
