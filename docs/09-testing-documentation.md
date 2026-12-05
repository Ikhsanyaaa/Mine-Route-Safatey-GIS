# 09. Testing Documentation

## 9.1 Status Pengujian pada Snapshot Repository

Folder `backend-laravel/tests/` pada source ZIP yang diperiksa hanya memuat contoh pengujian bawaan Laravel:

- `tests/Feature/ExampleTest.php`
- `tests/Unit/ExampleTest.php`

Belum ditemukan test khusus untuk controller GIS, validasi koordinat, relasi spasial, perhitungan panjang jalur, maupun interaksi peta. Oleh karena itu, tabel di bawah merupakan **rencana test case yang perlu dijalankan**, bukan klaim bahwa pengujian telah berhasil.

## 9.2 Menjalankan Test Suite

Dari `backend-laravel/`:

```bash
php artisan test
```

## 9.3 Rencana Pengujian Fungsional

| ID | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| TC-01 | Membuka `/map` | Halaman peta ditampilkan | Belum diuji |
| TC-02 | GET daftar jalur | API mengembalikan GeoJSON FeatureCollection | Belum diuji |
| TC-03 | Membuat jalur dengan dua koordinat valid | Jalur tersimpan dan respons 201 | Belum diuji |
| TC-04 | Membuat jalur dengan kurang dari dua koordinat | Validasi menolak request | Belum diuji |
| TC-05 | Mengirim longitude di luar -180..180 | Validasi menolak request | Belum diuji |
| TC-06 | Mengirim latitude di luar -90..90 | Validasi menolak request | Belum diuji |
| TC-07 | Membuat titik bahaya pada route yang valid | Titik tersimpan dan respons 201 | Belum diuji |
| TC-08 | Membuat titik dengan kategori tidak valid | Validasi menolak request | Belum diuji |
| TC-09 | Memperbarui status bahaya | Status berubah sesuai nilai valid | Belum diuji |
| TC-10 | Menghapus titik bahaya | Titik terhapus | Belum diuji |
| TC-11 | Menghapus jalur yang memiliki titik bahaya | Jalur dan titik terkait terhapus | Belum diuji |
| TC-12 | Memeriksa panjang jalur | Properti `length_meters` tersedia dalam meter | Belum diuji |

## 9.4 Rencana Pengujian GIS

| ID | Skenario | Hal yang diverifikasi | Status |
|---|---|---|---|
| GIS-01 | Menampilkan basemap | Tile dapat dimuat dan atribusi terlihat | Belum diuji |
| GIS-02 | Digitasi jalur | Titik terhubung sesuai urutan klik | Belum diuji |
| GIS-03 | Menampilkan GeoJSON jalur | Geometri LineString tampil pada peta | Belum diuji |
| GIS-04 | Menampilkan titik bahaya | Marker berada pada koordinat yang disimpan | Belum diuji |
| GIS-05 | Mengaktifkan heatmap elevasi | Layer elevasi tampil jika DEM tersedia | Belum diuji |
| GIS-06 | Mengaktifkan mode 3D | Terrain dan pitch peta berubah | Belum diuji |
| GIS-07 | Meninjau profil elevasi | Profil terkait jalur terpilih ditampilkan | Belum diuji |
| GIS-08 | Data DEM tidak tersedia | Sampel tidak dianggap sebagai elevasi nol | Belum diuji |

## 9.5 Format Pencatatan Hasil

Untuk setiap pengujian, catat:

- ID test case.
- Tanggal pengujian.
- Versi/commit aplikasi.
- Lingkungan pengujian.
- Data input.
- Hasil yang diharapkan.
- Hasil aktual.
- Status: Passed / Failed / Blocked.
- Bukti screenshot atau log.
- Catatan bug dan tindak lanjut.

## 9.6 Rekomendasi Pengujian Lanjutan

Tambahkan automated feature test untuk endpoint API, termasuk validasi koordinat dan foreign key. Tambahkan pengujian integrasi dengan PostgreSQL + PostGIS, karena SQLite tidak menyediakan perilaku geometri PostGIS yang sama. Uji pula tampilan peta pada beberapa browser dan kondisi ketika sumber tile eksternal tidak tersedia.
