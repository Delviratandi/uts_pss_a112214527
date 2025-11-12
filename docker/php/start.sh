#!/bin/sh

cd /var/www/html

# Pastikan composer sudah jalan
if [ ! -d "vendor" ]; then
    echo "📦 Installing Composer dependencies..."
    composer install
fi

# Pastikan file .env ada
if [ ! -f ".env" ]; then
    echo "⚙️  Copying .env.example to .env..."
    cp .env.example .env
fi

# Generate app key
echo "🔑 Generating application key..."
php artisan key:generate --force

# Tunggu database siap sebelum migrate
echo "⏳ Waiting for database to be ready..."
until php -r "try { new PDO('mysql:host=db;dbname=myapp','myappuser','secret'); } catch (Exception \$e) { exit(1); }"; do
  sleep 3
  echo "⏳ Still waiting for database..."
done

# Jalankan migrasi (tanpa error meski tabel sudah ada)
echo "🗃️  Running migrations..."
php artisan migrate --force || true

echo "✅ Laravel is ready!"
php-fpm
