FROM php:8.2-fpm

# Install dependencies Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Set working directory
WORKDIR /var/www/html

# Copy composer (opsional, kalau mau install packages)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
