# Deskripsi, Arsitektur, dan Perencanaan Aplikasi

## Website NyalaTIX

| Informasi | Detail |
|---|---|
| Status dokumen | As-built: sesuai implementasi di `src/` dan `database/` |
| Produk | Website informasi dan pemesanan tiket festival kembang api |
| Platform | Website responsif, dapat diakses melalui browser desktop maupun perangkat seluler |
| Sumber spesifikasi | README repositori, ketentuan Ujian Praktik Pemrograman Web (Project #6 Event Ticketing), [PRD](PRD.md), dan [ERD](ERD.md) |

## 1. Deskripsi Aplikasi

NyalaTIX adalah aplikasi berbasis web untuk mengelola informasi dan pemesanan tiket pada sebuah festival kembang api. Aplikasi menyediakan informasi festival, seperti deskripsi acara, jadwal, lokasi, poster, serta pilihan kategori tiket beserta harga dan sisa stoknya.

Aplikasi memiliki dua jenis pengguna:

| Pengguna | Peran |
|---|---|
| Pengunjung | Melihat detail acara, memesan tiket, dan memantau riwayat serta status pemesanan. |
| Admin | Mengelola informasi acara, kategori dan harga tiket, stok, serta status pemesanan. |

### Fitur Utama

1. **Login & Logout:** autentikasi admin dan pengunjung dengan pembatasan akses berdasarkan jenis akun.
2. **Dashboard Admin:** jumlah tiket tersedia, tiket terjual, total pemesanan, dan pemesanan terbaru.
3. **Event Information Management:** pengelolaan deskripsi, tanggal, waktu, lokasi, dan poster festival.
4. **Ticket Category Management:** tambah, edit, dan hapus kategori tiket (Regular, VIP, Premium) beserta harga dan kuota.
5. **Ticket Booking:** pemilihan kategori dan jumlah tiket, total harga otomatis, dan penyimpanan pesanan ke basis data.
6. **Ticket Stock Management:** stok per kategori yang diperbarui setelah pemesanan dan mencegah pemesanan melebihi kuota.
7. **Booking Status:** riwayat pemesanan, status Pending/Confirmed/Cancelled, pembaruan status oleh admin, serta detail dan total pembayaran.

Rincian kebutuhan dan kriteria penerimaan setiap fitur ada di [PRD](PRD.md).

### Teknologi

| Lapisan | Teknologi |
|---|---|
| Tampilan | HTML, CSS, Bootstrap 5 |
| Interaksi sisi-klien | JavaScript (tanpa framework) |
| Backend | PHP Native |
| Basis data | MySQL |
| Server lokal | XAMPP (Apache, PHP, MySQL, phpMyAdmin) |
| Kolaborasi | Git dan GitHub |

## 2. Arsitektur Aplikasi

### 2.1 Gaya Arsitektur

NyalaTIX menggunakan arsitektur **multi-page server-rendered** dengan pola *page controller*: setiap halaman adalah satu file PHP yang memproses request, mengambil data dari basis data, lalu menghasilkan HTML. Kode yang dipakai bersama (koneksi basis data, autentikasi, fungsi bantu, dan potongan tampilan) dipisahkan ke folder tersendiri lalu di-*include* oleh setiap halaman.

Aplikasi dibagi menjadi tiga lapisan:

| Lapisan | Tanggung jawab | Lokasi |
|---|---|---|
| Presentasi | Struktur halaman, tampilan Bootstrap, validasi form dan interaksi JavaScript | Bagian HTML di file halaman (di bawah penanda `FRONTEND`), `includes/` (header, navbar, footer, flash, admin-tabs, ticket-list, fireworks), `assets/` |
| Logika aplikasi | Memproses form, cek login dan role, validasi server, upload poster | Bagian atas file halaman (blok `BACKEND`), `includes/auth.php`, `includes/functions.php` |
| Data | Koneksi, query, transaksi stok dan status | `config/database.php`, `includes/queries.php`, basis data MySQL |

Setiap file halaman terdiri dari dua bagian: blok PHP di atas yang memproses request dan menyiapkan variabel, lalu bagian tampilan di bawahnya yang hanya membaca variabel itu. Fungsi yang mengubah stok dikumpulkan di `includes/queries.php` supaya aturan stok hanya ada di satu tempat.

### 2.2 Diagram Arsitektur

```mermaid
flowchart LR
	U([Pengguna]) -->|HTTP request| B[Browser]
	B -->|GET / POST| S[Apache + PHP]

	subgraph APP[Aplikasi NyalaTIX]
		direction TB
		P[Halaman PHP<br>publik, pengunjung, admin]
		I[includes/<br>auth, functions, layout]
		Q[includes/queries.php<br>query & transaksi stok]
		C[config/database.php<br>koneksi PDO]
		P --> I
		P --> Q
		P --> C
		Q --> C
	end

	S --> P
	C -->|prepared statement| D[(MySQL<br>nyalatix)]
	P -->|simpan poster| F["uploads/posters/"]
	P -->|HTML| B
	B -->|CSS, JS, gambar| A["assets/"]
```

### 2.3 Struktur Folder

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
└── src/                         Kode aplikasi (document root)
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
    └── uploads/posters/         Poster hasil upload admin (.htaccess mematikan eksekusi skrip)
```

### 2.4 Alur Request

Setiap halaman mengikuti urutan yang sama:

1. Memuat `config/database.php`, `includes/functions.php`, `includes/auth.php`, dan (jika butuh data) `includes/queries.php`.
2. Memeriksa akses dengan `requireRole('pengunjung')` atau `requireRole('admin', '../')`. Halaman Masuk/Daftar memakai `redirectIfLoggedIn()`.
3. Jika request berupa `POST`: memvalidasi input, menjalankan query dengan prepared statement, lalu *redirect* ke halaman tujuan beserta pesan `flash()` (pola *Post/Redirect/Get*, agar form tidak terkirim dua kali saat halaman dimuat ulang). Jika validasi gagal, halaman yang sama ditampilkan lagi dengan pesan error di `$errors` dan isian sebelumnya di `$old`.
4. Jika request berupa `GET`: mengambil data lalu menampilkan HTML dengan `header.php`, `navbar.php`, dan `footer.php`.

Contoh alur pemesanan tiket:

```mermaid
sequenceDiagram
	actor P as Pengunjung
	participant B as Browser
	participant S as booking.php
	participant D as MySQL

	P->>B: Pilih kategori dan jumlah tiket
	B->>B: JavaScript menghitung total dan validasi
	B->>S: POST pesanan
	S->>S: Cek login dan validasi input
	S->>D: createBooking(): BEGIN TRANSACTION
	S->>D: SELECT stok kategori ... FOR UPDATE
	alt Stok cukup
		S->>D: Kurangi stock, INSERT bookings dan booking_items
		S->>D: UPDATE booking_code dari ID pesanan
		S->>D: COMMIT
		S-->>B: Redirect ke Pesananku, status Pending
	else Stok tidak cukup
		S->>D: ROLLBACK
		S-->>B: Tampilkan form lagi dengan pesan sisa stok
	end
```

### 2.5 Autentikasi dan Hak Akses

- Login memeriksa email dan kata sandi dengan `password_verify()`. Setelah berhasil, `session_regenerate_id()` dipanggil lalu session diisi `user_id`, `name`, dan `role`.
- `includes/auth.php` menyediakan `isLoggedIn()`, `currentRole()`, `requireLogin()`, `requireRole()`, dan `redirectIfLoggedIn()`. Tamu yang membuka halaman terbatas diarahkan ke Masuk; pengguna dengan role yang salah diarahkan ke halaman awalnya.
- Keluar (`logout.php`) mengosongkan session, menghapus cookie session, lalu membuat session baru hanya untuk pesan "Kamu sudah keluar".

| Halaman | Tamu | Pengunjung | Admin |
|---|:---:|:---:|:---:|
| Beranda, Detail acara | ✓ | ✓ | ✓ |
| Daftar, Masuk | ✓ | – | – |
| Pemesanan, Riwayat pemesanan | – | ✓ | – |
| Semua halaman `admin/` | – | – | ✓ |

### 2.6 Keamanan

| Risiko | Penanganan |
|---|---|
| SQL injection | Semua query dengan input pengguna memakai prepared statement |
| XSS | Semua output di-escape dengan `htmlspecialchars()` |
| Kata sandi bocor | Disimpan dengan `password_hash()`, tidak pernah dalam bentuk asli |
| Akses tanpa hak | Cek login dan role di awal setiap halaman terbatas |
| Penjualan melebihi kuota | Cek dan kurangi stok di dalam transaksi dengan `SELECT ... FOR UPDATE` |
| Upload berbahaya | Poster dicek tipe asli file (`finfo`, JPG/PNG) dan ukurannya (maks. 2 MB), disimpan dengan nama acak; `.htaccess` di `uploads/posters/` mematikan eksekusi skrip |
| Manipulasi harga dari browser | Total dihitung ulang di server dari harga di basis data |
| Session dicuri setelah login | `session_regenerate_id(true)` saat login dan logout |
| Info basis data bocor lewat pesan error | Error PDO tidak ditampilkan; pengguna hanya melihat pesan umum |

### 2.7 Basis Data

Lima tabel: `users`, `events`, `ticket_categories`, `bookings`, dan `booking_items`. Diagram, relasi, struktur kolom, dan aturan stok ada di [ERD](ERD.md).

## 3. Perencanaan

### 3.1 Tahapan Pengerjaan

| Tahap | Kegiatan | Hasil |
|---|---|---|
| Tahap | Kegiatan | Hasil | Status |
|---|---|---|---|
| 1. Dokumentasi | Menyusun deskripsi, arsitektur, PRD, ERD, dan desain UI | Folder `docs/` lengkap dan disepakati | Selesai |
| 2. Fondasi | Membuat struktur folder, skema basis data, koneksi, autentikasi, serta layout bersama (header, navbar, footer, tema Bootstrap) | Login/logout berjalan; semua halaman memakai layout yang sama | Selesai |
| 3. Fitur publik & katalog | Beranda, detail acara, kelola informasi acara, CRUD kategori tiket, tampilan stok | Informasi acara dan kategori tiket bisa dikelola dan ditampilkan | Selesai |
| 4. Pemesanan & status | Form pemesanan, hitung total, simpan pesanan, pengurangan stok, riwayat pemesanan, kelola status oleh admin | Alur pesan tiket sampai status Confirmed/Cancelled berjalan | Selesai |
| 5. Dashboard & pencarian | Statistik dashboard, pemesanan terbaru, pencarian dan filter | Dashboard admin dan fitur search selesai | Selesai |
| 6. Pengujian & finalisasi | Uji alur lengkap dan kasus batas (`tests/backend-test.php`), uji responsif, tangkapan layar, merapikan dokumen dan README | Aplikasi siap dikumpulkan dan didemokan | Selesai |

Tahap 3 dan 4 dapat dikerjakan bersamaan setelah tahap 2 selesai, karena keduanya hanya bergantung pada skema basis data, koneksi, dan autentikasi.

### 3.2 Ketergantungan Antarbagian

```mermaid
flowchart LR
	DOC[Dokumentasi<br>PRD, ERD] --> DB[Skema basis data]
	DB --> CONN[Koneksi & autentikasi]
	CONN --> LAYOUT[Layout bersama]
	LAYOUT --> PUB[Fitur publik & kategori tiket]
	LAYOUT --> BOOK[Pemesanan & status]
	PUB --> BOOK
	PUB --> DASH[Dashboard & pencarian]
	BOOK --> DASH
	DASH --> TEST[Pengujian & finalisasi]
```

### 3.3 Kesepakatan Teknis

Hal-hal berikut disepakati sebelum mulai menulis kode agar bagian yang dikerjakan terpisah tetap saling cocok:

- Nama tabel dan kolom mengikuti [ERD](ERD.md).
- Koneksi basis data memakai PDO dan disediakan oleh `config/database.php`.
- Isi session: `$_SESSION['user_id']`, `$_SESSION['name']`, `$_SESSION['role']`.
- Nilai role: `admin` dan `pengunjung`.
- Struktur folder mengikuti bagian 2.3.
- Semua halaman memakai `header.php`, `navbar.php`, dan `footer.php` yang sama.
- Penamaan: file dan folder memakai huruf kecil dengan tanda hubung, tabel dan kolom memakai `snake_case`.

### 3.4 Pengujian

Backend diuji dengan `tests/backend-test.php`, dijalankan dari terminal dengan PHP dari XAMPP:

- **Bagian A** menguji fungsi di `includes/queries.php` dan aturan stok pada basis data terpisah `nyalatix_test`, yang dibuat dari `database/nyalatix.sql` lalu dihapus lagi. Kasus yang diuji antara lain pesanan banyak kategori, pesanan melebihi stok (rollback), jumlah 0 atau negatif, kode pesanan unik, serta semua perpindahan status beserta efeknya ke stok.
- **Bagian B** (opsional, dengan `--http=`) menguji alur lewat web yang sedang berjalan: daftar, masuk, pembatasan akses per role, pemesanan, pencarian, keluar, dan perubahan status oleh admin. Data uji dihapus lagi di akhir.

Cara menjalankannya ada di README.

### 3.5 Risiko dan Antisipasi

| Risiko | Antisipasi |
|---|---|
| Konflik kode karena banyak orang mengubah `main` | Pull sebelum bekerja, commit kecil, koordinasi sebelum mengubah file bersama |
| Nama kolom atau session berbeda antarbagian | Kesepakatan teknis (3.3) dan ERD dijadikan acuan tunggal |
| Pekerjaan tertahan menunggu bagian lain | Kerjakan tampilan statis dan JavaScript lebih dulu; gunakan data contoh sampai bagian yang dibutuhkan selesai |
| Data stok tidak sesuai | Logika stok dipusatkan dan dijalankan dalam transaksi; diuji pada tahap 6 |
| Lingkungan lokal berbeda | Semua memakai XAMPP dan file `database/nyalatix.sql` yang sama |
