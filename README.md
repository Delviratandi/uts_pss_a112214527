# CRUD Multi-Container (Laravel + MySQL + Docker)
# Berikut Ini Adalah Cara Menjalankan Dan Menginstall Ulang Project
# Agar Tidak Terjadi Error Perhatikan Langkah" Secara seksama.

## Arsitektur
- **Laravel (PHP + Nginx)** → Container Web
- **MySQL** → Container Database
- **Docker Compose** → Menjalankan semua container secara bersamaan

### ---------------Cara Install Ulang Project Laravel di Docker-----------------##
# 🚀 Panduan Install Ulang & Menjalankan Project Laravel di Docker
## 📦 Struktur Project
Pastikan struktur folder kamu seperti ini:
C:\myapp
│
├── docker-compose.yml
├── docker/
│ ├── php/
│ │ └── Dockerfile
│ └── nginx/
│ └── default.conf
└── src/
└── delvira/ ← Folder utama project Laravel

## ⚙️ 1. Persiapan Awal
Sebelum mulai:
- Pastikan **Docker Desktop** sudah berjalan 🐳
- Jalankan **PowerShell sebagai Administrator**
- Arahkan ke folder project:
  cd C:\myapp

2. Hapus Project & Container Lama
Untuk membersihkan container, network, dan volume lama:
docker-compose down -v

3. Build Ulang Docker Image
Bangun ulang semua image dari awal:
docker-compose build --no-cache

4. Jalankan Semua Container
Jalankan seluruh service (PHP, Nginx, dan MySQL):
docker-compose up -d
Cek apakah semua container sudah aktif:
docker ps

5. Masuk ke Container Laravel
Masuk ke dalam container aplikasi:
docker-compose exec app bash
Lalu jalankan perintah berikut di dalam container:
composer install
Setelah itu ketikan perintah dibawah ini :
cp .env.example .env
Kemudian megenerate dengan masukkan perintah ini:
php artisan key:generate

6. Konfigurasi Database (.env)
Pastikan file .env di src/delvira/.env berisi konfigurasi yang sesuai dengan docker-compose.yml:
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=myapp
DB_USERNAME=myappuser
DB_PASSWORD=secret

7. Migrasi Database
Jalankan migrasi dan seeding:
php artisan migrate --seed

8. Akses dari Browser
Akses project Laravel di browser:
http://localhost:8080


## ----------- Cara Menjalankan -------------##


1. Jalankan perintah:
   docker-compose up -d --build

2. Masuk ke container Laravel:
   docker exec -it myapp_app bash
   berikut kemudian cara keluar dari container (ketikkan):
   exit
3. Jalankan migrasi database:
    php artisan migrate
4. Akses aplikasi di:
   http://localhost:8080/products

Volume
Data MySQL disimpan di volume db_data agar tidak hilang saat container dihapus.
---
## ✅ 8️⃣ Jalankan Project
cd C:\myapp
docker compose up -d
Lalu buka di browser:
👉 http://localhost:8080/products

Berikut adalah cara migrate di dalam container Laravel :
docker-compose exec app php artisan migrate


## ❗Solusi Error: autoload.php Tidak Tersedia ##

Jika muncul error seperti:
Warning: require(/var/www/html/vendor/autoload.php): Failed to open stream: No such file or directory

✅ Solusinya:
Masuk ke container:
docker-compose exec app bash

Jalankan 3 Perintah dibawah ini :
composer install
php artisan key:generate
php artisan config:clear

Kemudian Keluar dari container:
exit

Setelah itu , Restart container:
docker-compose restart
