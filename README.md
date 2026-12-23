# Stockify (Satu.rasi) - Point of Sale & Coffee Shop Management System

A web-based Point of Sale (POS) and operational management system built for **Satu.rasi**. Stockify integrates cashier transactions, Dine In / Take Away stock synchronization, raw material inventory monitoring, menu and recipe management, shift-based cash register reconciliation, transaction cancellation, and an Owner approval workflow into a centralized application.

The system provides role-based access for **Owner**, **Headbar**, **Shift Pagi**, and **Shift Malam** to support daily cafe operations and business supervision.

## 1. Problem Solved

Managing a coffee shop involves more than recording sales. Business owners and headbars need to monitor ingredient inventory accurately, control menu and stock changes, track daily revenue across shifts, and handle input errors safely.

Stockify addresses these challenges through:

- **Point of Sale (POS):** Provides a fast cashier interface for **Headbar**, **Shift Pagi**, and **Shift Malam** with 67 Satu.rasi menus across 10 categories, search, quick cash buttons, numeric keypad, payment confirmation popup, and in-page invoice printing.
- **Dine In & Take Away Stock Integration:** Automatically deducts recipe ingredients (`gram`) on every sale. **Take Away** orders also deduct disposable cups (`Cup Hot` / `Cup Iced` in `pcs`), while **Dine In** orders use cafe glassware without deducting cup stock.
- **Shift-Based Cash Register Management:** Enforces mandatory opening cash (`Kas Awal`) before cashier login, separates Morning Shift (`08.00 - 16.00 WIB`) and Evening Shift (`16.00 - 23.00 WIB`), and requires 6-digit PIN verification on cashier closing with automatic logout.
- **Daily Cashier Reset & Historical Date Sorting:** Cashier views automatically reset every day to today's date, while **Owner** and **Headbar** can browse, jump across dates, and sort historical cashier records (`Terbaru` / `Terlama`).
- **Transaction Cancellation:** Allows **Headbar** and **Owner** to cancel mistakenly confirmed transactions on open shifts, automatically restoring deducted raw material stock and excluding voided orders from revenue totals.
- **Daily Receipt (Nota Harian):** Allows **Owner** and **Headbar** to print a combined daily summary receipt (Shift Pagi + Shift Malam) once Evening Shift closing is completed.
- **Inventory & Restock Monitoring:** Tracks raw material stock levels (`gram` and `pcs`), daily usage from POS sales, stock movement logs (`stok_logs`), and critical stock alerts.
- **Menu & Recipe Management:** Connects all 67 menu items with ingredient recipes and preparation steps, allowing **Owner** to edit menu names, prices, images (upload or URL), and recipes directly.
- **Owner Approval Workflow:** Allows **Owner** to apply menu, recipe, and inventory changes directly, while changes submitted by **Headbar** (add, edit, restock, delete) enter the **Persetujuan** queue for **Owner** to approve or reject.
- **Role-Based Access:** Separates permissions cleanly across **Owner** (no cashier terminal, direct management & approvals), **Headbar** (operations, cashier, history, cancellation, change requests), and **Shift Pagi / Shift Malam** (cashier & daily history).

## 2. How to Run

### Prerequisites

