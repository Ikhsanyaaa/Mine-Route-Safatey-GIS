# 01. Project Overview

## 1.1 Identitas Proyek

- **Nama:** MineRoute Safety GIS
- **Jenis:** Aplikasi Web Geographic Information System (Web GIS)
- **Domain:** Visualisasi jalur angkut dan pencatatan indikasi bahaya pada pertambangan terbuka
- **Repository:** https://github.com/Ikhsanyaaa/Mine-Route-Safatey-GIS

## 1.2 Deskripsi

MineRoute Safety GIS merupakan aplikasi berbasis web yang digunakan untuk memvisualisasikan jalur angkut (*haul routes*) dan mengelola titik bahaya (*hazard points*) pada area pertambangan terbuka. Aplikasi menggabungkan peta interaktif, penyimpanan geometri spasial, dan informasi elevasi untuk membantu pengguna meninjau kondisi koridor jalan tambang.

Jalur angkut didigitasi secara manual dengan memilih koordinat pada peta. Titik bahaya dapat dicatat secara manual atau dihasilkan sebagai kandidat dari analisis medan berbasis DEM. Data spasial disimpan di PostgreSQL dengan ekstensi PostGIS.

## 1.3 Tujuan

1. Menyediakan visualisasi spasial jalur angkut tambang.
2. Menyediakan sarana pencatatan lokasi dan kategori bahaya di sekitar jalur.
3. Menyimpan geometri jalur dan titik bahaya dalam basis data spasial.
4. Menampilkan informasi panjang jalur dan profil elevasi.
5. Memberikan indikator awal untuk peninjauan kelandaian dan potensi tepi jurang berdasarkan DEM.

## 1.4 Pengguna Sasaran

Dokumentasi kode tidak menunjukkan sistem akun atau role pengguna yang diterapkan pada fitur GIS. Oleh karena itu, peran berikut merupakan gambaran pengguna operasional yang mungkin memanfaatkan aplikasi, bukan role autentikasi yang sudah tersedia:

- Pengguna yang melakukan digitasi jalur.
- Pengguna yang mencatat dan memperbarui titik bahaya.
- Pengguna yang meninjau peta, elevasi, dan informasi jalur.

## 1.5 Fitur

| Fitur | Ringkasan |
|---|---|
| Peta interaktif | Menampilkan peta dasar dan layer spasial |
| Digitasi jalur | Menggambar `LineString` dengan klik berurutan |
| Titik bahaya | Menambahkan marker dengan kategori dan deskripsi |
| Status bahaya | Memperbarui status tindak lanjut |
| Panjang jalur | Menghitung panjang geometri melalui PostGIS |
| Heatmap elevasi | Memvisualisasikan elevasi dari DEM |
| Heatmap bahaya | Menampilkan layer visual indikasi risiko |
| Medan 3D | Menampilkan relief dengan sumber raster DEM |
| Profil elevasi | Menampilkan profil elevasi jalur terpilih |

## 1.6 Batasan Interpretasi

Analisis elevasi dan kandidat bahaya adalah alat bantu peninjauan. Hasilnya bukan sertifikasi keamanan jalur dan tidak menggantikan inspeksi lapangan, survei geoteknik, pengukuran topografi, atau prosedur keselamatan pertambangan.
