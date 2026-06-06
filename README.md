# Employee Leave Management System (RESTful API)

Sistem API Manajemen Cuti Karyawan yang dibangun menggunakan **Laravel 13** dan **PostgreSQL**. Proyek ini dibuat sebagai pemenuhan Backend Technical Test Seleksi Magang Batch 1 2026.

Sistem dirancang dengan arsitektur RESTful stateless, dilengkapi sistem keamanan berbasis token (Laravel Sanctum), integrasi autentikasi Google OAuth 2.0 (Laravel Socialite), serta sistem validasi batas kuota cuti tahunan yang dinamis.

---

## Fitur Utama

1. **Authentication System**:
   * Login Konvensional (Email & Password) menggunakan Token API (Sanctum).
   * Registrasi Karyawan Baru (dengan role bawaan `employee` dan jatah cuti default 12 hari).
   * Login/Register Sosial menggunakan **Google OAuth 2.0** (Stateless).
2. **User Roles & Authorization**:
   * **Employee**: Mengajukan cuti, mengunggah bukti/dokumen pendukung, dan memantau status pengajuannya sendiri.
   * **Admin**: Mengakses seluruh pengajuan dari semua karyawan dan melakukan verifikasi persetujuan (`approved` / `declined` disertai alasan admin).
3. **Logika Bisnis Kuota Cuti Dinamis**:
   * Sistem otomatis menghitung durasi hari cuti yang diajukan.
   * Kuota cuti dibatasi maksimal **12 hari per tahun**.
   * Validasi dilakukan secara dinamis berdasarkan tahun berjalan dari tanggal cuti (`start_date`), sehingga jatah cuti otomatis ter-reset saat pergantian tahun tanpa memerlukan cron job/scheduler database.

---

## Desain Database & Arsitektur

### Skema Tabel
Proyek ini menggunakan dua tabel utama:
* **`table_user`**: Menyimpan data identitas user, password hash, role (`admin` / `employee`), jatah kuota cuti, serta jenis provider autentikasi (`password` atau `google`).
* **`table_pengajuan_cuti`**: Menyimpan detail pengajuan cuti, melampirkan path file bukti cuti (`file_path`), menyimpan status (`pending`, `approved`, `declined`), serta mencatat ID admin yang memproses beserta alasannya.

---

## Panduan Instalasi Lokal

### Prerequisites
* PHP >= 8.3
* Composer
* PostgreSQL (atau MySQL)
* Laragon (atau Web Server sejenis)

### Langkah Setup

1. **Clone Repository**
   ```bash
   git clone <url-repository-anda>
   cd ManajemenCuti
   ```

2. **Setup File Environment**
   Salin berkas `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
   Buka file `.env` dan sesuaikan koneksi database PostgreSQL serta kredensial Google OAuth Anda:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=manajemencuti
   DB_USERNAME=postgres
   DB_PASSWORD=secret

   GOOGLE_CLIENT_ID=your-google-client-id.apps.googleusercontent.com
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback
   ```

3. **Install Dependencies & Jalankan Migrasi**
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
   *Catatan: Perintah `--seed` di atas akan otomatis mengisikan data default:*
   * **Admin**: `admin@cuti.com` / password: `password`
   * **Employee**: `budi@cuti.com` / password: `password` (jatah cuti: 12)

4. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi API Anda sekarang aktif di: `http://127.0.0.1:8000`.

---

## Dokumentasi API (Postman)

Tautan Dokumentasi Postman Resmi (Published Link): **[MASUKKAN_TAUTAN_PUBLISH_POSTMAN_ANDA_DISINI]**
*(Silakan lihat panduan cara generate tautan Postman di bawah).*
