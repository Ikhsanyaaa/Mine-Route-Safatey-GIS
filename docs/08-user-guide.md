# 08. User Guide

## 8.1 Membuka Peta

1. Jalankan Laravel development server.
2. Buka `http://127.0.0.1:8000/map`.
3. Tunggu hingga peta dan layer selesai dimuat.

## 8.2 Mengatur Tampilan Peta

Toolbar menyediakan pilihan basemap:
- Google Satelit Murni
- Google Satelit + Label
- Esri World Imagery
- Topografi & Kontur
- Peta Jalan (OSM)

Kontrol lain digunakan untuk:
- Menampilkan/menyembunyikan heatmap ketinggian.
- Menampilkan/menyembunyikan heatmap bahaya jalan.
- Mengaktifkan/menonaktifkan mode 3D.
- Membuka/menutup panel data.
- Menampilkan seluruh jalur yang tersedia pada viewport.

## 8.3 Digitasi Jalur Angkut

1. Pilih kontrol **Digitasi Jalan**.
2. Arahkan peta ke jalur yang akan digambar.
3. Klik minimal dua titik secara berurutan mengikuti badan jalan.
4. Gunakan kontrol undo atau clear jika perlu memperbaiki titik sementara.
5. Masukkan nama jalur.
6. Simpan jalur.
7. Sistem mengirim koordinat ke API dan menampilkan jalur yang telah tersimpan.

Selama digitasi, aplikasi beralih ke citra satelit murni dan menyembunyikan overlay tertentu. Jalur merupakan hasil penentuan titik manual; bukan hasil deteksi otomatis dari citra.

## 8.4 Menambahkan Titik Bahaya

1. Pilih mode tambah titik bahaya.
2. Klik lokasi bahaya pada peta.
3. Pilih jalur angkut terkait.
4. Pilih jenis bahaya.
5. Isi deskripsi kondisi.
6. Isi URL foto jika tersedia (opsional).
7. Simpan laporan.

Kategori yang tersedia:
- Tikungan buta/tajam (`blind_curve`)
- Kelandaian/tanjakan (`slope`)
- Genangan (`flooding`)
- Potensi jurang (`cliff`)

## 8.5 Memperbarui Status

Status yang tersedia:
- `pending`: belum ditangani.
- `in_progress`: sedang ditangani.
- `resolved`: telah diselesaikan.

Pilih titik bahaya pada peta atau daftar, lalu gunakan kontrol status yang tersedia pada popup/panel.

## 8.6 Menghapus Data

Penghapusan jalur meminta konfirmasi. Menghapus jalur juga menghapus seluruh titik bahaya yang terhubung karena relasi database menggunakan cascade delete.

Penghapusan titik bahaya hanya menghapus titik yang dipilih.

## 8.7 Meninjau Informasi Medan

Pengguna dapat mengaktifkan heatmap elevasi, heatmap bahaya, atau mode 3D. Memilih jalur dapat menampilkan profil elevasi.

Indikator kelandaian dan potensi tepi jurang bergantung pada data DEM. Gunakan hasil hanya sebagai informasi awal dan lakukan verifikasi lapangan sesuai prosedur keselamatan.