- PHP 8.2 or later
- Composer
- Node.js and NPM
- Laravel 12
- MySQL or SQLite
- A compatible web server for production deployment (e.g., Laragon / Nginx / Apache)

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/ramandaputra/stockify.git
cd stockify
```

**2. Install dependencies**

```bash
composer install
npm install
```

**3. Prepare the environment file**

```bash
cp .env.example .env
php artisan key:generate
```

On Windows Command Prompt:

```cmd
copy .env.example .env
```

**4. Configure the application environment**

Configure the application environment locally, including database connectivity (`DB_DATABASE=stockify`), timezone (`APP_TIMEZONE=Asia/Jakarta`), application name (`APP_NAME="Satu.rasi"`), and application URL.

> Database credentials and environment-specific configuration are intentionally excluded from this documentation.

**5. Prepare the database**

Ensure the application database is available and configured.

Run the migrations:

```bash
php artisan migrate
```

If the project requires initial application data (accounts, 67 Satu.rasi menus, raw materials, and recipes), review the database seeders before executing:

```bash
php artisan db:seed
```

Only run seeders after reviewing their contents and confirming that they are appropriate for the selected environment.

**6. Build frontend assets**

```bash
npm run build
```

For frontend development:

```bash
npm run dev
```

**7. Start the application**

```bash
php artisan serve
```

Open the application at:

```text
http://localhost:8000
```

### Development Mode

The project also provides a Composer development script:

```bash
composer run dev
```

This script starts the Laravel development server, queue listener, application logs, and Vite development server concurrently.

### Main Application Routes

| Route | Description |
|---|---|
| `/` | Login page (Account dropdown + 6-digit PIN keypad) |
| `/login-pin` | PIN-based authentication & mandatory opening cash |
| `/logout` | User logout |
| `/kasir` | Cashier POS interface (Headbar, Shift Pagi, Shift Malam) |
| `/kasir/buka` | Record opening cash for shift |
| `/kasir/checkout` | Process Dine In / Take Away checkout & stock deduction |
| `/kasir/tutup` | Close cashier shift with PIN verification & auto-logout |
| `/history-pembayaran` | Payment history, shift divider & date sorting |
| `/history-pembayaran/nota-harian/{tanggal}/json` | Combined daily summary receipt after Evening Shift closing |
| `/transaksi/{transaksi}/batal` | Cancel transaction & restore stock (Owner & Headbar) |
| `/invoice/{transaksi}/json` | Transaction invoice popup data |
| `/owner/dashboard` | Owner and Headbar operational dashboard |
| `/stok` | Inventory monitoring, stock movement logs & restock |
| `/owner/resep` | Menu, price, image & recipe management |
| `/persetujuan` | Approval queue for Headbar change requests |
| `/persetujuan/{pengajuan}/setujui` | Approve & apply Headbar request (Owner only) |
| `/persetujuan/{pengajuan}/tolak` | Reject Headbar request (Owner only) |

*Some routes require authentication and specific user roles.*

## 3. Example Output

### Point of Sale (POS)

The cashier interface allows staff to select menu items, choose **Dine In** or **Take Away**, pick a payment method, and process customer payments.

Example transaction:

```text
SATU.RASI POS

Order Details:
- White (Iced)       x2
- Chicken Katsu      x1
- French Fries       x1

Order Type     : Take Away
Payment Method : Tunai
Total Items    : 4
Total Payment  : Rp107.000
Transaction    : Completed (Ingredients in gram & 2 pcs Cup Iced deducted)
```

The actual transaction total depends on the configured menu prices and quantities.

### Cashier Shift Management

The application supports separate Morning and Evening cashier shifts.

Example opening:

```text
CASHIER OPENING

Shift       : Shift Pagi
Date        : 23 December 2026
Opening Cash: Rp200.000
Status      : Open
```

Example closing:

```text
CASHIER CLOSING

Shift             : Shift Pagi
Total Transactions: 25
Opening Cash      : Rp200.000
Cash Sales        : Rp850.000
Non-Cash Sales    : Rp450.000
Total Sales       : Rp1.300.000
Physical Cash     : Rp1.050.000
Status            : Closed
```

The figures above are illustrative, not actual transaction records.

### Inventory Management

The inventory module monitors available raw materials (standardized in `gram`, with takeaway cups in `pcs`) and logs every sale deduction, cancellation restore, and restock.

Example:

```text
INVENTORY MONITORING

Ingredient       Current Stock   Status
Espresso         4.200 gram      Available
Fresh Milk       380 gram        Low Stock
Cup Iced         25 pcs          Critical
```

Stock levels and warning thresholds depend on the configured inventory rules.

### Recipe Management

Menu recipes connect all 67 Satu.rasi products with the raw materials required for preparation.

Example:

```text
MENU RECIPE

Menu Name : White (Iced)
Price     : Rp26.000

Ingredients:
- Espresso   : 30 gram
- Fresh Milk : 150 gram
- Cup Iced   : 1 pcs (deducted on Take Away)

Recipe Status : Configured
```

### Owner Approval Workflow

Changes submitted by Headbar are queued for Owner review before taking effect.

Example:

```text
APPROVAL QUEUE

