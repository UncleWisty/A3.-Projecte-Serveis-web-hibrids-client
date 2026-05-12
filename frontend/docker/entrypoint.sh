#!/usr/bin/env sh
set -e

if [ -f /var/www/frontend/.env.docker ] && [ ! -f /var/www/frontend/.env ]; then
    cp /var/www/frontend/.env.docker /var/www/frontend/.env
fi

php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize

exec apache2-foreground
