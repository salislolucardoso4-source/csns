# IT Company Monorepo — Hybrid Architecture (Laravel 12 + Go Fiber)

## Struktur Folder
- `laravel-web/`: Laravel 12 (Migrations, Seeders, Admin CMS, Public Blade Views, Storage Media)
- `go-api/`: Go Fiber v2 + GORM High-Performance Public REST API (`/api/v1/...`)
- `docker/nginx/default.conf`: Reverse proxy yang meneruskan `/api/v1/*` ke Go dan `/*` ke Laravel
- `docker-compose.yml`: Stack lengkap (Nginx, Laravel PHP-FPM, Go Fiber, MySQL 8.0, Mailpit)

## Catatan Setup Laravel 12 Skeleton
Folder `laravel-web/` berisi seluruh kode domain (Migrations, Seeders, Models, Controllers, Middleware, Requests, Mail, Routes, Views, Dockerfile).
Jika belum menginisialisasi vendor/skeleton Laravel 12 di `laravel-web/`, jalankan:
```bash
composer create-project laravel/laravel temp-laravel "^12.0"
# Lalu salin folder app/, database/, routes/, resources/views/, Dockerfile dari laravel-web/ ke proyek Laravel 12 tersebut
```

## Menjalankan dengan Docker Compose
```bash
docker compose up -d --build
docker compose exec laravel-web php artisan key:generate
docker compose exec laravel-web php artisan migrate --seed
docker compose exec laravel-web php artisan storage:link
```

## Akses Layanan
- Public Website: http://localhost
- Admin Panel: http://localhost/admin (`admin@company-it.test` / `password123`)
- Go REST API: http://localhost/api/v1/products
- Mailpit SMTP UI: http://localhost:8025
