FROM node:22 AS assets
WORKDIR /app
COPY . .
RUN npm install && npm run build

FROM php:8.4-apache
RUN apt-get update && apt-get install -y git unzip libpq-dev libzip-dev libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql gd zip \
    && a2enmod rewrite
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\nAllowOverride All\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel
WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer install --optimize-autoloader --no-dev --no-interaction \
    && sed -i 's/\r$//' docker/start.sh \
    && chown -R www-data:www-data storage bootstrap/cache
CMD ["sh", "docker/start.sh"]
