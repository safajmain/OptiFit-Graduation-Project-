FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

FROM php:8.3-apache AS php-base

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates \
        libcurl4-openssl-dev \
        libxml2-dev \
        libonig-dev \
    && docker-php-ext-install -j"$(nproc)" bcmath curl dom mbstring pdo_mysql \
    && test -s /etc/ssl/certs/ca-certificates.crt \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf '\nexpose_php=Off\n' >> "$PHP_INI_DIR/php.ini" \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

FROM php-base AS dependencies

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

ENV COMPOSER_ALLOW_SUPERUSER=1

COPY . .

RUN composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --optimize-autoloader \
        --no-scripts \
    && php artisan package:discover --ansi

FROM php-base AS app

WORKDIR /var/www/html

COPY --from=dependencies /var/www/html /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/ports.conf /etc/apache2/ports.conf
COPY docker/entrypoint.sh /usr/local/bin/optifit-entrypoint

RUN mkdir -p \
        storage/app/private \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/framework/testing \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache \
    && chmod 755 /usr/local/bin/optifit-entrypoint

ENV APP_ENV=production \
    APP_DEBUG=false \
    MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt \
    PORT=10000

EXPOSE 10000

ENTRYPOINT ["optifit-entrypoint"]
CMD ["apache2-foreground"]
