# 02. System Requirements

## 2.1 Persyaratan Perangkat Lunak

| Komponen | Persyaratan |
|---|---|
| PHP | `^8.3`, sesuai `composer.json` |
| Framework | Laravel `^13.17` |
| Composer | Versi yang kompatibel dengan dependency Laravel |
| Database | PostgreSQL |
| Ekstensi database | PostGIS |
| Ekstensi PHP | `pdo_pgsql`, `pgsql` |
| Browser | Browser modern dengan JavaScript aktif |
| Node.js/npm | Opsional untuk proses build Vite |

Catatan: README lama menyebut PHP 8.2+/PHP 8.4 pada bagian berbeda. Nilai yang menjadi acuan dependency saat ini adalah `php: ^8.3` pada `backend-laravel/composer.json`.

## 2.2 Persyaratan Database

Database harus mendukung tipe geometri PostGIS. Migration `create_haul_routes_table` mengaktifkan ekstensi dengan `CREATE EXTENSION IF NOT EXISTS postgis`.

Akun database perlu memiliki izin yang cukup untuk membuat tabel dan mengaktifkan ekstensi jika belum tersedia.

## 2.3 Konfigurasi Environment

Konfigurasi utama yang diperlukan:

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

Jangan menyimpan password, token, atau secret aktual dalam repository publik. Gunakan `.env.example` untuk template tanpa kredensial.

## 2.4 Kebutuhan Fungsional

| ID | Kebutuhan |
|---|---|
| FR-01 | Sistem menampilkan peta interaktif pada halaman `/map`. |
| FR-02 | Pengguna dapat menggambar jalur dengan memilih minimal dua koordinat. |
| FR-03 | Sistem menyimpan jalur sebagai geometri `LineString`. |
| FR-04 | Sistem menampilkan jalur yang tersimpan dari API. |
| FR-05 | Pengguna dapat menambahkan titik bahaya pada jalur tertentu. |
| FR-06 | Sistem menyimpan titik bahaya sebagai geometri `Point`. |
| FR-07 | Pengguna dapat memperbarui status titik bahaya. |
| FR-08 | Pengguna dapat menghapus jalur dan titik bahaya. |
| FR-09 | Sistem menghitung panjang jalur menggunakan PostGIS. |
| FR-10 | Sistem menampilkan layer elevasi dan visualisasi medan. |

## 2.5 Kebutuhan Nonfungsional

- Validasi input koordinat geografis pada API.
- Penyimpanan koordinat menggunakan SRID 4326.
- Penyajian data spasial dalam format GeoJSON.
- Antarmuka peta dapat digunakan melalui browser modern.
- Ketersediaan sumber tile eksternal dan koneksi internet diperlukan untuk basemap/DEM.
- Deployment publik memerlukan pengamanan API tambahan karena route API saat ini tidak menggunakan middleware autentikasi khusus.
