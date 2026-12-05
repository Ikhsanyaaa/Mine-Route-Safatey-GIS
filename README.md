# MineRoute Safety GIS

**Web-based Geographic Information System for Mining Haul Routes and Hazard Monitoring**

MineRoute Safety GIS adalah aplikasi Web GIS untuk memvisualisasikan jalur angkut (*haul routes*) dan mengelola titik bahaya (*hazard points*) pada area pertambangan terbuka. Aplikasi menyediakan peta interaktif untuk digitasi jalur secara manual, pencatatan lokasi bahaya, serta analisis indikatif kondisi medan berdasarkan data elevasi digital (DEM).

> **Catatan keselamatan:** hasil analisis DEM merupakan indikator awal untuk membantu peninjauan, bukan pengganti survei lapangan, inspeksi keselamatan, pengukuran geoteknik, atau SOP operasional tambang. Ambang yang digunakan di aplikasi bukan standar keselamatan universal.

## Fitur Utama

- Peta interaktif dengan pilihan basemap Google Satellite, Google Hybrid, Esri World Imagery, OpenTopoMap, dan OpenStreetMap.
- Digitasi jalur angkut secara manual dengan memilih titik-titik koordinat pada peta.
- Penyimpanan geometri jalur sebagai `LineString` dan titik bahaya sebagai `Point` menggunakan PostGIS dengan SRID 4326.
- Pengelolaan titik bahaya: `blind_curve`, `slope`, `flooding`, dan `cliff`.
- Pengelolaan status titik bahaya: `pending`, `in_progress`, dan `resolved`.
- Perhitungan panjang jalur dalam meter menggunakan fungsi spasial PostGIS.
- Visualisasi heatmap elevasi, heatmap bahaya jalan, dan tampilan medan 3D.
- Analisis indikatif kelandaian dan potensi tepi jurang berdasarkan sampel DEM.
- Profil elevasi jalur yang dipilih dan informasi koordinat/elevasi pada posisi kursor.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13 |
| Bahasa backend | PHP `^8.3` (sesuai `composer.json`) |
| Database | PostgreSQL |
| Ekstensi spasial | PostGIS |
| Spatial ORM | `matanyadaev/laravel-eloquent-spatial` |
| Tampilan | Laravel Blade, HTML, CSS, JavaScript |
| Peta | MapLibre GL JS 5.24.1 |
| Format pertukaran spasial | GeoJSON |
| Data elevasi | Terrarium DEM tiles |

## Struktur Repository

```text
Mine-Route-Safatey-GIS/
├── backend-laravel/
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── HaulRouteController.php
│   │   │   └── HazardPointController.php
│   │   └── Models/
│   │       ├── HaulRoute.php
│   │       └── HazardPoint.php
│   ├── database/migrations/
│   ├── resources/views/
│   │   └── map.blade.php
│   ├── routes/
│   │   ├── api.php
│   │   └── web.php
│   ├── tests/
│   ├── composer.json
│   └── .env.example
├── docs/
└── README.md
```

## Persyaratan Sistem

- PHP 8.3 atau versi yang memenuhi batas `^8.3` pada `composer.json`.
- Composer.
- PostgreSQL.
- Ekstensi PostGIS terpasang pada server PostgreSQL.
- Ekstensi PHP `pdo_pgsql` dan `pgsql`.
- Node.js dan npm hanya diperlukan jika ingin menjalankan proses aset Vite; peta utama memuat MapLibre GL JS melalui CDN.

## Instalasi dan Menjalankan Aplikasi

Semua perintah berikut dijalankan dari direktori repository.

### 1. Clone repository

```bash
git clone https://github.com/Ikhsanyaaa/Mine-Route-Safatey-GIS.git
cd Mine-Route-Safatey-GIS/backend-laravel
```

### 2. Instal dependensi PHP

```bash
composer install
```

### 3. Siapkan file environment

Linux/macOS:

```bash
cp .env.example .env
```

Windows Command Prompt:

```bat
copy .env.example .env
```

