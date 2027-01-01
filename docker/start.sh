#!/bin/sh
set -e
sed -i "s/Listen 80$/Listen ${PORT:-10000}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf
php artisan migrate --force
php docker/create-admin.php
php artisan subscriptions:expire
php artisan optimize:clear
php artisan config:cache
php artisan view:cache
php artisan storage:link --force
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
