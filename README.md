# EV-CHARGE DIY — WebGIS Persebaran SPKLU di Daerah Istimewa Yogyakarta

## Deskripsi Produk
**EV-CHARGE DIY** adalah aplikasi **WebGIS Tematik** bidang Energi yang menyajikan informasi dan persebaran **35 titik Stasiun Pengisian Kendaraan Listrik Umum (SPKLU)** di Daerah Istimewa Yogyakarta. Aplikasi ini dibangun sebagai proyek akhir Responsi Praktikum Pemrograman Geospasial: Web (PGWEB) Tahun Akademik 2026/2027, Sarjana Terapan Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada.

Fitur utama yang tersedia:
- **Landing Page (`index.php`)**: Ringkasan statistik SPKLU, grafik persebaran per kabupaten/kota, serta informasi umum aplikasi.
- **Peta Interaktif (`map.php`)**:
  - Visualisasi 35 titik SPKLU dari database MySQL menggunakan ikon pin petir yang dibedakan berdasarkan **4 kelas daya maksimum** (`≤ 22 kW` Biru, `> 22–60 kW` Hijau, `> 60–120 kW` Kuning, `> 120 kW` Merah).
  - **Marker Clustering** (`Leaflet.markercluster`) agar titik yang berdekatan di area Kota Yogyakarta dan Sleman tetap rapi saat *zoom out* dan otomatis menyebar saat di-*zoom in* atau diklik.
  - **Filter per kelas daya** pada panel kontrol untuk menampilkan atau menyembunyikan kategori daya tertentu.
  - **3 pilihan basemap**: OpenStreetMap, Google Streets, dan Esri Satelit.
  - **Popup interaktif** berisi informasi nama SPKLU, alamat, kabupaten/kota, operator, daya maksimum (kW), jenis arus, konektor, dan akses.
  - Integrasi layer **WMS GeoServer** (`evcharge_diy:vw_spklu_diy`) yang dapat diaktifkan secara opsional melalui kontrol layer.
- **Tabel Data (`data.php`)**: Daftar seluruh data SPKLU yang ditarik langsung dari MySQL, dilengkapi fitur **pencarian** (berdasarkan nama, alamat, kabupaten/kota, atau operator) dan tombol **Reset**.

## Teknologi Pembangun
- **Frontend**: HTML5, CSS3, Bootstrap 5.3.3, Bootstrap Icons 1.11.3
- **Web Mapping**: Leaflet JS 1.9.4
- **Plugin Leaflet**: Leaflet.markercluster 1.5.3
- **Backend**: PHP (PDO)
- **Database**: MySQL (tabel `spklu`)
- **Map Server**: GeoServer (WMS `evcharge_diy:vw_spklu_diy`)
- **Local Server**: XAMPP (Apache & MySQL)

## Sumber Data
- Inventarisasi titik lokasi dan atribut **35 SPKLU** di Daerah Istimewa Yogyakarta yang telah dihimpun dan diverifikasi ke dalam database MySQL.
- Basemap: OpenStreetMap, Google Streets, dan Esri World Imagery.

## Struktur Folder
```text
EV_CHARGE_DIY/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── map.js
├── config/
│   └── database.php
├── screenshot/
│   ├── geoserver_wms.png
│   ├── landing_page_1.png
│   ├── landing_page_2.png
│   ├── landing_page_3.png
│   ├── peta_interaktif.png
│   ├── tabel_data.png
│   └── tabel_data2.png
├── data.php
├── index.php
├── map.php
├── README.md
└── test_database.php

```

## Tangkapan Layar Komponen Penting

### 1. Landing Page (`index.php`)
![Landing Page Bagian 1](screenshot/landing_page_1.png)
![Landing Page Bagian 2](screenshot/landing_page_2.png)
![Landing Page Bagian 3](screenshot/landing_page_3.png)

### 2. Peta Interaktif WebGIS (`map.php`)
![Peta Interaktif](screenshot/peta_interaktif.png)

### 3. Integrasi Layer WMS GeoServer
![GeoServer WMS](screenshot/geoserver_wms.png)

### 4. Tabel Data dari Database (`data.php`)
![Tabel Data SPKLU 1](screenshot/tabel_data.png)
![Tabel Data SPKLU 2](screenshot/tabel_data2.png)

## Cara Menjalankan di Lokal
1. Salin folder `EV_CHARGE_DIY` ke dalam `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** di XAMPP, serta pastikan **GeoServer** aktif di `http://localhost:8080/geoserver`.
3. Import database MySQL sesuai konfigurasi pada `config/database.php`.
4. Buka browser dan akses `http://localhost/EV_CHARGE_DIY/`.

## Pengembang
- **Nama**: Mamluatur Rizqi Abdillah Putri
- **NIM** : 25/561177/SV/26527
- **Program Studi**: Sarjana Terapan Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada