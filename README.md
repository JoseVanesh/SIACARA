# SIACARA — Sistem Informasi Acara & Sertifikat

Aplikasi web berbasis **Laravel** untuk mengelola acara/seminar di lingkungan sekolah, mulai dari publikasi acara, pendaftaran peserta, presensi kehadiran, hingga penerbitan dan verifikasi sertifikat.

## Developer

- **Jose Vanesh Siagian** — Developer

## Deskripsi

SIACARA memudahkan panitia dalam menyelenggarakan acara secara terpusat. Peserta dapat melihat daftar acara, mendaftar, mendapatkan QR pendaftaran, dan mengunduh sertifikat. Panitia dapat mengelola acara, mencatat presensi, serta menerbitkan sertifikat secara otomatis. Admin mengelola pengguna dan peran.

## Fitur Utama

- **Landing page publik** berisi daftar acara yang dibuka beserta detailnya.
- **Multi-role**: Admin, Panitia, dan Peserta dengan hak akses berbeda.
- **Manajemen acara**: buat, ubah, publikasikan, dan tutup acara (seminar/webinar) beserta kuota, lokasi, dan tautan daring.
- **Pendaftaran peserta** dengan kuota dan batas waktu pendaftaran.
- **QR code pendaftaran** untuk proses check-in.
- **Presensi kehadiran** peserta oleh panitia/admin.
- **Sertifikat PDF otomatis** dengan QR code verifikasi.
- **Verifikasi sertifikat** melalui halaman publik berdasarkan nomor sertifikat.
- **Ekspor data pendaftar** ke Excel.
- **Notifikasi** pendaftaran, sertifikat siap, dan pengingat acara.
- **Manajemen pengguna** dan perubahan peran oleh Admin.

## Teknologi

- PHP >= 8.3 (diuji pada PHP 8.4)
- Laravel 13
- MySQL / MariaDB
- Blade + Tailwind CSS + Vite
- `barryvdh/laravel-dompdf` (sertifikat PDF)
- `endroid/qr-code` (QR code)
- `maatwebsite/excel` (ekspor Excel)

## Kebutuhan

- PHP 8.3 atau lebih baru beserta ekstensi umum Laravel
- Composer
- MySQL/MariaDB (mis. melalui XAMPP/Laragon)
- Node.js & npm (hanya jika ingin mengubah aset frontend; hasil build sudah disertakan)

## Langkah Instalasi

1. **Pasang dependensi PHP**

   ```bash
   composer install
   ```

2. **Salin berkas konfigurasi lingkungan**

   ```bash
   # Windows (Command Prompt/PowerShell)
   copy .env.example .env

   # Linux/macOS
   cp .env.example .env
   ```

3. **Buat application key**

   ```bash
   php artisan key:generate
   ```

4. **Siapkan database**

   Buat database baru bernama `seminar_db` (UTF-8 / `utf8mb4`), misalnya melalui phpMyAdmin.

   Sesuaikan kredensial database pada berkas `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=seminar_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi dan seeder**

   ```bash
   php artisan migrate --seed
   ```

   Perintah ini membuat seluruh tabel sekaligus mengisi data contoh (pengguna, acara, dan pendaftaran).

6. **Tautkan penyimpanan (untuk berkas sertifikat)**

   ```bash
   php artisan storage:link
   ```

7. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka [http://localhost:8000](http://localhost:8000).

> Hasil build frontend (`public/build`) sudah disertakan, sehingga aplikasi langsung tampil tanpa perlu `npm install`. Jika Anda mengubah CSS/JS, jalankan `npm install && npm run build`.

## Akun Login Contoh

Login menggunakan **Nama lengkap** (bukan email) dan **Kata sandi**. Kata sandi awal akun adalah **tanggal lahir dengan format DDMMYY**.

| Role   | Nama (Login)    | Kata Sandi | Email                |
| ------ | --------------- | ---------- | -------------------- |
| Admin  | `Administrator` | `010175`   | admin@siacara.test   |
| Panitia| `Budi Panitia`  | `120488`   | panitia@siacara.test |
| Peserta| `Citra Peserta` | `170808`   | peserta@siacara.test |

Seeder juga membuat beberapa peserta tambahan dengan kata sandi mengikuti tanggal lahir masing-masing.

## Struktur Peran

- **Admin** — akses penuh: kelola acara, presensi, sertifikat, ekspor, serta manajemen pengguna & peran.
- **Panitia** — kelola acara, presensi, sertifikat, dan ekspor data acara.
- **Peserta** — melihat & mendaftar acara, melihat acara saya, QR pendaftaran, dan mengunduh sertifikat.

## Lisensi

Proyek ini dibuat untuk keperluan tugas akhir/pembelajaran. Framework Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
