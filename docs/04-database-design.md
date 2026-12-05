# 04. Database Design

## 4.1 Ringkasan

Database utama menggunakan PostgreSQL dengan ekstensi PostGIS. Migration aplikasi membuat dua tabel spasial: `haul_routes` dan `hazard_points`.

Semua geometri menggunakan SRID 4326 (WGS 84).

## 4.2 Entity Relationship Diagram

```mermaid
erDiagram
    HAUL_ROUTES ||--o{ HAZARD_POINTS : memiliki
    HAUL_ROUTES {
        bigint id PK
        varchar name
        geometry_LineString_4326 path
        timestamp created_at
        timestamp updated_at
    }
    HAZARD_POINTS {
        bigint id PK
        bigint haul_route_id FK
        varchar type
        text description
        geometry_Point_4326 location
        enum status
        varchar photo_url
        timestamp created_at
        timestamp updated_at
    }
```

## 4.3 Tabel `haul_routes`

| Kolom | Tipe / definisi | Keterangan |
|---|---|---|
| `id` | Big integer, primary key | Identitas jalur |
| `name` | String | Nama jalur angkut |
| `path` | Geometry `LineString`, SRID 4326 | Geometri garis jalur |
| `created_at` | Timestamp | Waktu dibuat |
| `updated_at` | Timestamp | Waktu diperbarui |

Relasi model: satu `HaulRoute` memiliki banyak `HazardPoint` melalui `hazardPoints()`.

## 4.4 Tabel `hazard_points`

| Kolom | Tipe / definisi | Keterangan |
|---|---|---|
| `id` | Big integer, primary key | Identitas titik bahaya |
| `haul_route_id` | Foreign key | Referensi ke `haul_routes.id` |
| `type` | String | Kategori bahaya |
| `description` | Text | Deskripsi kondisi |
| `location` | Geometry `Point`, SRID 4326 | Koordinat titik |
| `status` | Enum | Status tindak lanjut |
| `photo_url` | Nullable string | URL foto opsional |
| `created_at` | Timestamp | Waktu dibuat |
| `updated_at` | Timestamp | Waktu diperbarui |

Foreign key `haul_route_id` menggunakan `cascadeOnDelete()`. Penghapusan jalur akan menghapus titik bahaya yang terkait.

## 4.5 Nilai Kategori dan Status

Kategori yang divalidasi controller:

- `blind_curve`
- `slope`
- `flooding`
- `cliff`

Status yang diizinkan:

- `pending`
- `in_progress`
- `resolved`

Status default pada migration adalah `pending`.

## 4.6 Koordinat dan GeoJSON

Input koordinat API menggunakan urutan:

```json
[longitude, latitude]
```

GeoJSON juga menggunakan urutan koordinat longitude kemudian latitude. Namun, konstruktor `Point` dari paket `laravel-eloquent-spatial` pada controller menerima argumen latitude terlebih dahulu, lalu longitude. Controller melakukan penyesuaian urutan tersebut sebelum menyimpan geometri.

## 4.7 Perhitungan Panjang Jalur

Model `HaulRoute` memiliki scope `withLength()` yang menambahkan ekspresi:

```sql
COALESCE(ST_Length(path::geography), 0) AS length_meters
```

Casting ke `geography` digunakan agar panjang dihitung dalam satuan meter. Nilai tersebut disertakan dalam properti GeoJSON `length_meters`.
