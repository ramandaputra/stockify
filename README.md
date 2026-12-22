# Stockify — Point of Sale & Coffee Shop Management System

A web-based Point of Sale (POS) and operational management system designed for coffee shop businesses. Stockify integrates cashier transactions, inventory management, menu recipes, employee attendance, shift management, and business performance monitoring into a centralized application.

The system provides different access levels for Owner, Manager, and cashier employees, supporting daily sales operations and business management.

## 1. Problem Solved

Managing a coffee shop involves more than recording sales. Business owners also need to monitor ingredient inventory, manage employee shifts, track daily revenue, and maintain accurate transaction records.

Stockify addresses these challenges through:

- **Point of Sale (POS):** Provides a cashier interface for processing customer orders and payments.
- **Transaction Management:** Records sales transactions, purchased items, quantities, payment methods, and transaction totals.
- **Shift Management:** Supports separate morning and evening cashier shifts.
- **Cash Register Management:** Records opening cash balances and closing cash reconciliation for each shift.
- **Inventory Management:** Monitors raw material stock, stock movements, and available inventory.
- **Stock Restocking:** Allows authorized users to update inventory when new ingredients arrive.
- **Recipe Management:** Connects menu items with their required raw materials.
- **Employee Attendance:** Records employee check-in and check-out activities.
- **Sales History:** Provides transaction history, daily summaries, and payment method reports.
- **Daily Reports:** Provides daily sales summaries and cashier closing information.
- **Business Dashboard:** Displays revenue, sales volume, employee attendance, and critical inventory information.
- **Role-Based Access:** Separates Owner, Manager, and cashier permissions.

## 2. How to Run

### Prerequisites

- PHP 8.3 or later
- Composer
- Node.js and NPM
- Laravel 13
- MySQL or SQLite
- A compatible web server for production deployment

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

Configure the application environment locally, including database connectivity, application URL, and other required settings.

> Database credentials and environment-specific configuration are intentionally excluded from this documentation.

**5. Prepare the database**

Ensure the application database is available and configured.

Run the migrations:

```bash
php artisan migrate
```

If the project requires initial application data, review the available database seeders before executing:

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
| `/` | Login page |
| `/login-pin` | PIN-based authentication |
| `/logout` | User logout |
| `/kasir` | Cashier POS interface |
| `/history-pembayaran` | Payment and transaction history |
| `/invoice/{transaksi}` | Transaction invoice |
| `/invoice/{transaksi}/json` | Transaction invoice data |
| `/owner/dashboard` | Owner and Manager dashboard |
| `/stok` | Inventory management |
| `/owner/resep` | Menu recipe management |
| `/absensi/masuk` | Employee check-in |
| `/absensi/pulang` | Employee check-out |
| `/kasir/buka` | Open cashier shift |
| `/kasir/tutup` | Close cashier shift |
| `/kasir/checkout` | Process customer checkout |

*Some routes require authentication and specific user roles.*

## 3. Example Output

### Point of Sale (POS)

The cashier interface allows employees to select menu items, enter quantities, and process customer payments.

Example transaction:

```text
STOCKIFY POS

Order Details:
- Coffee Latte       x2
- Americano          x1
- Croissant          x1

Payment Method : Tunai
Total Items    : 4
Total Payment  : Rp75.000
Transaction   : Completed
```

The actual transaction total depends on the configured menu prices and quantities.

### Cashier Shift Management

The application supports separate cashier shifts.

Example:

```text
CASHIER OPENING

Shift       : Shift Pagi
Date        : 22 December 2026
Opening Cash: Rp200.000
Status      : Open
```

Example cashier closing:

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

The inventory module monitors available raw materials and their stock movements.

Example:

```text
INVENTORY MONITORING

Ingredient       Current Stock   Status
Coffee Beans     1.500 g         Available
Fresh Milk       800 ml          Low Stock
Sugar            2.000 g         Available
Paper Cup        25 pcs          Critical
```

Stock levels and warning thresholds depend on the configured inventory rules.

### Recipe Management

Menu recipes connect products with the raw materials required for preparation.

Example:

```text
MENU RECIPE

Menu Name : Coffee Latte

Ingredients:
- Coffee Beans : 18 g
- Fresh Milk   : 150 ml
- Sugar        : 10 g

Recipe Status : Configured
```

