🚀 CRUD Multi-Container (Laravel + MySQL + Docker)
📘 Deskripsi:
Project ini menjalankan aplikasi Laravel di dalam Docker dengan tiga layanan utama:
PHP 8.2 + Composer (Laravel App)
Nginx (Web Server)
MySQL (Database)

Cukup jalankan satu perintah:
docker compose up -d --build

atau jika sudah pernah di-build sebelumnya:
docker compose up -d
Aplikasi Laravel akan otomatis ter-setup dan siap digunakan.

⚙️ Arsitektur
app → Container PHP + Laravel
web → Container Nginx
db → Container MySQL
Semua diatur dan dijalankan melalui Docker Compose


📂 Struktur Folder
Pastikan struktur folder project seperti ini:
C:\myapp
│
├── docker-compose.yml
├── docker/
│   ├── php/
│   │   ├── Dockerfile
│   │   └── start.sh
│   └── nginx/
│       └── default.conf
└── src/
    └── delvira/   ← folder utama project Laravel

🧩 Persiapan Awal
Pastikan Docker Desktop sudah berjalan 🐳
Jalankan PowerShell atau Terminal sebagai Administrator
Arahkan ke folder project:
cd C:\myapp

🚀 Cara Menjalankan Project
🔸 1. Build & Jalankan Semua Container Sekaligus
Jika pertama kali menjalankan:
docker compose up -d --build

Jika sudah pernah di-build sebelumnya (tidak perlu rebuild image):
docker compose up -d


Kedua perintah di atas akan otomatis:
Membuat container untuk PHP, Nginx, dan MySQL
Menjalankan Composer (composer install)
Membuat file .env jika belum ada
Generate APP_KEY Laravel
Menjalankan migrasi database
Semua otomatis lewat file start.sh.

🌐 Akses Aplikasi

Setelah container aktif (docker ps untuk memastikan), buka di browser:

👉 http://localhost:8080