# 07. Installation Guide

Panduan ini menggunakan konfigurasi PostgreSQL + PostGIS yang sesuai dengan migration spasial proyek.

## 7.1 Persiapan

Pastikan tersedia:
- PHP 8.3 atau versi yang memenuhi `^8.3`.
- Composer.
- PostgreSQL dengan PostGIS.
- Ekstensi PHP `pdo_pgsql` dan `pgsql`.

Periksa versi:

```bash
php -v
composer --version
```

Periksa ekstensi PHP:

```bash
php -m
```

Pastikan `pdo_pgsql` dan `pgsql` muncul.

## 7.2 Clone dan Instalasi

```bash
git clone https://github.com/Ikhsanyaaa/Mine-Route-Safatey-GIS.git
cd Mine-Route-Safatey-GIS/backend-laravel
composer install
```

## 7.3 Environment

Salin template:

```bash
cp .env.example .env
```

Pada Windows:

```bat
copy .env.example .env
```

Edit `.env`:

```env
APP_NAME="MineRoute Safety GIS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=mineroute
DB_USERNAME=postgres
DB_PASSWORD=your_database_password
```

File `.env.example` saat ini menetapkan `DB_CONNECTION=sqlite` secara default. Ubah menjadi `pgsql` seperti konfigurasi di atas sebelum menjalankan migration untuk database spasial.

## 7.4 Database

Buat database:

```sql
CREATE DATABASE mineroute;
```

Pastikan PostGIS tersedia. Migration pertama menjalankan:

```sql
CREATE EXTENSION IF NOT EXISTS postgis;
```

Jika gagal karena izin, administrator PostgreSQL perlu memasang/mengaktifkan PostGIS atau memberikan hak yang sesuai.

## 7.5 Generate Key dan Migration

```bash
php artisan key:generate
php artisan migrate
```

Untuk memeriksa status migration:

```bash
php artisan migrate:status
```

## 7.6 Menjalankan Aplikasi

```bash
php artisan serve
```

Akses:

- Peta: `http://127.0.0.1:8000/map`
- Halaman awal Laravel: `http://127.0.0.1:8000/`

## 7.7 Build Aset (Jika Diperlukan)

Aplikasi peta utama menggunakan CSS dan JavaScript di Blade serta memuat MapLibre dari CDN. Jika mengubah aset Vite yang tersedia, gunakan:

```bash
npm install
npm run build
```

## 7.8 Troubleshooting

### `could not find driver`

Pastikan ekstensi PHP `pdo_pgsql` aktif pada konfigurasi PHP yang digunakan CLI dan web server.

### `extension "postgis" is not available`

Pastikan PostGIS terpasang pada server PostgreSQL dan tersedia untuk versi PostgreSQL yang digunakan.

### Koneksi database gagal

Periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Pastikan service PostgreSQL aktif.

### Peta atau tile tidak muncul

Periksa koneksi internet, console browser, ketersediaan tile provider, dan aturan akses/atribusi penyedia tile.

### API mengembalikan 404

Pastikan URL, prefix `/api`, dan ID resource benar. Periksa daftar route dengan:

```bash
php artisan route:list
```