### Employee Attendance

Employees can record their attendance through check-in and check-out actions.

Example:

```text
EMPLOYEE ATTENDANCE

Employee    : Cashier Employee
Check-in    : 07:55
Check-out   : 16:05
Attendance  : Recorded
```

### Sales History and Reports

The system provides transaction history, daily sales summaries, and payment method breakdowns.

Example:

```text
DAILY SALES SUMMARY

Date             : 22 December 2026
Morning Shift    : Rp1.300.000
Evening Shift    : Rp1.750.000
Daily Revenue    : Rp3.050.000

Payment Methods:
- Cash
- Debit
- Transfer
- GoFood
- Grab
- ShopeeFood
```

The summary is an illustrative representation of the reporting information.

## 4. Technical Decisions

### Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 13 | Web application framework |
| MySQL / SQLite | Relational database |
| Eloquent ORM | Database interaction |
| Blade | Server-side page rendering |
| Tailwind CSS 4 | UI styling |
| Vite | Frontend asset bundling |
| JavaScript | Client-side interactions |
| Carbon | Date and time handling |
| PHPUnit | Automated application testing |

### Architecture and Implementation

**1. Laravel Application Architecture**

Stockify uses Laravel 13 to organize application logic, routing, authentication, database operations, and business workflows.

The application follows Laravel's MVC architecture:

- Models manage database records and relationships.
- Views provide the application interface.
- Controllers handle business operations and user requests.

**2. PIN-Based Authentication**

The application uses PIN-based login for employee access.

The authenticated user is associated with a role that determines which application features can be accessed.

**3. Role-Based Access Control**

The application distinguishes three main user roles:

- **Owner:** Has access to business management and administrative functions.
- **Manager:** Manages operational activities, inventory, and transaction supervision.
- **Shift Pagi / Shift Malam:** Handles cashier transactions and attendance according to assigned shifts.

The Owner role is treated as a privileged account in the application.

**4. POS Transaction Processing**

The cashier module records customer purchases, transaction details, payment methods, and totals.

Transaction records are associated with cashier accounts and their respective shifts.

**5. Shift-Based Cash Management**

Cashier operations are separated into morning and evening shifts.

Each shift supports:

- Opening cash registration.
- Transaction processing.
- Sales summaries.
- Cashier closing.
- Cash reconciliation.

**6. Inventory and Stock Movement**

The inventory module manages raw material quantities and records stock movements.

Stock logs provide a history of inventory changes, including incoming and outgoing stock.

**7. Menu Recipe Management**

The recipe module connects menu products with the ingredients required for preparation.

This structure provides a foundation for ingredient usage monitoring and inventory planning.

**8. Employee Attendance**

Attendance records are connected to employee accounts and store check-in and check-out information.

**9. Sales Reporting**

Transaction data is aggregated into daily sales summaries, shift reports, and payment method breakdowns.

## 5. Limitations

- The application requires a properly configured database and initial user accounts.
- PIN-based authentication requires appropriate PIN protection, rate limiting, and secure account management.
- Inventory accuracy depends on correct stock input, restocking records, and transaction processing.
- Recipe-based ingredient consumption requires accurate recipe definitions and stock synchronization.
- Sales reports depend on the completeness and accuracy of transaction records.
- Cash reconciliation depends on correct opening cash and physical closing cash input.
- Employee attendance records depend on users recording their check-in and check-out activities.
- External payment methods such as GoFood, Grab, and ShopeeFood are recorded as payment categories; this does not necessarily indicate direct integration with their payment platforms.
- Production deployment requires secure configuration, database backups, monitoring, and access control reviews.

## 6. Next Issues

The following improvements are reasonable next development priorities:

- [ ] **Advanced Inventory Management:** Improve automatic ingredient consumption based on menu recipes, low-stock notifications, stock opname, and inventory movement reports.
- [ ] **Sales Analytics and Reporting:** Add downloadable Excel/PDF reports, sales trends, menu performance analysis, and profit margin calculations.
- [ ] **Security and Operational Improvements:** Strengthen PIN authentication, add audit logs for sensitive transactions, and improve cashier reconciliation and attendance reporting.

---

# Stockify — Sistem Point of Sale & Manajemen Coffee Shop

