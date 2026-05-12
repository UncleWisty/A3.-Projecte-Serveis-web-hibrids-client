FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip curl ca-certificates gnupg \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/frontend

COPY frontend/ /var/www/frontend/

RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm install
RUN npm run build

RUN chown -R www-data:www-data /var/www/frontend/storage /var/www/frontend/bootstrap/cache

RUN a2enmod rewrite
COPY frontend/docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
RUN chmod +x /var/www/frontend/docker/entrypoint.sh

ENTRYPOINT ["/var/www/frontend/docker/entrypoint.sh"]
