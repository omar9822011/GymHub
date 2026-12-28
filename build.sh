#!/bin/sh
set -e
composer install --optimize-autoloader --no-dev --no-interaction
chown -R www-data:www-data storage bootstrap/cache