Aplikasi Point of Sale (POS) dan manajemen operasional berbasis web yang dirancang untuk usaha coffee shop. Stockify mengintegrasikan transaksi kasir, pengelolaan inventaris, resep menu, absensi karyawan, manajemen shift, dan pemantauan kinerja usaha dalam satu aplikasi.

Sistem menyediakan hak akses berbeda untuk Owner, Manager, dan karyawan kasir guna mendukung aktivitas penjualan harian dan pengelolaan bisnis.

## 1. Masalah yang Diselesaikan

Pengelolaan coffee shop tidak hanya berkaitan dengan pencatatan penjualan. Pemilik usaha juga perlu memantau persediaan bahan baku, mengatur shift karyawan, melihat pendapatan harian, dan memastikan pencatatan transaksi berjalan dengan baik.

Stockify dikembangkan untuk mengatasi kebutuhan tersebut melalui:

- **Point of Sale (POS):** Menyediakan antarmuka kasir untuk memproses pesanan dan pembayaran pelanggan.
- **Manajemen Transaksi:** Mencatat transaksi penjualan, item yang dibeli, jumlah, metode pembayaran, dan total transaksi.
- **Manajemen Shift:** Mendukung pembagian operasional kasir menjadi shift pagi dan malam.
- **Manajemen Kasir:** Mencatat modal awal dan rekonsiliasi kas akhir pada setiap shift.
- **Manajemen Inventaris:** Memantau stok bahan baku, pergerakan stok, dan ketersediaan persediaan.
- **Restock Bahan Baku:** Memungkinkan pengguna yang berwenang memperbarui stok ketika bahan baku baru diterima.
- **Manajemen Resep:** Menghubungkan menu dengan bahan baku yang digunakan.
- **Absensi Karyawan:** Mencatat aktivitas masuk dan pulang karyawan.
- **Riwayat Penjualan:** Menyediakan riwayat transaksi, ringkasan harian, dan laporan metode pembayaran.
- **Laporan Harian:** Menyediakan ringkasan penjualan dan informasi penutupan kasir.
- **Dashboard Bisnis:** Menampilkan pendapatan, volume penjualan, kehadiran karyawan, dan informasi stok kritis.
- **Pengaturan Hak Akses:** Memisahkan kewenangan Owner, Manager, dan karyawan kasir.

## 2. Cara Menjalankan

### Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan NPM
- Laravel 13
- MySQL atau SQLite
- Web server yang kompatibel untuk deployment produksi

### Instalasi

**1. Clone repository**

```bash
git clone https://github.com/ramandaputra/stockify.git
cd stockify
```

**2. Install dependency**

```bash
composer install
npm install
```

**3. Persiapkan file environment**

```bash
cp .env.example .env
php artisan key:generate
```

Untuk Windows Command Prompt:

```cmd
copy .env.example .env
```

**4. Konfigurasi environment aplikasi**

Atur konfigurasi environment secara lokal, termasuk konektivitas database, URL aplikasi, dan pengaturan lain yang diperlukan.

> Kredensial database dan konfigurasi environment khusus tidak disertakan dalam dokumentasi ini.

**5. Persiapan database**

Pastikan database aplikasi telah tersedia dan dikonfigurasi.

Jalankan migration:

```bash
php artisan migrate
```

Jika aplikasi membutuhkan data awal, periksa seeder yang tersedia sebelum menjalankan:

```bash
php artisan db:seed
```

Jalankan seeder hanya setelah memeriksa isinya dan memastikan sesuai dengan environment yang digunakan.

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

### Development Mode

Proyek juga menyediakan perintah Composer untuk menjalankan lingkungan pengembangan:

```bash
composer run dev
```

Perintah ini menjalankan Laravel development server, queue listener, log aplikasi, dan Vite development server secara bersamaan.

### Daftar Route Utama

| Route | Keterangan |
|---|---|
| `/` | Halaman login |
| `/login-pin` | Autentikasi menggunakan PIN |
| `/logout` | Logout pengguna |
| `/kasir` | Antarmuka POS kasir |
| `/history-pembayaran` | Riwayat pembayaran dan transaksi |
| `/invoice/{transaksi}` | Invoice transaksi |
| `/invoice/{transaksi}/json` | Data invoice transaksi |
| `/owner/dashboard` | Dashboard Owner dan Manager |
| `/stok` | Manajemen inventaris |
| `/owner/resep` | Manajemen resep menu |
| `/absensi/masuk` | Absensi masuk karyawan |
| `/absensi/pulang` | Absensi pulang karyawan |
| `/kasir/buka` | Membuka shift kasir |
| `/kasir/tutup` | Menutup shift kasir |
| `/kasir/checkout` | Memproses checkout pelanggan |

