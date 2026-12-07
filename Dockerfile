FROM php:8.4-cli

# Install dependensi sistem & ekstensi PHP Laravel
RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev libpng-dev libonig-dev libxml2-dev libicu-dev libpq-dev \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd intl zip

# Install Node.js & NPM untuk build tampilan frontend
RUN curl -fsSL https://nodesource.com | bash - \
    && apt-get install -y nodejs

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install library Laravel & build aset
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm install && npm run build

# Beri izin folder storage & cache Laravel
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
