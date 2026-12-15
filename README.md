# EAS Final Project Pemrograman Web (B) 2026

## NyalaTIX

NyalaTIX adalah aplikasi web untuk mengelola informasi dan pemesanan tiket festival kembang api.

Penjualan tiket festival membutuhkan informasi acara yang jelas dan pencatatan pemesanan yang akurat. Tanpa sistem terpusat, penyelenggara sulit memantau sisa tiket per kategori, tiket bisa terjual melebihi kuota, dan pengunjung tidak punya cara untuk memeriksa status pesanannya. NyalaTIX menyatukan informasi acara, pemesanan tiket, pengelolaan stok, dan status pemesanan dalam satu website.

Aplikasi ini memiliki dua jenis pengguna:
- **Pengunjung:** melihat detail acara, memesan tiket, dan memantau riwayat serta status pemesanan.
- **Admin:** mengelola informasi acara, kategori dan harga tiket, stok, serta status pemesanan.

**Topik:** Event Ticketing

## Daftar Isi

1. [Deskripsi Proyek](#nyalatix)
2. [Anggota Kelompok](#anggota-kelompok)
3. [Teknologi](#teknologi)
4. [Fitur](#fitur)
5. [Struktur Folder](#struktur-folder)
   - [Frontend](#frontend)
   - [Backend](#backend)
   - [Database](#database)
   - [Dokumen Proyek](#dokumen-proyek)
6. [Cara Menjalankan](#cara-menjalankan)
   - [Lokal (XAMPP)](#lokal-xampp)
   - [Deployed](#deployed)
7. [Checklist Mahasiswa](#checklist-mahasiswa)
8. [Berkas Pengumpulan](#berkas-pengumpulan)

## Anggota Kelompok

**Kelompok 15**

| No. | Nama | NRP | Tugas |
|:---:|---|---|---|
| 1 | Mushallina Dzikri Rozana | 5025251218 | Frontend: semua halaman (HTML, CSS, Bootstrap), validasi form & interaksi JavaScript |
| 2 | Sayyidah F.A | 50252521223 | Database: skema tabel & relasi, data awal, fungsi query & transaksi stok |
| 3 | Khalisya Zahra P.R | 5025251045 | Backend & Dokumen: koneksi, autentikasi, logika pemesanan & stok, PRD, ERD, wireframe UI |

## Teknologi

- HTML, CSS, Bootstrap 5
- JavaScript
- PHP Native
- MySQL

## Fitur

1. **Login & Logout**
   - Autentikasi untuk admin dan pengunjung
   - Pembatasan akses fitur berdasarkan jenis akun
2. **Dashboard Admin**
   - Jumlah tiket tersedia dan tiket terjual
   - Total pemesanan dan daftar pemesanan terbaru
3. **Event Information Management**
   - Mengatur deskripsi, tanggal, waktu, dan lokasi acara
   - Mengunggah dan memperbarui poster festival
4. **Ticket Category Management**
   - Kategori tiket seperti Regular, VIP, dan Premium
   - Menambah, mengedit, dan menghapus kategori beserta harga dan kuotanya
5. **Ticket Booking**
   - Memilih kategori dan jumlah tiket
   - Total harga dihitung otomatis
   - Data pemesanan disimpan ke database
6. **Ticket Stock Management**
   - Jumlah tiket tersedia per kategori
   - Stok diperbarui setelah pemesanan berhasil
   - Pemesanan tidak bisa melebihi kuota
7. **Booking Status**
   - Riwayat pemesanan pengunjung
   - Status Pending, Confirmed, dan Cancelled yang diperbarui oleh admin
   - Detail pemesanan dan total pembayaran

## Struktur Folder

Struktur berikut mencakup dokumen yang sudah tersedia serta rencana penempatan kode aplikasi dan database.

```text
FP-P.WEB/
├── README.md
├── docs/                     Dokumen proyek
│   ├── desc.md               Deskripsi, arsitektur, dan perencanaan
│   ├── PRD.md                Kebutuhan produk dan alur pengguna
│   └── ERD.md                Diagram dan rancangan basis data
├── database/
│   └── nyalatix.sql          Skema tabel + data awal
└── src/                      Kode aplikasi
    ├── index.php             Beranda
    ├── event.php             Detail acara
    ├── login.php
    ├── register.php
    ├── logout.php
    ├── booking.php           Form pemesanan tiket
    ├── my-bookings.php       Riwayat pemesanan
    ├── admin/
    │   ├── index.php         Dashboard
    │   ├── event.php         Kelola informasi acara
    │   ├── categories.php    Kelola kategori tiket
    │   └── bookings.php      Kelola pemesanan
    ├── config/
    │   └── database.php      Koneksi database
    ├── includes/             Session & autentikasi, fungsi bantu, header, navbar, footer
    ├── assets/               CSS, JavaScript, gambar
    └── uploads/posters/      Poster hasil upload admin
```

### Frontend

- `src/` memuat halaman pengunjung dan form pemesanan. Halaman dasbor dan pengelolaan data ada di `src/admin/`.
- `src/assets/` memuat CSS, JavaScript untuk validasi dan interaksi, serta gambar. Komponen halaman bersama berada di `src/includes/`.

### Backend

- `src/config/database.php` memuat konfigurasi koneksi MySQL.
- `src/includes/` memuat logika sesi, autentikasi, dan fungsi bantu PHP. Halaman di `src/` dan `src/admin/` menangani pemesanan, stok, dan pengelolaan data.

### Database

- `database/nyalatix.sql` memuat skema tabel dan data awal MySQL.

## Cara Menjalankan

### Lokal (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.x), lalu jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Clone repositori ini ke folder `htdocs`:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Mushll/FP-P.WEB.git
   ```
3. Buka http://localhost/phpmyadmin, pilih tab **Import**, lalu import file `database/nyalatix.sql`.
4. Sesuaikan kredensial MySQL di `src/config/database.php` jika tidak memakai bawaan XAMPP (user `root` tanpa password).
5. Buka http://localhost/FP-P.WEB/src/ di browser.

Akun contoh dari `database/nyalatix.sql` (kata sandi keduanya `123456`):

| Peran | Email |
|---|---|
| Admin | admin@nyalatix.test |
| Pengunjung | pengunjung@nyalatix.test |

### Deployed

**Link:** _belum tersedia_

Langkah deploy ke hosting yang mendukung PHP dan MySQL:

1. Buat database MySQL baru di panel hosting, lalu import `database/nyalatix.sql` lewat phpMyAdmin hosting.
2. Upload isi folder `src/` ke folder publik hosting (misalnya `htdocs` atau `public_html`).
3. Ubah `config/database.php` sesuai host, nama database, user, dan password dari hosting.
4. Pastikan folder `uploads/posters/` bisa ditulis (permission 755) agar upload poster berfungsi.

## Checklist Mahasiswa

- [ ] Aplikasi berjalan sesuai tema Event Ticketing dan terhubung ke database MySQL.
- [ ] Login dan logout berfungsi untuk admin dan pengunjung.
- [ ] Dashboard admin menampilkan stok, tiket terjual, total pemesanan, dan pesanan terbaru.
- [ ] CRUD kategori tiket berfungsi untuk menambah, menampilkan, mengedit, dan menghapus data.
- [ ] Validasi formulir berfungsi di JavaScript dan PHP. Pemesanan melebihi stok ditolak.
- [ ] Upload dan pembaruan poster festival berfungsi.
- [ ] Tampilan rapi dan responsif di ponsel serta desktop.
- [ ] Berkas pengumpulan lengkap sesuai ketentuan tugas.

## Berkas Pengumpulan

- [ ] Source code aplikasi dalam format `.zip`.
- [ ] Ekspor database MySQL dalam format `.sql`.
- [ ] Screenshot halaman login dan dashboard.
- [ ] Screenshot proses CRUD, termasuk tambah, edit, dan hapus data.
- [ ] Screenshot hasil pengujian aplikasi.
- [ ] `README.md` yang memuat petunjuk instalasi dan penggunaan.
- [ ] Video demonstrasi aplikasi berdurasi 3–5 menit.
