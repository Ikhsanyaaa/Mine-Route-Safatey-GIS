# 05. API Documentation

## 5.1 Informasi Umum

- Base URL lokal: `http://127.0.0.1:8000`
- Prefix API: `/api`
- Format request: JSON
- Format response: JSON / GeoJSON
- Autentikasi: route API pada snapshot kode tidak diberi middleware autentikasi khusus.

Header yang disarankan:

```http
Accept: application/json
Content-Type: application/json
```

## 5.2 Daftar Endpoint

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/haul-routes` | Mengambil seluruh jalur |
| POST | `/api/haul-routes` | Membuat jalur |
| GET | `/api/haul-routes/{id}` | Mengambil satu jalur beserta titik bahaya |
| DELETE | `/api/haul-routes/{id}` | Menghapus jalur dan titik terkait |
| POST | `/api/hazard-points` | Membuat titik bahaya |
| PATCH | `/api/hazard-points/{id}/status` | Mengubah status titik bahaya |
| DELETE | `/api/hazard-points/{id}` | Menghapus titik bahaya |

## 5.3 Haul Routes

### GET `/api/haul-routes`

Mengambil semua jalur, panjang jalur dalam meter, dan titik bahaya yang terkait.

Response berbentuk GeoJSON `FeatureCollection`:

```json
{
  "type": "FeatureCollection",
  "features": [
    {
      "type": "Feature",
      "geometry": {
        "type": "LineString",
        "coordinates": [
          [116.0, -2.0],
          [116.012, -2.005]
        ]
      },
      "properties": {
        "id": 1,
        "feature_type": "haul_route",
        "name": "Haul Road Pit A - ROM",
        "length_meters": 1400.25,
        "hazard_points": []
      }
    }
  ]
}
```

Contoh nilai di atas hanya ilustrasi format, bukan data aktual dari database.

### POST `/api/haul-routes`

Membuat jalur baru.

Request:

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

Validasi:
- `name`: wajib, string, maksimum 255 karakter.
- `path`: wajib berupa array dengan minimal dua koordinat.
- Setiap elemen `path`: array berisi dua angka.
- Longitude: -180 sampai 180.
- Latitude: -90 sampai 90.

Response sukses: HTTP `201`, berupa GeoJSON Feature jalur.

### GET `/api/haul-routes/{id}`

Mengambil satu jalur dan titik bahayanya sebagai GeoJSON `FeatureCollection`. Feature jalur menjadi feature pertama, diikuti feature titik bahaya.

Jika ID tidak ditemukan, Laravel mengembalikan respons not found.

### DELETE `/api/haul-routes/{id}`

Menghapus jalur berdasarkan ID. Karena foreign key titik bahaya menggunakan cascade delete, titik bahaya yang terkait juga dihapus.

Response sukses:

```json
{
  "message": "Jalur angkut berhasil dihapus."
}
```

## 5.4 Hazard Points

### POST `/api/hazard-points`

Membuat titik bahaya pada jalur tertentu.

Request:

```json
{
  "haul_route_id": 1,
  "type": "blind_curve",
  "description": "Tikungan tajam yang perlu diperiksa.",
  "location": [116.012, -2.005],
  "photo_url": null
}
```

Validasi:
- `haul_route_id`: wajib dan harus ada pada tabel `haul_routes`.
- `type`: wajib; salah satu `blind_curve`, `slope`, `flooding`, `cliff`.
- `description`: wajib berupa string.
- `location`: wajib berupa array dua angka.
- Longitude: -180 sampai 180.
- Latitude: -90 sampai 90.
- `status`: opsional; `pending`, `in_progress`, atau `resolved`.
- `photo_url`: nullable string, maksimum 2048 karakter.

Jika status tidak dikirim, controller menggunakan `pending`.

Response sukses: HTTP `201`, berupa GeoJSON Feature bertipe `Point`.

### PATCH `/api/hazard-points/{id}/status`

Memperbarui status titik bahaya.

Request:

```json
{
  "status": "in_progress"
}
```

Status yang valid: `pending`, `in_progress`, `resolved`.

Response sukses: HTTP `200`, berupa GeoJSON Feature titik bahaya yang telah diperbarui.

### DELETE `/api/hazard-points/{id}`

Menghapus titik bahaya berdasarkan ID.

Response sukses:

```json
{
  "message": "Titik bahaya berhasil dihapus."
}
```

## 5.5 Respons Validasi dan Error

Laravel menangani validasi request melalui `$request->validate()`. Untuk request yang mengharapkan JSON, kegagalan validasi umumnya menghasilkan HTTP `422` dengan detail pada properti `errors`. ID yang tidak ditemukan menghasilkan HTTP `404`.

Contoh bentuk respons validasi:

```json
{
  "message": "The name field is required.",
  "errors": {
    "name": [
      "The name field is required."
    ]
  }
}
```

Pesan aktual dapat berbeda mengikuti bahasa dan konfigurasi Laravel.

## 5.6 Contoh Pemanggilan dengan cURL

```bash
curl -X GET http://127.0.0.1:8000/api/haul-routes \
  -H "Accept: application/json"
```

```bash
curl -X POST http://127.0.0.1:8000/api/haul-routes \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"Route A","path":[[116,-2],[116.01,-2.01]]}'
```

## 5.7 Catatan Keamanan

API pada implementasi saat ini tidak menunjukkan middleware autentikasi atau otorisasi pada route GIS. Sebelum aplikasi dipublikasikan, tambahkan autentikasi, kebijakan akses per pengguna, validasi tambahan, rate limiting, dan proteksi terhadap penyalahgunaan endpoint mutasi.