Module     : Bahan Baku
Action     : Restock
Summary    : Restock Fresh Milk (+5000 gram)
Submitted  : Headbar Satu.rasi
Status     : Menunggu Persetujuan Owner
```

### Sales History and Daily Receipt

The system provides transaction history, date sorting for Owner & Headbar, and a combined daily summary receipt after Evening Shift closing.

Example:

```text
NOTA HARIAN SATU.RASI

Date             : 23 December 2026
Shift Pagi       : Rp1.300.000
Shift Malam      : Rp1.750.000
Daily Revenue    : Rp3.050.000

Payment Methods:
- Tunai
- Debit
- Transfer
- Gofood
- Grab
- Shopee Food
```

The summary is an illustrative representation of the reporting information.

## 4. Technical Decisions

### Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL / SQLite | Relational database |
| Eloquent ORM | Database interaction |
| Blade | Server-side page rendering |
| Tailwind CSS | UI styling (`#0220F4` Satu.rasi palette) |
| Bootstrap Icons | Interface iconography |
| JavaScript | Client-side POS & modal interactions |
| Carbon | Date and WIB (`Asia/Jakarta`) timezone handling |
| PHPUnit | Automated application testing |

### Architecture and Implementation

**1. Laravel Application Architecture**

Stockify uses Laravel 12 following the MVC architecture:

- Models manage database records, soft deletes (`Menu`), active transaction scopes (`Transaksi::aktif()`), stock logs (`StokLog`), and approval records (`PengajuanPerubahan`).
- Views provide responsive server-rendered Blade interfaces with unified in-page print modals.
- Controllers handle authentication, POS checkout, shift closing, transaction cancellation, inventory, recipes, and Owner approvals.

**2. PIN-Based Authentication & Mandatory Opening Cash**

The application uses an account selector dropdown and 6-digit PIN keypad. Cashier accounts (`Shift Pagi` / `Shift Malam`) cannot complete login until opening cash (`Kas Awal`) for their active shift is recorded.

**3. Role-Based Access Control**

The application separates four user roles:

- **Owner:** Direct management of menus (name, price, image, recipe), inventory, historical reports, daily receipts, transaction cancellation, and approving/rejecting Headbar requests. Does not use the cashier POS page.
- **Headbar:** Access to dashboard, cashier POS, historical reports with date sorting, daily receipts, transaction cancellation, and submitting inventory or menu/recipe changes for Owner approval.
- **Shift Pagi / Shift Malam:** Access to cashier POS and today's payment history (resets daily) with shift-specific cashier closing.

**4. POS Transaction Processing & Stock Integration**

The cashier module records customer purchases, order type (`Dine In` / `Take Away`), payment methods, and totals. Checkout atomically deducts recipe ingredients in `gram` and deducts `pcs` cups only for `Take Away` orders, recording every movement in `stok_logs`.

**5. Transaction Cancellation**

Headbar and Owner can cancel transactions on open shifts. Cancelled orders are marked `dibatalkan` (preserving audit history), excluded from revenue and shift closing totals, and automatically restore deducted raw material stock.

**6. Shift-Based Cash Management & Daily Receipts**

Cashier operations are split into Morning (`08.00 - 16.00 WIB`) and Evening (`16.00 - 23.00 WIB`) shifts. Once Evening Shift is closed, Owner and Headbar can print a combined daily receipt (`Nota Harian`).

**7. Owner Approval Workflow**

All inventory and menu/recipe mutations performed by Headbar are stored in `pengajuan_perubahans` as JSON payloads and applied transactionally only after Owner clicks **Setujui**.

## 5. Limitations

- The application requires a properly configured database and initial user accounts.
- PIN-based authentication requires appropriate PIN protection, rate limiting, and secure account management in production.
- Inventory accuracy depends on accurate recipe definitions, restock approvals, and transaction recording.
- Cash reconciliation depends on correct opening cash and physical closing cash input.
- External payment methods such as Gofood, Grab, and Shopee Food are recorded as payment categories and do not directly integrate with their external APIs.
- Production deployment requires secure environment configuration, database backups, monitoring, and access control reviews.

## 6. Three Next Development Issues

