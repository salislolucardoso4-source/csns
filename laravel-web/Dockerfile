FROM php:8.3-fpm-alpine

RUN apk add --no-cache git curl zip unzip libpng-dev libwebp-dev oniguruma-dev icu-dev \
    && docker-php-ext-configure gd --with-webp \
    && docker-php-ext-install pdo_mysql mbstring gd intl opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN mkdir -p storage bootstrap/cache && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 9000
CMD ["php-fpm"]
