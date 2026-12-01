# PANDUAN: GKM Booking

Dokumen ini berisi panduan teknis dan informasi mengenai project **GKM Booking** (Aplikasi Peminjaman Ruangan GKM).

## 1. Teknologi yang Digunakan
- **Framework Backend**: Laravel 12
- **Bahasa Pemrograman**: PHP ^8.2
- **Database**: MySQL / SQLite
- **Frontend Framework**: Tailwind CSS (CDN v4 / v3 config) & Blade Templates
- **Icon Library**: Font Awesome 6.4.0

## 2. Struktur Project & Modul Utama
- **Autentikasi**: Login dan Register (dengan pembedaan role Mahasiswa/Student dan Admin).
- **Mahasiswa (Student)**:
  - Melihat daftar ruangan & fasilitas.
  - Cek ketersediaan slot waktu & tanggal.
  - Melakukan booking/peminjaman ruangan (dengan upload foto KTM untuk verifikasi).
  - Melihat riwayat peminjaman, status (Menunggu, Disetujui, Ditolak), dan mencetak bukti booking (Receipt/QR Code).
- **Admin**:
  - Dashboard statistik peminjaman.
  - Kelola Ruangan (Tambah, Ubah, Hapus ruangan, fasilitas, kapasitas, lantai).
  - Persetujuan Peminjaman (Validasi data mahasiswa, melihat foto KTM, Menyetujui atau Menolak peminjaman).

## 3. Instalasi dan Menjalankan Project
1. Clone repository atau buka folder project.
2. Install dependencies PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Konfigurasi database di file `.env`.
6. Jalankan migrasi database:
   ```bash
   php artisan migrate
   ```
7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
