# MineRoute Safety GIS

Web GIS untuk memantau jalur angkut tambang terbuka (*haul routes*) dan titik bahaya (*hazard points*) seperti tikungan buta, tanjakan curam, dan genangan air. Data disimpan menggunakan PostgreSQL + PostGIS dan ditampilkan pada peta interaktif berbasis Leaflet.js.

## Stack Teknologi

- **Backend**: Laravel 13 (PHP 8.4) — *Catatan: proyek dibuat dengan `composer create-project laravel/laravel`, sehingga menggunakan versi terbaru Laravel 13 dengan struktur routing & migration modern yang kompatibel dengan Laravel 11+*
- **Database**: PostgreSQL + PostGIS
- **Paket Spasial**: `matanyadaev/laravel-eloquent-spatial`
- **Frontend Peta**: Blade + MapLibre GL JS (via CDN unpkg, tanpa Node.js/build step) dengan citra satelit, elevasi medan 3D (DEM Terrarium), proyeksi Globe, dan opsi Google Hybrid / OpenTopoMap / OSM

## Prasyarat

- PHP 8.2+ dengan ekstensi `pdo_pgsql` dan `pgsql` aktif di `php.ini`
- Composer
- PostgreSQL berjalan di `127.0.0.1:5432` dengan ekstensi **PostGIS** terpasang

## Cara Setup

1. **Buat database PostgreSQL** (jika belum ada):
   ```sql
   CREATE DATABASE mineroute;
   ```

2. **Sesuaikan file `.env`** di dalam folder `backend-laravel/.env` sesuai kredensial PostgreSQL lokal Anda:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=mineroute
   DB_USERNAME=postgres
   DB_PASSWORD=postgres
   ```

3. **Jalankan migrasi database** (otomatis mengaktifkan ekstensi PostGIS `CREATE EXTENSION IF NOT EXISTS postgis` dan membuat tabel `haul_routes` serta `hazard_points`):
   ```bash
   cd backend-laravel
   php artisan migrate
   ```

4. **Jalankan server pengembangan Laravel**:
   ```bash
   php artisan serve
   ```

## Akses Peta Interaktif

Buka browser dan kunjungi:

- **Peta GIS**: [http://127.0.0.1:8000/map](http://127.0.0.1:8000/map)

### Digitasi Jalan dari Citra

Saat **Digitasi Jalan** dimulai, peta otomatis beralih ke Google Satelit murni, menonaktifkan sementara label/peta jalan, heatmap, dan mode 3D, lalu mengunci pilihan basemap. Klik titik-titik berurutan mengikuti badan jalan yang terlihat pada citra. Pengaturan peta sebelumnya dipulihkan saat digitasi selesai atau dibatalkan.

Garis yang tersimpan berasal dari titik yang dipilih pengguna, bukan geometri jalan dari Google Maps, OSM, atau basemap lain. Deteksi otomatis jalan dari intensitas/warna piksel belum tersedia; hasil digitasi tetap perlu diperiksa terhadap resolusi dan ketajaman citra.

## Daftar Endpoint API

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/api/haul-routes` | Mengambil semua jalur angkut (termasuk panjang rute `length_meters` dari PostGIS dan titik bahaya) sebagai GeoJSON `FeatureCollection` |
| `POST` | `/api/haul-routes` | Menambahkan jalur angkut baru (`LineString`) |
| `GET` | `/api/haul-routes/{id}` | Mengambil satu jalur angkut beserta titik bahayanya sebagai GeoJSON `FeatureCollection` |
| `DELETE` | `/api/haul-routes/{id}` | Menghapus jalur angkut beserta titik bahayanya |
| `POST` | `/api/hazard-points` | Menambahkan titik bahaya baru (`Point`) pada jalur tertentu |
| `PATCH` | `/api/hazard-points/{id}/status` | Memperbarui status titik bahaya (`pending`, `in_progress`, `resolved`) |
| `DELETE` | `/api/hazard-points/{id}` | Menghapus titik bahaya |

### Contoh Payload API

**1. Tambah Jalur Angkut (`POST /api/haul-routes`)**
```json
{
  "name": "Haul Road Pit A - ROM",
  "path": [
    [116.000, -2.000],
    [116.012, -2.005],
    [116.025, -2.010]
  ]
}
```

**2. Tambah Titik Bahaya (`POST /api/hazard-points`)**
```json
{
  "haul_route_id": 1,
  "type": "blind_curve",
  "description": "Tikungan tajam tanpa cermin cembung di KM 2.4",
  "location": [116.012, -2.005],
  "photo_url": null
}
```
Nilai `type` yang valid: `blind_curve`, `slope`, `flooding`.

**3. Perbarui Status Titik Bahaya (`PATCH /api/hazard-points/1/status`)**
```json
{
  "status": "in_progress"
}
```
Nilai `status` yang valid: `pending`, `in_progress`, `resolved`.