- [ ] **Enhanced Inventory Analytics:** Add periodic stock opname comparison, supplier cost tracking (HPP calculation per menu), and automated restock reminders.
- [ ] **Sales Analytics & Export:** Add Excel/PDF report exports, multi-day sales trend charts, top-performing menu analytics, and profit margin reporting.
- [ ] **Security & Operational Hardening:** Strengthen PIN login rate limiting, add custom PIN management per account, and expand audit logging for all administrative actions.

---

# Stockify (Satu.rasi) - Sistem Point of Sale & Manajemen Coffee Shop

Aplikasi web Point of Sale (POS) dan manajemen operasional yang dirancang untuk **Satu.rasi**. Stockify mengintegrasikan transaksi kasir, sinkronisasi stok Dine In / Take Away, monitoring bahan baku, manajemen menu dan resep, buka/tutup kasir per shift, pembatalan transaksi, serta alur persetujuan Owner dalam satu sistem terpusat.

Sistem ini menyediakan pembagian hak akses untuk **Owner**, **Headbar**, **Shift Pagi**, dan **Shift Malam** untuk mendukung operasional harian dan pengawasan bisnis kedai.

## 1. Masalah yang Diselesaikan

Mengelola kedai kopi tidak hanya sebatas mencatat penjualan. Pemilik bisnis dan headbar perlu memantau ketersediaan bahan baku secara akurat, mengontrol perubahan menu dan stok, melacak pendapatan harian per shift, serta mengantisipasi kesalahan input kasir.

Stockify menjawab kebutuhan tersebut melalui:

- **Point of Sale (POS):** Menyediakan antarmuka kasir cepat untuk **Headbar**, **Shift Pagi**, dan **Shift Malam** dengan 67 menu resmi Satu.rasi dalam 10 kategori, pencarian menu, tombol nominal tunai cepat & keyboard numerik, pop-up konfirmasi pembayaran, serta cetak invoice langsung tanpa halaman baru.
- **Integrasi Stok Dine In & Take Away:** Memotong bahan baku (`gram`) secara otomatis pada setiap penjualan. Pesanan **Take Away** juga memotong cup kemasan (`Cup Hot` / `Cup Iced` satuan `pcs`), sedangkan pesanan **Dine In** memakai gelas kedai sehingga tidak memotong stok cup.
- **Manajemen Kasir per Shift:** Mewajibkan input kas awal (`Kas Awal`) saat kasir masuk, memisahkan Shift Pagi (`08.00 - 16.00 WIB`) dan Shift Malam (`16.00 - 23.00 WIB`), serta mewajibkan verifikasi PIN 6 digit saat tutup kasir dengan logout otomatis.
- **Reset Harian Kasir & Sortir Tanggal Riwayat:** Tampilan kasir otomatis reset setiap pergantian hari ke tanggal hari ini, sementara **Owner** dan **Headbar** dapat menelusuri, berpindah hari, dan menyortir riwayat kasir per tanggal (`Terbaru` / `Terlama`).
- **Pembatalan Transaksi:** Memungkinkan **Headbar** dan **Owner** membatalkan transaksi salah input pada shift yang belum ditutup; stok bahan baku otomatis dikembalikan dan nominalnya tidak dihitung dalam omzet.
- **Cetak Nota Harian:** Memungkinkan **Owner** dan **Headbar** mencetak rekap **Nota Harian** gabungan (Shift Pagi + Shift Malam) setelah Tutup Kasir Shift Malam selesai.
- **Monitoring Bahan Baku & Restock:** Memantau sisa stok (`gram` dan `pcs`), pemakaian harian dari POS, riwayat mutasi stok (`stok_logs`), dan peringatan stok kritis.
- **Manajemen Menu & Resep:** Menghubungkan 67 menu dengan takaran bahan baku dan cara pembuatan, serta memungkinkan **Owner** mengubah nama menu, harga, gambar (upload file atau URL), dan resep secara langsung.
- **Alur Persetujuan Owner:** **Owner** dapat mengelola menu, resep, dan bahan baku secara langsung, sedangkan setiap pengajuan tambah, ubah, restock, atau hapus dari **Headbar** masuk ke halaman **Persetujuan** untuk disetujui atau ditolak oleh **Owner**.
- **Hak Akses Berbasis Role:** Memisahkan akses secara jelas antara **Owner** (tanpa halaman kasir, pengelolaan langsung & persetujuan), **Headbar** (operasional, kasir, riwayat, batal transaksi, pengajuan perubahan), dan **Shift Pagi / Shift Malam** (kasir & riwayat hari ini).

