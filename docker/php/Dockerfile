# Gunakan base image PHP 8.2 dengan ekstensi yang diperlukan Laravel
FROM php:8.2-fpm

# Install dependency sistem
RUN apt-get update && apt-get install -y \
    zip unzip git curl libpng-dev libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory di dalam container
WORKDIR /var/www/html

# Copy seluruh project Laravel ke dalam container (opsional, tergantung bind volume)
COPY ./src/delvira /var/www/html

# Tambahkan entrypoint script agar Laravel auto-setup saat container start
COPY ./docker/php/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

ENTRYPOINT ["sh", "/usr/local/bin/start.sh"]
