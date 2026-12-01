# GKM Booking

Aplikasi web berbasis Laravel 12 untuk manajemen dan peminjaman ruangan GKM (Gedung Kuliah Mahasiswa).

## Deskripsi
GKM Booking adalah sistem informasi peminjaman ruangan yang dirancang untuk memudahkan mahasiswa dalam mengajukan peminjaman ruangan kuliah/fasilitas secara online lengkap dengan verifikasi kartu tanda mahasiswa (KTM) serta membantu admin dalam mengelola jadwal dan persetujuan peminjaman ruangan.

## Cara Menjalankan
1. Clone repository ini.
2. Install dependensi PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
4. Generate kunci aplikasi:
   ```bash
   php artisan key:generate
   ```
5. Konfigurasi database pada file `.env`.
6. Jalankan migrasi database:
   ```bash
   php artisan migrate
   ```
7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Akun Uji
- **Admin**: `admin@gkm.com` / `password`
- **Mahasiswa**: `mahasiswa@gkm.com` / `password` (atau registrasi akun baru melalui halaman register)
