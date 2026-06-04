<<<<<<< HEAD
# IT Support Helpdesk Ticketing System

Sistem ticketing berbasis web untuk menangani keluhan atau permintaan support dari karyawan ke tim IT Support. Dibangun menggunakan Laravel 13 dan PostgreSQL dengan fokus pada kemudahan penggunaan, transparansi riwayat (logging), dan desain minimalis profesional.

## Fitur Utama
- **Employee (User)**: Submit tiket, cek status, dan lihat riwayat aktivitas tiket.
- **IT Support**: Dashboard manajemen tiket, filter (Status, Kategori, Tanggal), update status tiket disertai catatan teknis.
- **Audit Logs**: Pencatatan otomatis setiap perubahan status dan aktivitas tiket ke dalam sistem history (Audit Trail).
- **Dashboard Overview**: Ringkasan statistik tiket (Total, Open, On Progress, Resolved).

## Tech Stack
- **Backend**: Laravel 13 (PHP 8.2+)
- **Frontend**: Tailwind CSS, Alpine.js (Laravel Breeze)
- **Database**: PostgreSQL
- **Architecture**: Service Pattern untuk logika bisnis.

## Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- PostgreSQL 14+

## Langkah Instalasi

1. **Clone atau Extract Project**
   ```bash
   # Jika menggunakan git
   git clone <repository-url>
   cd example-app
   ```

2. **Instal Dependensi PHP**
   ```bash
   composer install
   ```

3. **Instal Dependensi Frontend**
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan sesuaikan konfigurasi database PostgreSQL Anda:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=ticketing_system
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda
   ```

5. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

6. **Migrasi Database & Seeding**
   Pastikan database `ticketing_system` sudah dibuat di PostgreSQL, lalu jalankan:
   ```bash
   php artisan migrate --seed
   ```

7. **Build Assets**
   ```bash
   npm run build
   ```

8. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   Aplikasi akan berjalan di `http://127.0.0.1:8000`.

## Akun Testing (Default Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **IT Support** | `it@example.com` | `password` |
| **Employee** | `employee@example.com` | `password` |

## Struktur Database Utama
- `users`: Data user dengan kolom `role` (employee, it_support).
- `categories`: Master data kategori tiket.
- `tickets`: Data utama tiket (nomor tiket, subjek, deskripsi, status).
- `ticket_logs`: Log riwayat perubahan status dan catatan dukungan.

---
Dikembangkan untuk Technical Test - Laravel Developer.
=======
# interskala_ticketing_system
>>>>>>> d0de52c5923be3b4b6dc68a981de38e5c9536f56