Edit `.env` dan atur koneksi PostgreSQL. File `.env.example` pada repository saat ini menggunakan SQLite sebagai nilai awal, sehingga konfigurasi PostgreSQL harus diaktifkan secara eksplisit:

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
DB_PASSWORD=password_database_anda
```

Jangan memasukkan file `.env` yang berisi kredensial ke Git.

### 4. Buat database

Buat database PostgreSQL bernama `mineroute`, misalnya melalui `psql`:

```sql
CREATE DATABASE mineroute;
```

Pastikan instalasi PostgreSQL menyediakan PostGIS dan akun database memiliki izin untuk mengaktifkan ekstensi. Migration jalur angkut menjalankan:

```sql
CREATE EXTENSION IF NOT EXISTS postgis;
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Jalankan migration

```bash
php artisan migrate
```

Migration aplikasi membuat tabel `haul_routes` dan `hazard_points`. Tabel bawaan Laravel untuk users, cache, dan jobs juga didefinisikan dalam migration proyek.

### 7. Jalankan server

```bash
php artisan serve
```

Buka halaman peta:

- `http://127.0.0.1:8000/map`

Halaman `/` menampilkan halaman welcome Laravel.

## Dokumentasi Teknis

Dokumentasi rinci tersedia di folder [`docs/`](docs/):

1. [Project Overview](docs/01-project-overview.md)
2. [System Requirements](docs/02-system-requirements.md)
3. [System Architecture](docs/03-system-architecture.md)
4. [Database Design](docs/04-database-design.md)
5. [API Documentation](docs/05-api-documentation.md)
6. [GIS Implementation](docs/06-gis-implementation.md)
7. [Installation Guide](docs/07-installation-guide.md)
8. [User Guide](docs/08-user-guide.md)
9. [Testing Documentation](docs/09-testing-documentation.md)

## Batasan dan Catatan Interpretasi

- Digitasi jalur dilakukan manual dengan memilih titik di atas citra. Aplikasi tidak mengekstrak geometri jalan secara otomatis dari piksel citra satelit.
- Analisis kelandaian dan potensi tepi jurang bergantung pada ketersediaan dan resolusi DEM. Interpolasi tidak menambah resolusi native DEM.
- Peringatan kelandaian dimulai pada 8%; nilai ini merupakan ambang peninjauan pada implementasi, bukan penetapan bahwa jalur di bawah ambang tersebut aman.
- Pemindaian indikasi drop elevasi dilakukan pada sisi jalur, dimulai pada jarak 5 m dan berakhir pada 10 m dari centerline. Drop DEM 6 m menjadi ambang kandidat. Hasil bukan survei tepi tebing dan harus diverifikasi di lapangan.
- Kandidat bahaya otomatis dipisahkan sekurang-kurangnya 60 m untuk mengurangi marker yang berdekatan. Jarak ini bukan jarak aman operasional.
- Genangan (`flooding`) dicatat sebagai laporan manual; aplikasi tidak mendeteksi keberadaan air secara otomatis dari DEM atau citra dasar.
- API pada `routes/api.php` saat ini tidak diberi middleware autentikasi khusus. Jangan mengekspos deployment publik tanpa menambahkan autentikasi, otorisasi, pembatasan akses, dan perlindungan yang sesuai.

## Pengujian

Jalankan:

```bash
php artisan test
```

Folder `tests/` pada snapshot repository yang diperiksa masih berisi contoh pengujian bawaan Laravel. Karena itu, hasil test bawaan tidak boleh dianggap sebagai bukti bahwa seluruh fitur GIS telah diuji.

## Kontribusi

Perubahan kode dan dokumentasi dapat diajukan melalui pull request. Sertakan ringkasan perubahan, langkah reproduksi, dan hasil pengujian yang relevan.

## Author

**Ikhsan**  
GitHub: [@Ikhsanyaaa](https://github.com/Ikhsanyaaa)

## License

Lisensi proyek perlu ditetapkan secara eksplisit sebelum repository didistribusikan atau digunakan ulang. Lisensi MIT yang tercantum pada kerangka Laravel bukan otomatis lisensi untuk keseluruhan proyek ini.
