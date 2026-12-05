# 03. System Architecture

## 3.1 Gambaran Arsitektur

Aplikasi menggunakan Laravel sebagai backend dan penyaji halaman Blade. MapLibre GL JS berjalan di browser untuk menampilkan peta dan layer GeoJSON. Komunikasi antara antarmuka dan backend dilakukan melalui HTTP API.

```mermaid
flowchart TD
    U[Pengguna melalui Browser] --> V[Laravel Blade: map.blade.php]
    V --> M[MapLibre GL JS]
    M -->|HTTP JSON| R[Laravel API Routes]
    R --> C1[HaulRouteController]
    R --> C2[HazardPointController]
    C1 --> H[HaulRoute Model]
    C2 --> P[HazardPoint Model]
    H --> DB[(PostgreSQL + PostGIS)]
    P --> DB
    M --> T[Basemap dan DEM Tile Services]
```

## 3.2 Lapisan Sistem

### Presentation Layer

- `resources/views/map.blade.php`
- HTML, CSS, dan JavaScript.
- MapLibre GL JS 5.24.1 dimuat melalui CDN.
- Mengelola interaksi peta, kontrol layer, digitasi, form, popup, dan visualisasi.

### Application Layer

- `routes/web.php` menyajikan halaman `/` dan `/map`.
- `routes/api.php` mendefinisikan endpoint jalur angkut dan titik bahaya.
- `HaulRouteController` menangani operasi jalur.
- `HazardPointController` menangani operasi titik bahaya.

### Data Layer

- `HaulRoute` merepresentasikan tabel `haul_routes`.
- `HazardPoint` merepresentasikan tabel `hazard_points`.
- PostgreSQL menyimpan data atribut.
- PostGIS menyimpan dan memproses kolom geometri.

### External Geospatial Services

Tampilan peta menggunakan layanan tile eksternal, antara lain sumber citra Google, Esri, OpenStreetMap/OpenTopoMap, serta Terrarium DEM. Ketersediaan, ketentuan penggunaan, atribusi, dan batas pemakaian mengikuti penyedia masing-masing.

## 3.3 Alur Digitasi Jalur

1. Pengguna mengaktifkan mode digitasi jalan.
2. Antarmuka mengubah basemap ke citra satelit murni dan menyembunyikan overlay tertentu selama digitasi.
3. Pengguna memilih titik koordinat secara berurutan.
4. Sistem menampilkan garis sementara.
5. Pengguna memasukkan nama jalur dan menyimpan.
6. Browser mengirim `POST /api/haul-routes`.
7. Controller memvalidasi nama dan koordinat.
8. Model menyimpan geometri `LineString` pada PostGIS.
9. Backend mengembalikan GeoJSON Feature.
10. Antarmuka memuat ulang data jalur.

## 3.4 Alur Pencatatan Titik Bahaya

1. Pengguna mengaktifkan mode tambah titik bahaya.
2. Pengguna memilih lokasi pada peta.
3. Pengguna memilih jalur, kategori bahaya, dan mengisi deskripsi.
4. Browser mengirim `POST /api/hazard-points`.
5. Controller memvalidasi data dan membuat geometri `Point`.
6. Backend menyimpan data dan mengembalikan GeoJSON Feature.
7. Antarmuka memperbarui layer peta.

## 3.5 Alur Analisis Medan

Ketika analisis jalur dijalankan, JavaScript pada halaman peta mengambil sampel elevasi dari DEM. Nilai sampel digunakan untuk menghitung indikator kelandaian dan memindai perbedaan elevasi pada sisi jalur. Kandidat yang memenuhi aturan implementasi dapat ditawarkan untuk disimpan sebagai titik bahaya.

Analisis ini dilakukan pada sisi frontend dalam kode halaman peta; bukan proses analisis spasial yang dijalankan oleh controller Laravel.
