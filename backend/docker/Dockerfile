FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/backend

COPY backend/ /var/www/backend/

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN a2enmod rewrite
COPY backend/docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
RUN chmod +x /var/www/backend/docker/entrypoint.sh

ENTRYPOINT ["/var/www/backend/docker/entrypoint.sh"]
