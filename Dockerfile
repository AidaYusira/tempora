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

ENV APP_KEY=base64:qW3eR5tY7uI9oP1aS3dF5gH7jK9lZ1xC3vB5nM7qW9e=
ENV APP_ENV=production
ENV APP_DEBUG=true
ENV APP_URL=https://striking-balance-production.up.railway.app/
ENV ASSET_URL=https://striking-balance-production.up.railway.app/

EXPOSE 8080
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]

