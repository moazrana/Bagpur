FROM composer:2 AS vendor
WORKDIR /app
COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY backend/ ./
RUN composer dump-autoload --optimize --no-dev

FROM php:8.3-fpm-alpine
RUN apk add --no-cache icu-libs libzip libpng libjpeg-turbo libwebp freetype \
 && apk add --no-cache --virtual .b icu-dev libzip-dev libpng-dev libjpeg-turbo-dev libwebp-dev freetype-dev $PHPIZE_DEPS \
 && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
 && docker-php-ext-install -j$(nproc) pdo_mysql intl zip gd bcmath opcache \
 && apk del .b
RUN { echo 'upload_max_filesize=20M'; echo 'post_max_size=80M'; echo 'memory_limit=256M'; echo 'opcache.enable=1'; } > /usr/local/etc/php/conf.d/bagpur.ini
WORKDIR /var/www/backend
COPY --from=vendor /app ./
RUN rm -f .env && chown -R www-data:www-data storage bootstrap/cache
COPY deploy/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]
CMD ["php-fpm"]