## 2. Cara Menjalankan

### Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan NPM
- Laravel 12
- MySQL atau SQLite
- Web server yang kompatibel untuk deployment produksi (misalnya Laragon / Nginx / Apache)

### Instalasi

**1. Clone repository**

```bash
git clone https://github.com/ramandaputra/stockify.git
cd stockify
```

**2. Instal dependensi**

```bash
composer install
npm install
```

**3. Siapkan file environment**

```bash
cp .env.example .env
php artisan key:generate
```

Pada Windows Command Prompt:

```cmd
copy .env.example .env
```

**4. Konfigurasi environment aplikasi**

Atur konfigurasi environment lokal termasuk koneksi database (`DB_DATABASE=stockify`), zona waktu (`APP_TIMEZONE=Asia/Jakarta`), nama aplikasi (`APP_NAME="Satu.rasi"`), dan URL aplikasi.

> Kredensial database dan konfigurasi sensitif sengaja tidak dicantumkan dalam dokumentasi ini.

**5. Siapkan database**

Pastikan layanan database MySQL sudah aktif dan terkonfigurasi.

Jalankan migrasi:

```bash
php artisan migrate
```

Jika membutuhkan data awal (akun default, 67 menu Satu.rasi, bahan baku, dan resep), periksa seeder terlebih dahulu sebelum menjalankan:

```bash
php artisan db:seed
```

Jalankan seeder hanya setelah memastikan isinya sesuai dengan lingkungan yang digunakan.

**6. Build asset frontend**

```bash
npm run build
```

Untuk pengembangan frontend:

```bash
npm run dev
```

**7. Jalankan aplikasi**

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://localhost:8000
```

### Mode Pengembangan

Proyek ini juga menyediakan script Composer untuk pengembangan:

```bash
composer run dev
```

Script tersebut menjalankan server Laravel, queue listener, log aplikasi, dan Vite dev server secara bersamaan.

### Rute Utama Aplikasi

| Rute | Deskripsi |
|---|---|
| `/` | Halaman login (Pilih akun dropdown + keyboard PIN 6 digit) |
| `/login-pin` | Autentikasi PIN & input kas awal wajib |
| `/logout` | Keluar dari akun |
| `/kasir` | Antarmuka Kasir POS (Headbar, Shift Pagi, Shift Malam) |
| `/kasir/buka` | Pencatatan kas awal buka shift |
| `/kasir/checkout` | Proses transaksi Dine In / Take Away & pemotongan stok |
| `/kasir/tutup` | Tutup kasir dengan verifikasi PIN & logout otomatis |
| `/history-pembayaran` | Riwayat pembayaran, batas shift & sortir tanggal |
| `/history-pembayaran/nota-harian/{tanggal}/json` | Data cetak Nota Harian gabungan setelah tutup shift malam |
| `/transaksi/{transaksi}/batal` | Pembatalan transaksi & pengembalian stok (Owner & Headbar) |
| `/invoice/{transaksi}/json` | Data pop-up cetak invoice transaksi |
| `/owner/dashboard` | Dashboard operasional Owner dan Headbar |
| `/stok` | Monitoring bahan baku, mutasi stok & restock |
| `/owner/resep` | Manajemen menu, harga, gambar & resep |
| `/persetujuan` | Daftar pengajuan perubahan Headbar |
| `/persetujuan/{pengajuan}/setujui` | Menyetujui & menerapkan pengajuan Headbar (Khusus Owner) |
| `/persetujuan/{pengajuan}/tolak` | Menolak pengajuan Headbar (Khusus Owner) |

*Sebagian rute memerlukan autentikasi dan hak akses role tertentu.*

## 3. Contoh Output

### Point of Sale (POS)

Antarmuka kasir memudahkan staf memilih menu, menentukan **Dine In** atau **Take Away**, memilih metode pembayaran, dan menyelesaikan transaksi.

Contoh transaksi:

```text
SATU.RASI POS

Rincian Pesanan:
- White (Iced)       x2
- Chicken Katsu      x1
- French Fries       x1

