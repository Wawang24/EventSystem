FROM php:8.3-cli
RUN apt-get update && apt-get install -y git unzip libsqlite3-dev libzip-dev && docker-php-ext-install pdo_sqlite zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader
RUN touch database/database.sqlite
EXPOSE 8000
CMD php artisan migrate --force && php artisan db:seed --force && php artisan storage:link; php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
