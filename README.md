# POS Titik Temu Kopi

Aplikasi kasir (Point of Sales) berbasis web untuk Kafe Titik Temu Kopi menggunakan Laravel 12 dan MySQL.

## Fitur Utama

- Login multi-user (Admin dan Kasir)
- Dashboard ringkasan penjualan harian dan grafik 7 hari terakhir
- Kasir POS untuk pesanan Dine-In dan Takeaway
- Cetak struk pembayaran ukuran thermal 80mm
- Kelola data produk, stok, kategori menu, dan pengguna
- Riwayat pesanan dan fitur arsip pesanan
- Laporan penjualan dengan filter tanggal, kategori, dan metode bayar (ekspor PDF, Excel, dan CSV)

## Kebutuhan Sistem

- PHP >= 8.2
- Composer
- MySQL (XAMPP / Laragon)
- Node.js & NPM

## Cara Instalasi

1. Ekstrak file project ke folder kerja (misalnya di `htdocs` atau folder project lokal), lalu buka terminal di dalam folder tersebut.

2. Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```

3. Buat database baru di phpMyAdmin dengan nama `med_web_01_pos_kafe` (atau sesuaikan nama database di file `.env` pada bagian `DB_DATABASE`).

4. Jalankan perintah instalasi dan setup berikut secara berurutan:
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate:fresh
   php artisan db:seed --class=DatabaseSeeder
   php artisan optimize:clear
   npm run build
   php artisan storage:link
   php artisan serve
   ```

5. Buka browser dan akses `http://127.0.0.1:8000`.

## Akun Login

Berikut akun bawaan dari seeder untuk mencoba aplikasi:

- **Admin**
  - Username: `admin`
  - Password: `password123`

- **Kasir**
  - Username: `kasir1`
  - Password: `password123`
