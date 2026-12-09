# Lab10Web — PHP OOP dan Framework Modular

**Nama:** Margent Ouwen Sitompul  
**NIM:** 312510463  

## Deskripsi Proyek
Aplikasi manajemen data barang berbasis PHP Object-Oriented Programming (OOP) dan arsitektur modular dengan `class/Form.php`, `class/Database.php`, `template/`, `module/barang/`, `config.php`, `index.php`, dan `.htaccess`.

## Kebutuhan Perangkat
- PHP 8.x (`mysqli`, `mbstring`)
- MySQL / MariaDB
- Apache dengan `mod_rewrite` atau PHP Built-in Web Server

## Instalasi & Konfigurasi
1. Impor `database.sql` ke MySQL.
2. Sesuaikan konfigurasi koneksi pada `config.php`.
3. Pastikan `mod_rewrite` aktif dengan `RewriteBase /lab10_php_oop/` pada `.htaccess`.

## Struktur Folder
```text
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── mobil.php
├── mahasiswa.php
├── produk.php
├── form_input.php
├── test_koneksi.php
├── README.md
├── assets/
│   ├── css/style.css
│   └── images/
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   └── barang/
│       ├── hapus.php
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

## Daftar Route
- `barang/index` — Daftar data barang
- `barang/tambah` — Tambah data barang
- `barang/ubah` — Ubah data barang
- `barang/hapus` — Hapus data barang (POST)
