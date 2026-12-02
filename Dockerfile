FROM composer:2 AS php_dependencies

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-scripts \
    --no-progress

COPY . .
RUN composer dump-autoload \
    --no-dev \
    --classmap-authoritative \
    --no-scripts \
    --no-interaction \
    && php artisan package:discover --ansi

FROM node:22-alpine AS frontend_assets

WORKDIR /var/www/html

COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY vite.config.js ./
COPY public ./public
COPY --from=php_dependencies /var/www/html/vendor ./vendor

RUN npm run build

FROM php:8.4-fpm-alpine AS runtime

RUN apk add --no-cache nginx supervisor curl libxml2 oniguruma libpq \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS curl-dev libxml2-dev oniguruma-dev postgresql-dev \
    && docker-php-ext-install -j"$(nproc)" curl dom mbstring opcache pdo_pgsql xml \
    && apk del .build-deps

WORKDIR /var/www/html

COPY --from=php_dependencies --chown=www-data:www-data /var/www/html ./
COPY --from=frontend_assets --chown=www-data:www-data /var/www/html/public/build ./public/build
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/php-fpm-pool.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-render.ini
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/start.sh /usr/local/bin/start.sh

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x /usr/local/bin/start.sh

EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]
