# CodeIgniter 4 REST API - Backend E-commerce

Proyek ini adalah REST API yang dibangun menggunakan CodeIgniter 4 yang dirancang untuk menangani alur dasar E-commerce. Ini mencakup endpoint untuk manajemen Pengguna (Users), Produk (Products), dan Pesanan (Orders). Proyek ini mendemonstrasikan basis data relasional, validasi otomatis, transaksi basis data, dan standar respons API.

## Persyaratan
- PHP 8.1+
- MySQL / MariaDB
- Composer

## Petunjuk Instalasi

### 1. Clone Repositori
```bash
git clone <url-repositori-anda>
cd ci4-api
```

### 2. Instal Dependensi
Pastikan Anda telah menginstal Composer, lalu jalankan:
```bash
composer install
```

### 3. Konfigurasi Environment
Salin contoh file environment dan konfigurasikan untuk pengaturan lokal Anda:
```bash
cp env .env
```
Buka `.env` dan perbarui kredensial basis data Anda:
```env
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = ci4_api
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Setup Basis Data
Buat basis data MySQL baru bernama `ci4_api` (atau sesuaikan dengan nama yang Anda konfigurasikan di atas). Kemudian jalankan migrasi untuk membuat semua tabel yang diperlukan:
```bash
php spark migrate
```

### 5. Mengisi Data Dummy (Seeder)
(Opsional) Jika Anda ingin mengisi database dengan data contoh untuk Pengguna, Produk, dan Pesanan awal, jalankan seeder berikut:
```bash
php spark db:seed DatabaseSeeder
```

### 6. Menjalankan Aplikasi
Mulai server pengembangan lokal:
```bash
php spark serve
```
Secara default, API akan tersedia di: `http://localhost:8080/api/v1`

## Dokumentasi API
Silakan merujuk ke file `API_DOCUMENTATION.md` di direktori root untuk detail lengkap mengenai endpoint, payload permintaan, dan struktur respons.

## Fitur Utama yang Diimplementasikan
- Operasi CRUD lengkap untuk Pengguna, Produk, dan Pesanan.
- Hashing password pengguna yang aman selama penambahan/pembaruan ke basis data menggunakan Model Callbacks CodeIgniter.
- Transaksi basis data untuk mencegah *insert* parsial saat membuat Pesanan dan saat mengurangi Stok Produk.
- `BaseApiController` terpusat yang menetapkan format respons JSON yang ketat (`success`, `message`, `data`).
