# 06. GIS Implementation

## 6.1 Pustaka dan Format

- **MapLibre GL JS 5.24.1:** rendering peta berbasis WebGL pada browser.
- **PostgreSQL + PostGIS:** penyimpanan dan operasi geometri.
- **Laravel Eloquent Spatial:** casting dan manipulasi objek geometri pada model.
- **GeoJSON:** format data spasial yang dipertukarkan melalui API.
- **Terrarium DEM:** sumber raster elevasi untuk visualisasi dan analisis medan.

## 6.2 Tipe Geometri

| Objek | Tipe | SRID |
|---|---|---|
| Jalur angkut | `LineString` | 4326 |
| Titik bahaya | `Point` | 4326 |

SRID 4326 menggunakan koordinat geografis WGS 84. API menerima koordinat dalam urutan `[longitude, latitude]`.

## 6.3 Digitasi Jalur

Digitasi dilakukan secara manual. Pengguna mengklik titik-titik berurutan mengikuti badan jalan yang terlihat pada citra. Aplikasi menghubungkan titik tersebut menjadi `LineString`.

Saat mode digitasi aktif, antarmuka mengalihkan peta ke citra satelit murni, menyembunyikan beberapa overlay, dan mengunci pemilihan basemap sementara. Geometri yang dihasilkan berasal dari koordinat yang dipilih pengguna, bukan hasil ekstraksi otomatis jalan dari piksel citra.

## 6.4 Panjang Jalur

Panjang jalur dihitung pada backend melalui PostGIS menggunakan:

```sql
ST_Length(path::geography)
```

Hasil disajikan sebagai `length_meters` pada properti GeoJSON.

## 6.5 Sumber Elevasi dan Visualisasi

Kode halaman peta menggunakan Terrarium DEM tiles dengan alamat tile:

```text
https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png
```

Konfigurasi DEM pada implementasi:
- Zoom DEM: 15.
- Encoding: `terrarium`.
- Visualisasi terrain 3D menggunakan exaggeration 1.8.
- Heatmap elevasi dibuat melalui custom MapLibre protocol `elev-heatmap`.

Peta juga menyediakan beberapa pilihan basemap, termasuk Google Satellite, Google Hybrid, Esri World Imagery, topografi, dan OSM.

## 6.6 Aturan Analisis Medan yang Diimplementasikan

Nilai berikut berasal dari objek `TERRAIN_RULES` pada `map.blade.php`:

| Parameter | Nilai | Makna implementasi |
|---|---:|---|
| `gradeWarningPct` | 8% | Ambang awal peringatan kelandaian |
| `cliffDropMeters` | 6 m | Ambang drop elevasi kandidat tepi jurang |
| `cliffSearchStartMeters` | 5 m | Awal pemindaian sisi jalur |
| `cliffSearchEndMeters` | 10 m | Batas luar pemindaian sisi jalur |
| `cliffSearchStepMeters` | 5 m | Interval jarak pemindaian sisi |
| `minimumHazardSpacingMeters` | 60 m | Jarak minimum antarkandidat yang disimpan |
| `gradeWindowSamples` | 2 | Parameter jendela sampel kelandaian |
| `routeSampleMeters` | 18 m | Jarak sampel sepanjang jalur |

### Kelandaian

Aplikasi menggunakan perubahan elevasi antar-sampel DEM untuk memperoleh indikator grade. Peringatan dimulai pada 8%. Nilai ini hanya ambang peninjauan dalam kode, bukan batas keselamatan operasional.

### Potensi Tepi Jurang

Aplikasi memindai elevasi pada sisi jalur mulai 5 m hingga 10 m dari centerline. Kandidat ditandai ketika drop elevasi memenuhi ambang 6 m. Posisi marker merupakan estimasi berdasarkan DEM dan bukan hasil survei tepi tebing.

### Kandidat Bahaya Otomatis

Kandidat diurutkan berdasarkan skor risiko dan dipisahkan sekurang-kurangnya 60 m untuk mengurangi marker yang bertumpuk. Kode membatasi penyimpanan hingga lima kandidat pada satu proses analisis. Kategori yang dapat dihasilkan otomatis meliputi `cliff`, `blind_curve`, dan `slope`.

### Genangan

Kategori `flooding` tersedia pada pencatatan manual. Kode tidak menyimpulkan keberadaan air secara otomatis dari DEM atau citra basemap.

## 6.7 Keterbatasan Analisis

- DEM dapat memiliki cakupan dan resolusi terbatas.
- Interpolasi sampel tidak meningkatkan resolusi native DEM.
- Nilai elevasi yang tidak tersedia harus diperlakukan sebagai tidak diketahui, bukan nol.
- Marker otomatis perlu diverifikasi secara langsung di lapangan.
- Indikator medan tidak boleh digunakan sebagai satu-satunya dasar keputusan operasional.
- Ketentuan lisensi dan atribusi basemap/tile harus dipatuhi sesuai penyedia masing-masing.