*Beberapa route memerlukan autentikasi dan role pengguna tertentu.*

## 3. Contoh Output

### Point of Sale (POS)

Antarmuka kasir memungkinkan karyawan memilih menu, memasukkan jumlah pesanan, dan memproses pembayaran pelanggan.

Contoh transaksi:

```text
STOCKIFY POS

Detail Pesanan:
- Coffee Latte       x2
- Americano          x1
- Croissant          x1

Metode Pembayaran : Tunai
Total Item        : 4
Total Pembayaran  : Rp75.000
Transaksi         : Berhasil
```

Total transaksi sebenarnya bergantung pada harga menu dan jumlah pesanan yang dikonfigurasi.

### Manajemen Shift Kasir

Aplikasi mendukung pembagian operasional kasir berdasarkan shift.

Contoh pembukaan kasir:

```text
PEMBUKAAN KASIR

Shift       : Shift Pagi
Tanggal     : 22 Desember 2026
Kas Awal    : Rp200.000
Status      : Dibuka
```

Contoh penutupan kasir:

```text
PENUTUPAN KASIR

Shift              : Shift Pagi
Jumlah Transaksi   : 25
Kas Awal           : Rp200.000
Penjualan Tunai    : Rp850.000
Penjualan Non-Tunai: Rp450.000
Total Penjualan    : Rp1.300.000
Uang Fisik         : Rp1.050.000
Status             : Ditutup
```

Angka di atas merupakan ilustrasi, bukan data transaksi aktual.

### Manajemen Inventaris

Modul inventaris memantau jumlah bahan baku yang tersedia dan pergerakan stok.

Contoh:

```text
MONITORING INVENTARIS

Bahan Baku       Stok Saat Ini   Status
Coffee Beans     1.500 g         Tersedia
Fresh Milk       800 ml          Stok Menipis
Sugar            2.000 g         Tersedia
Paper Cup        25 pcs          Kritis
```

Jumlah stok dan ambang peringatan mengikuti aturan inventaris yang dikonfigurasi.

### Manajemen Resep

Resep menu menghubungkan produk dengan bahan baku yang diperlukan untuk proses pembuatan.

Contoh:

```text
RESEP MENU

Nama Menu : Coffee Latte

Bahan Baku:
- Coffee Beans : 18 g
- Fresh Milk   : 150 ml
- Sugar        : 10 g

Status Resep  : Terkonfigurasi
```

### Absensi Karyawan

Karyawan dapat mencatat kehadiran melalui aktivitas check-in dan check-out.

Contoh:

```text
ABSENSI KARYAWAN

Karyawan     : Karyawan Kasir
Jam Masuk    : 07:55
Jam Pulang   : 16:05
Status       : Tercatat
```

### Riwayat Penjualan dan Laporan

Sistem menyediakan riwayat transaksi, ringkasan penjualan harian, dan rincian metode pembayaran.

Contoh:

```text
RINGKASAN PENJUALAN HARIAN

Tanggal           : 22 Desember 2026
Shift Pagi        : Rp1.300.000
Shift Malam       : Rp1.750.000
Total Pendapatan  : Rp3.050.000

Metode Pembayaran:
- Tunai
- Debit
- Transfer
- GoFood
- Grab
- ShopeeFood
```

Ringkasan tersebut merupakan ilustrasi informasi laporan.

## 4. Keputusan Teknis

### Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| MySQL / SQLite | Database relasional |
| Eloquent ORM | Interaksi database |
| Blade | Rendering halaman server-side |
| Tailwind CSS 4 | Styling antarmuka |
| Vite | Bundling asset frontend |
| JavaScript | Interaksi sisi klien |
| Carbon | Pengelolaan tanggal dan waktu |
| PHPUnit | Pengujian aplikasi otomatis |

### Arsitektur dan Implementasi

**1. Arsitektur Aplikasi Laravel**

