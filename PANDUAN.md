# PANDUAN: GKM Booking

Dokumen ini berisi panduan teknis dan informasi mengenai project **GKM Booking** (Aplikasi Peminjaman Ruangan GKM - Fakultas Ilmu Komputer Universitas Brawijaya).

---

## 1. Teknologi & Kondisi Tampilan yang Digunakan
- **Framework Backend**: Laravel 12
- **Bahasa Pemrograman**: PHP ^8.2
- **Database**: MySQL / SQLite (`database/database.sqlite`)
- **Frontend Framework**: Tailwind CSS (dimuat via CDN dengan konfigurasi kustom warna FILKOM: `#1d4f9f`, `#0f2e63`, `#f47b20`, `#f3f6fc`). **Tidak menggunakan Bootstrap.**
- **Icon Library**: Font Awesome 6.4.0 (CDN)
- **Library Grafik**: Chart.js v4 (CDN) untuk visualisasi statistik di dashboard admin.
- **Font**: Tailwind default sans-serif (`font-sans`).

---

## 2. Akun Uji (Test Credentials)
Saat melakukan seeder database, sistem otomatis membuat dua akun uji:

| Role | Nama | Email | Password | NIM / Identitas |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Administrator GKM | `admin@gkm.test` | `password` | `00000000` (Role: `admin`) |
| **Mahasiswa** | Mahasiswa GKM | `mhs@gkm.test` | `password` | `12345678` (Role: `mahasiswa`) |

---

## 3. Langkah Instalasi & Menjalankan Project
Pastikan Anda berada di direktori project (`gkm-booking`) dan menjalankan perintah berikut:

1. **Install dependencies PHP:**
   ```bash
   composer install
   ```
2. **Salin file `.env.example` menjadi `.env`:**
   ```bash
   copy .env.example .env
   ```
3. **Generate application key:**
   ```bash
   php artisan key:generate
   ```
4. **Konfigurasi database** di file `.env` (misalnya menggunakan SQLite default atau MySQL).
5. **Jalankan migrasi database dan seeder (fresh & seed):**
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Hubungkan storage public untuk upload KTM:**
   ```bash
   php artisan storage:link
   ```
7. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
8. Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## 4. Tabel Pemetaan Fitur, Endpoint, Route, Controller, View, dan File JS/CSS

Berikut adalah pemetaan lengkap seluruh fitur berdasarkan kode yang benar-benar ada di project:

| No | Fitur | Method dan URL | Nama route | Controller dan method | File view | File JS/CSS |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Register (Mahasiswa) | `GET /register`<br>`POST /register` | `register` | `AuthController@showRegister`<br>`AuthController@register` | `resources/views/auth/register.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 2 | Login | `GET /login`<br>`POST /login` | `login` | `AuthController@showLogin`<br>`AuthController@login` | `resources/views/auth/login.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 3 | Logout | `POST /logout` | `logout` | `AuthController@logout` | (Redirect ke login) | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 4 | Dashboard Mahasiswa | `GET /dashboard` | `dashboard` | `StudentController@dashboard` | `resources/views/student/dashboard.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 5 | Daftar Ruangan | `GET /student/rooms` | `student.rooms` | `StudentController@rooms` | `resources/views/student/rooms.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 6 | Detail Ruangan & Slot JSON | `GET /student/rooms/{room}`<br>`GET /student/rooms/{room}/slots` | `student.room.detail`<br>`student.room.slots` | `StudentController@roomDetail`<br>`StudentController@roomSlots` | `resources/views/student/room-detail.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 7 | Form Booking (Pengajuan) | `POST /student/bookings` | `student.booking.store` | `StudentController@storeBooking` | (Modal/Form di `resources/views/student/room-detail.blade.php`) | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 8 | Upload KTM | (Bagian dari `POST /student/bookings`) | `student.booking.store` | `StudentController@storeBooking` | `resources/views/student/room-detail.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 9 | Riwayat & Status Booking | `GET /student/history` | `student.history` | `StudentController@history` | `resources/views/student/history.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 10 | Cetak Bukti Booking | `GET /student/bookings/{booking}/receipt` | `student.receipt` | `StudentController@receipt` | `resources/views/student/receipt.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 11 | Profil Mahasiswa | `GET /student/profile`<br>`PUT /student/profile` | `student.profile`<br>`student.profile.update` | `StudentController@profile`<br>`StudentController@updateProfile` | `resources/views/student/profile.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 12 | Dashboard Admin | `GET /admin/dashboard` | `admin.dashboard` | `AdminController@dashboard` | `resources/views/admin/dashboard.blade.php` | Tailwind CDN, Font Awesome, Chart.js, `public/js/app.js` |
| 13 | Persetujuan Peminjaman & Endpoint Update Status | `GET /admin/approvals`<br>`POST /admin/bookings/{booking}/status` | `admin.approvals`<br>`admin.bookings.status` | `AdminController@approvals`<br>`AdminController@updateBookingStatus` | `resources/views/admin/approvals.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |
| 14 | Kelola Ruangan (Tambah, Ubah, Hapus) | `GET /admin/rooms`<br>`POST /admin/rooms`<br>`PUT /admin/rooms/{room}`<br>`DELETE /admin/rooms/{room}` | `admin.rooms`<br>`admin.rooms.store`<br>`admin.rooms.update`<br>`admin.rooms.destroy` | `AdminController@rooms`<br>`AdminController@storeRoom`<br>`AdminController@updateRoom`<br>`AdminController@destroyRoom` | `resources/views/admin/rooms.blade.php` | Tailwind CDN, Font Awesome, `public/js/app.js` |

