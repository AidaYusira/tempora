FROM php:8.4-cli

# Install dependensi sistem, Node.js, NPM, & ekstensi PHP Laravel
RUN apt-get update && apt-get install -y \
    git unzip curl nodejs npm libzip-dev libpng-dev libonig-dev libxml2-dev libicu-dev libpq-dev \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd intl zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install library Laravel & build aset
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm install && npm run build || true

# Buat folder storage & cache Laravel yang kosong agar tidak hilang
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD ["sh", "-c", "cp -n .env.example .env || true && php artisan key:generate --force && php artisan serve --host=0.0.0.0 --port=8080"]
