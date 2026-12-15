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
   - [Pengujian Backend](#pengujian-backend)
   - [Deployed](#deployed)
7. [Checklist Mahasiswa](#checklist-mahasiswa)
8. [Berkas Pengumpulan](#berkas-pengumpulan)

## Anggota Kelompok

**Kelompok 15**

| No. | Nama | NRP | Tugas |
|:---:|---|---|---|
| 1 | Mushallina Dzikri Rozana | 5025251218 | **Frontend & Backend** (halaman dan interaksi JavaScript, koneksi database, autentikasi, serta logika pemesanan dan stok) |
| 2 | Sayyidah F.A | 50252521223 | **Database* (skema tabel & relasi, data awal, fungsi query & transaksi stok) |
| 3 | Khalisya Zahra P.R | 5025251045 | **Dokumen & Testing** (deskripsi proyek, PRD, ERD, wireframe UI, dan pengujian aplikasi) |

## Teknologi

- HTML, CSS, Bootstrap 5.3 (tema gelap)
- JavaScript tanpa framework
- PHP Native 8.x dengan PDO
- MySQL / MariaDB (XAMPP)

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

```text
FP-P.WEB/
├── README.md
├── docs/                        Dokumen proyek
│   ├── desc.md                  Deskripsi, arsitektur, perencanaan
│   ├── PRD.md                   Kebutuhan produk
│   ├── ERD.md                   Rancangan basis data
│   └── ui.md                    Desain UI, wireframe, mockup
├── database/
│   └── nyalatix.sql             Skema 5 tabel + data awal (akun, acara, kategori)
├── tests/
│   └── backend-test.php         Skrip tes backend (dijalankan dari terminal)
└── src/                         Kode aplikasi
    ├── index.php                Beranda
    ├── event.php                Detail acara
    ├── login.php                Masuk
    ├── register.php             Daftar akun pengunjung
    ├── logout.php               Keluar
    ├── booking.php              Form pemesanan tiket
    ├── my-bookings.php          Riwayat pemesanan
    ├── admin/
    │   ├── index.php            Dashboard
    │   ├── event.php            Kelola informasi acara + poster
    │   ├── categories.php       CRUD kategori tiket
    │   └── bookings.php         Kelola status pemesanan
    ├── config/
    │   └── database.php         Koneksi PDO + zona waktu
    ├── includes/
    │   ├── auth.php             Session, cek login & role
    │   ├── functions.php        Escape, redirect, flash, format rupiah & tanggal, badge status
    │   ├── queries.php          Query acara, pemesanan, dan transaksi stok
    │   ├── header.php           <head>, font, Bootstrap, CSS
    │   ├── navbar.php           Navigasi atas
    │   ├── footer.php           Footer + JavaScript
    │   ├── flash.php            Pesan satu kali setelah redirect
    │   ├── admin-tabs.php       Tab menu admin
    │   ├── ticket-list.php      Daftar kartu tiket
    │   └── fireworks.php        Ilustrasi letupan kembang api (SVG)
    ├── assets/
    │   ├── css/style.css        Tema dan komponen
    │   └── js/
    │       ├── main.js          Validasi form, hitung mundur, pratinjau poster, konfirmasi
    │       └── booking.js       Stepper jumlah tiket + total otomatis
    └── uploads/posters/         Poster hasil upload admin
```

Setiap file halaman berisi dua bagian: blok PHP di atas (penanda `BACKEND`) yang memproses request, lalu tampilan HTML di bawahnya (penanda `FRONTEND`).

### Frontend

- **Halaman:** bagian tampilan di semua file `src/*.php` dan `src/admin/*.php`.
- **Komponen bersama:** `src/includes/` (header, navbar, footer, flash, admin-tabs, ticket-list, fireworks).
- **CSS & JavaScript:** `src/assets/` (tema, validasi form, hitung mundur, total pemesanan otomatis).

### Backend

- **Koneksi:** `src/config/database.php`.
- **Session & hak akses:** `src/includes/auth.php`.
- **Fungsi bantu:** `src/includes/functions.php`.
- **Logika per halaman:** blok `BACKEND` di setiap file halaman (validasi form, login, daftar, upload poster, CRUD kategori, ubah status).

### Database

- **Skema & data awal:** `database/nyalatix.sql` (5 tabel).
- **Query & transaksi stok:** `src/includes/queries.php`.

### Dokumen Proyek

- [Deskripsi, arsitektur, dan perencanaan](docs/desc.md)
- [Product Requirements Document (PRD)](docs/PRD.md)
- [Entity Relationship Diagram (ERD)](docs/ERD.md)
- [Desain UI: warna, tipografi, wireframe, mockup](docs/ui.md)

## Cara Menjalankan

### Lokal (XAMPP)

Web dijalankan dengan server bawaan PHP dari XAMPP, jadi repositori boleh disimpan di folder mana saja (tidak harus di `htdocs`).

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.x) ke `C:\xampp`.
2. Clone repositori, lalu masuk ke foldernya:
   ```bash
   git clone https://github.com/Mushll/FP-P.WEB.git
   cd FP-P.WEB
   ```
3. Nyalakan MySQL (biarkan jendelanya terbuka selama web dipakai):
   ```bash
   C:\xampp\mysql_start.bat
   ```
4. Buat database dari file SQL (cukup sekali). Jalankan dari folder `FP-P.WEB` di terminal lain:
   ```bash
   Get-Content database\nyalatix.sql | C:\xampp\mysql\bin\mysql.exe -u root
   ```
   Perintah di atas untuk PowerShell. Di Command Prompt pakai `C:\xampp\mysql\bin\mysql.exe -u root < database\nyalatix.sql`. Bisa juga lewat phpMyAdmin: nyalakan Apache, buka http://localhost/phpmyadmin, tab **Import**, pilih `database/nyalatix.sql`.
5. Jalankan web dari folder `FP-P.WEB`. Opsi `-t src` wajib, karena halaman web ada di folder `src`:
   ```bash
   C:\xampp\php\php.exe -S localhost:8000 -t src
   ```
6. Buka http://localhost:8000 di browser.

Untuk berhenti, tekan **Ctrl+C** di terminal server, lalu matikan MySQL dengan `C:\xampp\mysql_stop.bat`. Jika MySQL memakai user atau password selain bawaan XAMPP (`root` tanpa password), sesuaikan di `src/config/database.php`.

**Kalau muncul masalah:**
- **404 Not Found:** server dijalankan tanpa `-t src`, atau masih ada server lama di port 8000. Matikan semua server dengan Ctrl+C, lalu jalankan ulang langkah 5.
- **"Koneksi database gagal":** MySQL belum menyala (langkah 3) atau database belum dibuat (langkah 4).

Akun contoh dari `database/nyalatix.sql` (kata sandi keduanya `123456`):

| Peran | Email |
|---|---|
| Admin | admin@nyalatix.test |
| Pengunjung | pengunjung@nyalatix.test |

### Pengujian Backend

Skrip `tests/backend-test.php` menguji fungsi query, aturan stok, dan alur web. Jalankan dari folder repositori setelah MySQL dan server web menyala:

```bash
C:\xampp\php\php.exe tests\backend-test.php
C:\xampp\php\php.exe tests\backend-test.php --http=http://localhost:8000
```

- **Perintah pertama** menguji fungsi query dan aturan stok di basis data sementara `nyalatix_test`, yang dihapus lagi setelah tes selesai. Database `nyalatix` tidak disentuh.
- **Perintah kedua** juga menguji alur lewat web: daftar, masuk, pembatasan akses, pemesanan, pencarian, keluar, dan perubahan status oleh admin. Akun dan pesanan uji dihapus lagi di akhir.
- Jika MySQL memakai password, tambahkan `--user=root --pass=passwordnya`.

### Deployed

**Link:** (https://nyalatix.site.je/)

## Checklist Mahasiswa

- [x] Aplikasi berjalan sesuai tema Event Ticketing dan terhubung ke database MySQL.
- [x] Login dan logout berfungsi untuk admin dan pengunjung.
- [x] Dashboard admin menampilkan stok, tiket terjual, total pemesanan, dan pesanan terbaru.
- [x] CRUD kategori tiket berfungsi untuk menambah, menampilkan, mengedit, dan menghapus data.
- [x] Validasi formulir berfungsi di JavaScript dan PHP. Pemesanan melebihi stok ditolak.
- [x] Upload dan pembaruan poster festival berfungsi.
- [x] Tampilan rapi dan responsif di ponsel serta desktop.
- [x] Berkas pengumpulan lengkap sesuai ketentuan tugas.

## Berkas Pengumpulan

**Google Drive:** (https://drive.google.com/drive/folders/1ZczG2Gq0v095dmaQBEP740HLMFPFyZ19?usp=sharing)

- [x] Source code aplikasi dalam format `.zip`.
- [x] Ekspor database MySQL dalam format `.sql`. [nyalatix.sql](database/nyalatix.sql)
- [x] Screenshot halaman login dan dashboard. [Login](docs/img/login.png) · [Dashboard](docs/img/admin-dashboard.png)
- [x] Screenshot proses CRUD, termasuk tambah, edit, dan hapus data.
- [x] Screenshot hasil pengujian aplikasi.
- [x] `README.md` yang memuat petunjuk instalasi dan penggunaan.
- [x] Video demonstrasi aplikasi berdurasi 3–5 menit.