Tipe Pesanan     : Take Away
Metode Bayar     : Tunai
Total Item       : 4
Total Pembayaran : Rp107.000
Transaksi        : Selesai (Bahan baku gram & 2 pcs Cup Iced otomatis terpotong)
```

Total transaksi aktual mengikuti harga menu dan jumlah pesanan yang dipilih.

### Manajemen Kasir Shift

Aplikasi memisahkan operasional kasir Shift Pagi dan Shift Malam.

Contoh buka kasir:

```text
BUKA KASIR

Shift     : Shift Pagi
Tanggal   : 23 Desember 2026
Kas Awal  : Rp200.000
Status    : Aktif
```

Contoh tutup kasir:

```text
TUTUP KASIR

Shift            : Shift Pagi
Jumlah Transaksi : 25
Kas Awal         : Rp200.000
Penjualan Tunai  : Rp850.000
Non-Tunai        : Rp450.000
Total Omzet      : Rp1.300.000
Uang Fisik       : Rp1.050.000
Status           : Ditutup
```

Angka di atas merupakan ilustrasi tampilan laporan.

### Monitoring Bahan Baku

Modul inventaris memantau sisa bahan baku (disetarakan dalam `gram`, serta cup kemasan dalam `pcs`) dan mencatat setiap pemakaian penjualan, pengembalian batal transaksi, maupun restock.

Contoh:

```text
MONITORING BAHAN BAKU

Bahan Baku       Sisa Stok       Status
Espresso         4.200 gram      Aman
Fresh Milk       380 gram        Tipis
Cup Iced         25 pcs          Kritis
```

Batas peringatan stok mengikuti aturan status kritis dan tipis pada aplikasi.

### Manajemen Resep Menu

Modul resep menghubungkan seluruh 67 menu Satu.rasi dengan takaran bahan baku yang digunakan.

Contoh:

```text
RESEP MENU

Nama Menu : White (Iced)
Harga     : Rp26.000

Komposisi:
- Espresso   : 30 gram
- Fresh Milk : 150 gram
- Cup Iced   : 1 pcs (terpotong saat Take Away)

Status Resep : Terkonfigurasi
```

### Alur Persetujuan Owner

Perubahan yang diajukan Headbar masuk ke daftar tunggu persetujuan sebelum diterapkan.

Contoh:

```text
PERSETUJUAN PERUBAHAN

Bagian    : Bahan Baku
Aksi      : Restock
Ringkasan : Restock Fresh Milk (+5000 gram)
Pengaju   : Headbar Satu.rasi
Status    : Menunggu Persetujuan Owner
```

### Riwayat Penjualan dan Nota Harian

Sistem menyediakan riwayat transaksi, sortir tanggal untuk Owner & Headbar, serta cetak Nota Harian gabungan setelah tutup shift malam.

Contoh:

```text
NOTA HARIAN SATU.RASI

Tanggal          : 23 Desember 2026
Shift Pagi       : Rp1.300.000
Shift Malam      : Rp1.750.000
Total Pendapatan : Rp3.050.000

Metode Pembayaran:
- Tunai
- Debit
- Transfer
- Gofood
- Grab
- Shopee Food
```

Ringkasan tersebut merupakan ilustrasi informasi laporan.

## 4. Keputusan Teknis

### Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.2+ | Bahasa pemrograman backend |
| Laravel 12 | Framework aplikasi web |
| MySQL / SQLite | Database relasional |
| Eloquent ORM | Interaksi database |
| Blade | Rendering halaman server-side |
| Tailwind CSS | Styling antarmuka (tema `#0220F4` Satu.rasi) |
| Bootstrap Icons | Ikon antarmuka |
| JavaScript | Interaksi kasir & pop-up sisi klien |
| Carbon | Pengelolaan tanggal dan waktu WIB (`Asia/Jakarta`) |
| PHPUnit | Pengujian aplikasi otomatis |

### Arsitektur dan Implementasi

**1. Arsitektur Aplikasi Laravel**

Stockify menggunakan Laravel 12 dengan arsitektur MVC:

