# Chart Of Account App

Control Management System web untuk Chart of Account, transaction, dan juga report income and expense.

## Tech Stack

- **Frontend:** Nuxt (vue)
- **Backend:** Laravel (php)
- **Database:** Mysql

## Prerequisites

Pastikan sudah terinstall di komputer kamu:

- [Node.js] versi terbaru
- [PHP] versi terbaru
- [XAMPP] atau [Laragon] atau semacamnya untuk menyalakan mysql 

## Struktur Project
project/
├── frontend/ # Nuxt application
├── backend/ # Laravel server
├── README.md

## Cara Install & Menjalankan

### 1. Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan env database:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coa_app
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `coa_app` sudah dibuat terlebih dahulu di MySQL/phpMyAdmin, dan MySQL sudah menyala (via XAMPP/Laragon).

Jalankan migration sekaligus seeder untuk mengisi data awal:
```bash
php artisan migrate:fresh --seed
```

Jalankan server backend:
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### 2. Frontend (Nuxt)

Buka terminal baru:

```bash
cd frontend
npm install
npm run dev
```

Frontend akan berjalan di `http://localhost:3000`

### 3. Akses Aplikasi

Buka browser ke `http://localhost:3000`.

## Catatan

- Backend dan Frontend harus dijalankan bersamaan (2 terminal terpisah) agar aplikasi berfungsi penuh.
- Jika ada perubahan struktur database, jalankan ulang `php artisan migrate:fresh --seed` untuk reset data ke kondisi awal.
- Pastikan CORS di backend (`config/cors.php`) sudah mengizinkan origin `http://localhost:3000`.

## Fitur Utama

- CRUD Category
- CRUD Chart of Account
- CRUD Transaction
- Laporan Profit/Loss (per bulan, per tahun)
- Export Laporan ke Excel
- Dashboard ringkasan Income & Expense