---

## 5. Struktur Tabel Database

Berikut adalah struktur tabel yang digunakan di dalam database aplikasi:

### 1. Tabel `users`
Menyimpan data pengguna aplikasi (mahasiswa dan admin).
- `id` : BigInt (Primary Key, Auto Increment)
- `name` : Varchar (Nama lengkap pengguna)
- `email` : Varchar (Email unik untuk login)
- `email_verified_at` : Timestamp (Nullable)
- `nim` : Varchar (Nomor Induk Mahasiswa, Nullable untuk admin)
- `role` : Enum (`'admin'`, `'mahasiswa'`), Default: `'mahasiswa'`
- `password` : Varchar (Password ter-hash)
- `remember_token` : Varchar (Nullable)
- `created_at` & `updated_at` : Timestamps

### 2. Tabel `rooms`
Menyimpan data ruangan GKM yang dapat dipinjam.
- `id` : BigInt (Primary Key, Auto Increment)
- `kode` : Varchar (Kode unik ruangan, contoh: `L3`, `L4.1`, `L4.2`)
- `nama` : Varchar (Nama lengkap ruangan)
- `lantai` : Integer (Nomor lantai ruangan)
- `kapasitas` : Integer (Kapasitas jumlah orang)
- `fasilitas` : Text (Deskripsi fasilitas ruangan, misal: Proyektor, Mic, Speaker)
- `created_at` & `updated_at` : Timestamps

### 3. Tabel `bookings`
Menyimpan data pengajuan peminjaman ruangan oleh mahasiswa.
- `id` : BigInt (Primary Key, Auto Increment)
- `user_id` : BigInt (Foreign Key ke `users.id`, onDelete cascade)
- `room_id` : BigInt (Foreign Key ke `rooms.id`, onDelete cascade)
- `tanggal` : Date (Tanggal peminjaman ruangan)
- `slot` : Varchar (Sesi/slot waktu peminjaman, misal: `08:00 - 10:00`, dll.)
- `nama_kegiatan` : Varchar (Nama/judul kegiatan)
- `jumlah_peserta` : Integer (Jumlah peserta kegiatan)
- `keperluan` : Text (Deskripsi keperluan peminjaman)
- `no_hp` : Varchar (Nomor HP / WhatsApp pemohon)
- `ktm` : Varchar (Path file foto KTM yang diunggah di storage)
- `status` : Enum (`'menunggu'`, `'disetujui'`, `'ditolak'`), Default: `'menunggu'`
- `catatan` : Text (Catatan/alasan dari admin, Nullable)
- `created_at` & `updated_at` : Timestamps

### 4. Tabel Pendukung Laravel Lainnya
- `password_reset_tokens` : Token reset password email.
- `sessions` : Menyimpan sesi login pengguna.
- `cache` & `jobs` : Tabel bawaan Laravel untuk cache dan queue.

---

## 6. Daftar Screenshot untuk Laporan

Berikut adalah daftar halaman yang perlu diambil screenshot-nya untuk keperluan laporan project:

| No | Nama Halaman | URL / Route | Akun yang Dipakai | Langkah Menuju Halaman |
| :---: | :--- | :--- | :--- | :--- |
| 1 | Halaman Login | `/login` | Publik / Guest | Buka aplikasi (`http://127.0.0.1:8000`) atau klik menu Masuk. |
| 2 | Halaman Register | `/register` | Publik / Guest | Klik tombol "Daftar" dari halaman login. |
| 3 | Dashboard Mahasiswa | `/dashboard` | Mahasiswa (`mhs@gkm.test`) | Login sebagai mahasiswa, otomatis diarahkan ke dashboard ringkasan peminjaman. |
| 4 | Daftar Ruangan | `/student/rooms` | Mahasiswa (`mhs@gkm.test`) | Klik menu "Daftar Ruangan" di navbar. |
| 5 | Detail Ruangan & Slot | `/student/rooms/{id}` | Mahasiswa (`mhs@gkm.test`) | Pilih salah satu ruangan di Daftar Ruangan lalu klik tombol "Detail & Booking". |
| 6 | Riwayat & Status | `/student/history` | Mahasiswa (`mhs@gkm.test`) | Klik menu "Riwayat & Status" di navbar. |
| 7 | Cetak Bukti Booking | `/student/bookings/{id}/receipt` | Mahasiswa (`mhs@gkm.test`) | Masuk ke Riwayat & Status, lalu klik tombol "Cetak Bukti / Receipt" pada peminjaman yang berstatus disetujui. |
| 8 | Profil Mahasiswa | `/student/profile` | Mahasiswa (`mhs@gkm.test`) | Klik menu "Profil" di navbar. |
| 9 | Dashboard Admin | `/admin/dashboard` | Admin (`admin@gkm.test`) | Login sebagai admin, otomatis diarahkan ke dashboard admin dengan grafik Chart.js. |
| 10 | Persetujuan Peminjaman | `/admin/approvals` | Admin (`admin@gkm.test`) | Klik menu "Persetujuan" di navbar admin untuk melihat daftar pengajuan dan tombol Setujui/Tolak. |
| 11 | Kelola Ruangan (Admin) | `/admin/rooms` | Admin (`admin@gkm.test`) | Klik menu "Kelola Ruangan" di navbar admin untuk menambah, mengubah, atau menghapus ruangan. |