- Model mengelola data database, soft delete menu (`Menu`), scope transaksi aktif (`Transaksi::aktif()`), log stok (`StokLog`), dan pengajuan perubahan (`PengajuanPerubahan`).
- View menyediakan antarmuka Blade responsif dengan modal cetak struk/invoice terpadu.
- Controller menangani autentikasi, transaksi kasir, buka/tutup shift, pembatalan transaksi, inventaris, resep, dan persetujuan Owner.

**2. Autentikasi Berbasis PIN & Kas Awal Wajib**

Login menggunakan pilihan akun dropdown dan keyboard PIN 6 digit. Akun kasir (`Shift Pagi` / `Shift Malam`) wajib mengisi jumlah kas awal sebelum dapat masuk ke halaman kasir.

**3. Role-Based Access Control**

Aplikasi memisahkan empat role pengguna:

- **Owner:** Pengelolaan langsung menu (nama, harga, gambar, resep), bahan baku, riwayat & sortir tanggal, Nota Harian, pembatalan transaksi, serta menyetujui/menolak pengajuan Headbar. Tidak memiliki halaman Kasir POS.
- **Headbar:** Akses dashboard, Kasir POS, riwayat & sortir tanggal, Nota Harian, pembatalan transaksi, serta pengajuan perubahan bahan baku dan menu/resep (menunggu persetujuan Owner).
- **Shift Pagi / Shift Malam:** Akses Kasir POS dan riwayat pembayaran hari ini (reset harian otomatis) serta tutup kasir untuk shift masing-masing.

**4. Pemrosesan Transaksi POS & Integrasi Stok**

Modul kasir mencatat detail pesanan, tipe pesanan (`Dine In` / `Take Away`), metode bayar, dan total. Proses checkout memotong bahan baku `gram` secara atomik serta memotong cup `pcs` khusus pesanan `Take Away`, lalu mencatat seluruh mutasi di `stok_logs`.

**5. Pembatalan Transaksi**

Headbar dan Owner dapat membatalkan transaksi pada shift yang masih terbuka. Transaksi dibatalkan tetap tercatat dengan status `dibatalkan`, tidak dihitung dalam omzet maupun tutup kasir, dan bahan bakunya otomatis dikembalikan ke stok.

**6. Manajemen Kasir Shift & Nota Harian**

Operasional kasir dibagi menjadi Shift Pagi (`08.00 - 16.00 WIB`) dan Shift Malam (`16.00 - 23.00 WIB`). Setelah Tutup Kasir Shift Malam selesai, Owner dan Headbar dapat mencetak Nota Harian gabungan.

**7. Alur Persetujuan Owner**

Seluruh perubahan bahan baku maupun menu/resep dari Headbar disimpan di `pengajuan_perubahans` dan baru dieksekusi ke database setelah disetujui oleh Owner.

## 5. Batasan

- Aplikasi membutuhkan database yang telah dikonfigurasi dan akun pengguna awal.
- Autentikasi berbasis PIN membutuhkan perlindungan PIN, pembatasan percobaan login, dan pengelolaan akun yang aman saat produksi.
- Akurasi inventaris bergantung pada ketepatan definisi resep, persetujuan restock, dan pencatatan transaksi.
- Rekonsiliasi kas bergantung pada input kas awal dan uang fisik saat tutup kasir.
- Metode pembayaran eksternal seperti Gofood, Grab, dan Shopee Food dicatat sebagai kategori pembayaran dan tidak terintegrasi langsung dengan API platform tersebut.
- Deployment produksi membutuhkan konfigurasi aman, backup database, monitoring, dan pemeriksaan hak akses.

## 6. Tiga Issue Pengembangan Berikutnya

- [ ] **Pengembangan Analitik Inventaris:** Menambahkan stock opname berkala, pencatatan harga beli bahan untuk perhitungan HPP per menu, serta pengingat restock otomatis.
- [ ] **Analitik dan Ekspor Laporan Penjualan:** Menambahkan ekspor laporan Excel/PDF, grafik tren penjualan lintas tanggal, analisis menu terlaris, dan perhitungan margin keuntungan.
- [ ] **Keamanan dan Peningkatan Operasional:** Memperkuat pembatasan percobaan login PIN, menambahkan fitur ubah PIN per akun, serta memperluas audit log untuk seluruh aksi administratif.
