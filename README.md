<p align="center">
  <img src="public/images/app-icon.jpg" width="140" alt="Satu.rasi Logo">
</p>

<h1 align="center">Satu.rasi POS &amp; Inventory</h1>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=flat&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/TailwindCSS-UI-0220F4?style=flat&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/License-MIT-green?style=flat" alt="MIT License">
</p>

## About Satu.rasi

**Satu.rasi** (Stockify) adalah aplikasi web Point of Sale (POS), manajemen stok bahan baku, dan manajemen resep berbasis Laravel untuk operasional kedai kopi dan restoran. Aplikasi ini menghubungkan setiap transaksi penjualan secara otomatis dengan pemotongan stok bahan baku berdasarkan resep dan tipe pesanan.

- **Kasir POS Cepat**: pencarian menu, filter 10 kategori resmi Satu.rasi (67 menu dengan foto preview unik), pilihan **Dine In / Take Away**, kalkulator tunai dengan tombol cepat & keyboard numerik, konfirmasi pembayaran, serta cetak invoice pop-up.
- **Integrasi Penjualan & Stok Otomatis**: setiap transaksi memotong stok bahan baku (`gram`) sesuai takaran resep. Pesanan **Take Away** memotong `1 pcs` `Cup Hot` / `Cup Iced`, sedangkan **Dine In** tidak memotong cup kemasan.
- **Buka & Tutup Kasir per Shift**: wajib input kas awal saat kasir login, pemisah Shift Pagi (`08.00 - 16.00 WIB`) dan Shift Malam (`16.00 - 23.00 WIB`), verifikasi PIN 6 digit saat tutup kasir dengan auto-logout, serta cetak laporan buka/tutup shift.
- **History Pembayaran & Nota Harian**: tampilan kasir reset otomatis setiap hari, sedangkan **Owner** & **Headbar** dapat menelusuri dan menyortir riwayat harian per tanggal, membatalkan transaksi salah input (stok otomatis kembali), serta mencetak **Nota Harian** gabungan setelah Tutup Kasir Shift Malam.
- **Alur Persetujuan Owner & Headbar**: **Owner** dapat mengelola menu (nama, harga, gambar, resep) dan bahan baku secara langsung, sedangkan setiap penambahan, perubahan, restock, atau penghapusan dari **Headbar** masuk ke halaman **Persetujuan** untuk disetujui atau ditolak oleh **Owner**.

## Hak Akses Akun

Semua akun bawaan menggunakan PIN default `112233` (dapat dipilih melalui dropdown di halaman login):

| Akun | Akses Utama |
| :--- | :--- |
| **Owner** | Dashboard, History Pembayaran & Sortir Tanggal, Cetak Nota Harian, Batal Transaksi, Monitoring Stok, Kelola Menu/Harga/Gambar/Resep langsung, serta Persetujuan pengajuan Headbar (tanpa halaman Kasir). |
| **Headbar** | Dashboard, Kasir POS, History Pembayaran & Sortir Tanggal, Cetak Nota Harian, Batal Transaksi, Monitoring Stok, serta pengajuan perubahan Bahan Baku dan Menu/Resep (menunggu persetujuan Owner). |
| **Shift Pagi (`08.00 - 16.00 WIB`)** | Kasir POS & History Pembayaran hari ini (wajib input Kas Awal, reset otomatis setiap hari, tutup kasir shift sendiri). |
| **Shift Malam (`16.00 - 23.00 WIB`)** | Kasir POS & History Pembayaran hari ini (wajib input Kas Awal, reset otomatis setiap hari, tutup kasir shift sendiri). |

## Instalasi & Menjalankan Lokal

Pastikan **PHP 8.2+**, **Composer**, dan **MySQL** (misalnya melalui Laragon) sudah aktif, lalu jalankan perintah berikut:

```bash
git clone https://github.com/ramandaputra/stockify.git
cd stockify
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL pada file `.env` (`DB_DATABASE=stockify`, `APP_TIMEZONE=Asia/Jakarta`), kemudian jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
php artisan serve
```

## Kategori Menu Satu.rasi

Database sudah mencakup 67 menu resmi Satu.rasi lengkap dengan resep bahan baku (`gram` dan `pcs` cup) pada 10 kategori:

- **Beverages**: `Filter`, `Classic`, `Coffee Milk`, `Non Coffee`, `Choco Variations`, `Matcha Variations`, `Refreshment Drinks`
- **Food**: `Main Course`, `Snacks`, `Desserts`

## License

Aplikasi ini dirilis di bawah lisensi [MIT license](https://opensource.org/licenses/MIT).
