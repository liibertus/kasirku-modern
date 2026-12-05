# POS Titik Temu Kopi

Aplikasi kasir (Point of Sales) berbasis web untuk Kafe Titik Temu Kopi menggunakan Laravel 12 dan MySQL.

## Preview Aplikasi

<table>
  <tr>
    <td align="center"><strong>Dashboard</strong><br /><img src="docs/dashboard.png" alt="Dashboard POS Titik Temu Kopi" width="420" /></td>
    <td align="center"><strong>Kasir POS</strong><br /><img src="docs/pos.png" alt="Halaman Kasir POS" width="420" /></td>
  </tr>
  <tr>
    <td align="center"><strong>Riwayat &amp; Arsip Pesanan</strong><br /><img src="docs/pesanan.png" alt="Riwayat Pesanan" width="420" /></td>
    <td align="center"><strong>Laporan Penjualan</strong><br /><img src="docs/laporan.png" alt="Laporan Penjualan" width="420" /></td>
  </tr>
</table>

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