Stockify menggunakan Laravel 13 untuk mengatur logika aplikasi, routing, autentikasi, operasi database, dan alur bisnis.

Aplikasi mengikuti arsitektur MVC Laravel:

- Model mengelola data database dan relasinya.
- View menyediakan antarmuka aplikasi.
- Controller menangani operasi bisnis dan permintaan pengguna.

**2. Autentikasi Berbasis PIN**

Aplikasi menggunakan PIN sebagai metode login karyawan.

Pengguna yang berhasil login akan terhubung dengan role yang menentukan fitur aplikasi yang dapat diakses.

**3. Role-Based Access Control**

Aplikasi membedakan tiga role pengguna utama:

- **Owner:** Memiliki akses ke fungsi pengelolaan bisnis dan administrasi.
- **Manager:** Mengelola aktivitas operasional, inventaris, dan pengawasan transaksi.
- **Shift Pagi / Shift Malam:** Menangani transaksi kasir dan absensi sesuai shift yang ditetapkan.

Role Owner diperlakukan sebagai akun dengan hak akses istimewa.

**4. Pemrosesan Transaksi POS**

Modul kasir mencatat pembelian pelanggan, detail transaksi, metode pembayaran, dan total pembayaran.

Data transaksi dihubungkan dengan akun kasir dan shift masing-masing.

**5. Manajemen Kasir Berbasis Shift**

Operasional kasir dipisahkan menjadi shift pagi dan malam.

Setiap shift mendukung:

- Pencatatan pembukaan kas.
- Pemrosesan transaksi.
- Ringkasan penjualan.
- Penutupan kasir.
- Rekonsiliasi uang kas.

**6. Inventaris dan Pergerakan Stok**

Modul inventaris mengelola jumlah bahan baku dan mencatat pergerakan stok.

Log stok menyediakan riwayat perubahan inventaris, termasuk stok masuk dan stok keluar.

**7. Manajemen Resep Menu**

Modul resep menghubungkan produk menu dengan bahan baku yang diperlukan dalam proses pembuatan.

Struktur ini menjadi dasar untuk pengembangan monitoring penggunaan bahan baku dan perencanaan inventaris.

**8. Absensi Karyawan**

Data absensi terhubung dengan akun karyawan dan menyimpan informasi waktu masuk serta waktu pulang.

**9. Pelaporan Penjualan**

Data transaksi diolah menjadi ringkasan penjualan harian, laporan shift, dan rincian metode pembayaran.

## 5. Batasan

- Aplikasi membutuhkan database yang telah dikonfigurasi dan akun pengguna awal.
- Autentikasi berbasis PIN membutuhkan perlindungan PIN, pembatasan percobaan login, dan pengelolaan akun yang aman.
- Akurasi inventaris bergantung pada ketepatan input stok, pencatatan restock, dan pemrosesan transaksi.
- Penggunaan bahan baku berdasarkan resep membutuhkan definisi resep dan sinkronisasi stok yang akurat.
- Laporan penjualan bergantung pada kelengkapan dan ketepatan data transaksi.
- Rekonsiliasi kas bergantung pada input kas awal dan uang fisik saat penutupan.
- Data absensi bergantung pada kedisiplinan pengguna dalam melakukan check-in dan check-out.
- Metode pembayaran eksternal seperti GoFood, Grab, dan ShopeeFood dicatat sebagai kategori pembayaran; hal tersebut tidak otomatis berarti terdapat integrasi langsung dengan platform pembayaran mereka.
- Deployment produksi membutuhkan konfigurasi yang aman, backup database, monitoring, dan pemeriksaan hak akses.

## 6. Tiga Issue Pengembangan Berikutnya

- [ ] **Pengembangan Manajemen Inventaris:** Meningkatkan otomatisasi pengurangan bahan baku berdasarkan resep menu, notifikasi stok menipis, stock opname, dan laporan pergerakan inventaris.
- [ ] **Analitik dan Pelaporan Penjualan:** Menambahkan ekspor laporan Excel/PDF, tren penjualan, analisis performa menu, dan perhitungan margin keuntungan.
- [ ] **Keamanan dan Peningkatan Operasional:** Memperkuat autentikasi PIN, menambahkan audit log untuk transaksi sensitif, serta meningkatkan rekonsiliasi kasir dan laporan absensi.
