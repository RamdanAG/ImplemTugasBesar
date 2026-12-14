# Menora — Sistem Pemesanan & Pembayaran Restoran Berbasis QR Meja

**Versi:** `v1.0.0`  
**Framework:** Laravel 13 (PHP 8.3+)

Menora adalah aplikasi web pemesanan makanan dan minuman di restoran berbasis QR Code meja. Pelanggan cukup memindai QR Code di meja untuk melihat menu, memesan ke keranjang, melakukan checkout, dan menyelesaikan simulasi pembayaran tanpa perlu login. Admin dapat mengelola menu, kategori, meja, QR Code, transaksi, serta laporan penjualan.

---

## Fitur Utama

### Pelanggan (Tanpa Login)
- **Scan QR Meja (`/menu/{qrToken}`):** Validasi token meja aktif dan penyimpanan identitas meja di session.
- **Daftar & Detail Menu (`/menu/{qrToken}/item/{id}`):** Pencarian menu, filter kategori, informasi ketersediaan, dan form tambah ke keranjang.
- **Keranjang (`/cart`):** Ubah jumlah (1–99), hapus item, dan validasi ulang harga serta ketersediaan dari database.
- **Checkout (`/checkout`):** Pembuatan pesanan transaksional dengan nomor unik `MNR-YYYYMMDD-XXXXXX`, snapshot item pesanan, dan riwayat status awal (`pending`).
- **Pembayaran Simulasi (`/payment/{orderNumber}`):** Simulasi pembayaran via QRIS atau Transfer Bank (berhasil/gagal) serta endpoint status JSON (`/payment/{orderNumber}/status`).
- **Status & Riwayat Pesanan (`/order/{orderNumber}`, `/orders`):** Pelacakan status pesanan, status pembayaran, dan riwayat perubahan status per session pengunjung.

### Admin (Autentikasi Guard `admin`)
- **Login & Dashboard (`/admin/login`, `/admin`):** Ringkasan total menu, menu tersedia, pesanan hari ini, pesanan per status, dan total penjualan.
- **Manajemen Kategori (`/admin/categories`):** CRUD kategori dengan validasi unik case-insensitive.
- **Manajemen Menu (`/admin/menus`):** CRUD menu, upload gambar (`storage/app/public/menu`), dan toggle ketersediaan.
- **Manajemen Meja & QR Code (`/admin/tables`, `/admin/tables/{table}/qr`):** CRUD meja, toggle aktif/nonaktif, preview & cetak QR Code SVG, unduh SVG (`/qr/download`), dan buat ulang token QR.
- **Transaksi (`/admin/transactions`):** Filter berdasarkan tanggal dan status pembayaran, plus ekspor CSV.
- **Laporan Penjualan (`/admin/reports`):** Laporan harian dan bulanan, 5 menu terlaris, rekap per hari, serta ekspor CSV.

---
## Persyaratan & Instalasi

- PHP `>= 8.3`
- Composer
- Database MySQL / MariaDB / SQLite

```bash

# 1. Install dependensi PHP
composer install

# 2. Salin konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan koneksi database dan APP_URL di .env, lalu migrasi & seed
php artisan migrate --seed

# 4. Buat symlink storage untuk foto menu
php artisan storage:link

# 5. Jalankan server lokal
php artisan serve

```

### Akun Admin Default (Seeder)
- **URL Login:** `/admin/login`
- **Email:** `admin@menora.test`
- **Password:** `password123`

> **Catatan QR Code:** Isi QR Code menggunakan `APP_URL` di `.env`. Jika QR akan dipindai dari HP di jaringan lokal yang sama, ubah `APP_URL` ke IP lokal komputer (misalnya `http://192.168.1.10:8000`).

---

## Pengujian

```bash

php artisan test

```

Status rilis `v1.0.0`: **97 test passed (327 assertions)**.
