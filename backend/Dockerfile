FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        libzip-dev \
        libsqlite3-dev \
        unzip \
        git \
    && docker-php-ext-install pdo_pgsql pgsql pdo_sqlite zip bcmath \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .

RUN composer dump-autoload --optimize \
    && cp docker/apache.conf /etc/apache2/sites-available/000-default.conf \
    && cp docker/entrypoint.sh /usr/local/bin/entrypoint.sh \
    && sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && touch .env \
    && chown -R www-data:www-data storage bootstrap/cache .env

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
