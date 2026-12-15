# Product Requirements Document (PRD)

## Website NyalaTIX

| Informasi | Detail |
|---|---|
| Status dokumen | As-built: spesifikasi yang sudah diimplementasikan di `src/` |
| Produk | Website informasi dan pemesanan tiket festival kembang api |
| Platform | Website responsif, dapat diakses melalui browser desktop maupun perangkat seluler |
| Sumber spesifikasi | README repositori, ketentuan Ujian Praktik Pemrograman Web (Project #6 Event Ticketing), dan [ERD](ERD.md) |

## 1. Ringkasan Produk

NyalaTIX adalah aplikasi web untuk mengelola informasi dan pemesanan tiket sebuah festival kembang api. Pengunjung dapat melihat detail acara, memilih kategori dan jumlah tiket, melakukan pemesanan, serta memantau status pemesanan melalui akun masing-masing. Admin mengelola informasi acara, kategori dan harga tiket, ketersediaan stok, serta status pemesanan.

Website ini merupakan aplikasi dinamis dengan backend PHP Native dan basis data MySQL. Website tidak menyediakan pembayaran online; status pemesanan dikonfirmasi secara manual oleh admin.

## 2. Latar Belakang dan Masalah

Penjualan tiket festival membutuhkan informasi acara yang jelas dan pencatatan pemesanan yang akurat. Tanpa sistem terpusat, penyelenggara sulit memantau sisa tiket per kategori, tiket dapat terjual melebihi kuota, dan pengunjung tidak memiliki cara untuk memeriksa status pesanannya. NyalaTIX menyatukan informasi acara, pemesanan, pengelolaan stok, dan status pemesanan dalam satu website.

## 3. Tujuan Produk

- Menyajikan informasi festival: deskripsi, tanggal, waktu, lokasi, dan poster.
- Memungkinkan pengunjung memesan tiket per kategori dengan total harga yang dihitung otomatis.
- Mencegah pemesanan melebihi kuota tiket setiap kategori.
- Menyediakan riwayat dan status pemesanan bagi pengunjung.
- Membantu admin memantau ketersediaan tiket, tiket terjual, dan pemesanan melalui dashboard.

## 4. Pengguna Utama

| Pengguna | Kebutuhan |
|---|---|
| Tamu (belum masuk) | Melihat informasi festival, kategori tiket, dan sisa stok; membuat akun atau masuk. |
| Pengunjung | Memesan tiket, melihat total pembayaran, memantau riwayat dan status pemesanan. |
| Admin | Memantau penjualan, mengelola informasi acara, kategori, harga, kuota, dan status pemesanan. |

## 5. Ruang Lingkup

### Termasuk

- Registrasi akun pengunjung, login, dan logout untuk admin dan pengunjung.
- Pembatasan akses halaman berdasarkan jenis akun.
- Halaman publik: Beranda dan Detail Acara.
- Pemesanan tiket untuk satu atau beberapa kategori sekaligus, dengan total harga otomatis.
- Pengelolaan stok tiket per kategori.
- Riwayat pemesanan dengan pencarian, filter status, dan detail pembayaran.
- Dashboard admin, pengelolaan informasi acara dan poster, CRUD kategori tiket, serta pengelolaan status pemesanan.

### Tidak termasuk

- Pembayaran online atau integrasi payment gateway.
- E-ticket, QR code, dan notifikasi email.
- Pengelolaan lebih dari satu acara; website mengelola satu festival.
- Batas maksimal tiket per akun, fase harga presale, dan batas waktu penjualan.
- Pembatalan pesanan oleh pengunjung; perubahan status hanya dilakukan admin.

### Struktur Website

Semua halaman kecuali Masuk dan Daftar berbagi navbar dan footer. Navbar berisi Beranda, Acara, Pesananku (khusus pengunjung) atau Dashboard admin (khusus admin), serta tombol Masuk/Daftar atau Keluar. Semua halaman admin juga berbagi tab menu admin: Dashboard, Informasi acara, Kategori tiket, dan Pemesanan. Rancangan tampilan setiap halaman ada di [Desain UI](ui.md).

- **Beranda** (`index.php`)
	- Hero festival, tanggal, dan hitung mundur menuju acara.
	- Ringkasan kategori tiket dan harga.
	- Langkah pemesanan dan ajakan memesan tiket.
- **Detail Acara** (`event.php`)
	- Poster, deskripsi, tanggal, waktu, dan lokasi acara.
	- Daftar kategori tiket dengan harga dan sisa stok.
	- Tombol menuju pemesanan.
- **Daftar dan Masuk** (`register.php`, `login.php`)
	- Form registrasi pengunjung dan form login, tanpa navbar dan footer.
	- Pengguna yang sudah masuk langsung diarahkan ke Beranda (pengunjung) atau Dashboard (admin).
- **Keluar** (`logout.php`)
	- Menghapus session lalu kembali ke Beranda.
- **Pemesanan Tiket** (`booking.php`)
	- Pilihan kategori dan jumlah tiket, total harga otomatis, ringkasan pesanan.
- **Riwayat Pemesanan** (`my-bookings.php`)
	- Daftar pesanan, pencarian, filter status, detail pesanan, dan total pembayaran.
- **Admin: Dashboard** (`admin/index.php`)
	- Tiket tersedia, tiket terjual, total pemesanan, jumlah pesanan yang menunggu konfirmasi, lima pemesanan terbaru, dan stok per kategori.
- **Admin: Informasi Acara** (`admin/event.php`)
	- Form edit informasi acara dan upload poster.
- **Admin: Kategori Tiket** (`admin/categories.php`)
	- Tabel kategori, form tambah/edit, dan hapus kategori.
- **Admin: Pemesanan** (`admin/bookings.php`)
	- Tabel seluruh pemesanan, pencarian, filter status, dan ubah status.

### User Flow Utama

Diagram berikut menggambarkan alur pengguna berdasarkan tujuan.

```mermaid
flowchart TD
	A([Pengguna membuka website]) --> B{Tujuan pengguna}

	B -->|Melihat acara| C[Beranda]
	C --> D[Detail Acara]
	D --> Z([Informasi ditemukan])

	B -->|Memesan tiket| E{Sudah masuk?}
	E -->|Belum| F[Masuk atau daftar akun]
	F --> G
	E -->|Sudah| G[Pilih kategori dan jumlah tiket]
	G --> H[Lihat total harga dan ringkasan]
	H --> I{Stok cukup?}
	I -->|Tidak| J[Tampilkan sisa stok]
	J --> G
	I -->|Ya| K[Pesanan disimpan, status Pending]
	K --> L[Riwayat Pemesanan]

	B -->|Memantau pesanan| M{Sudah masuk?}
	M -->|Belum| F2[Masuk]
	F2 --> L
	M -->|Sudah| L
	L --> N[Cari atau filter pesanan]
	N --> O[Lihat detail dan total pembayaran]
	O --> Y([Status pesanan diketahui])

	B -->|Mengelola festival| P[Masuk sebagai admin]
	P --> Q[Dashboard admin]
	Q --> R{Tugas admin}
	R -->|Informasi acara| S[Edit informasi dan poster]
	R -->|Kategori tiket| T[Tambah, edit, atau hapus kategori]
	R -->|Pemesanan| U[Cari pesanan]
	U --> V{Ubah status}
	V -->|Confirmed| W([Pesanan terkonfirmasi])
	V -->|Cancelled| X([Pesanan dibatalkan, stok dikembalikan])
```

**Batas alur:** Pesanan baru selalu berstatus Pending. Website tidak memproses pembayaran; admin mengubah status menjadi Confirmed atau Cancelled secara manual.

## 6. Kebutuhan Fungsional dan Kriteria Penerimaan

### 6.1 Login dan Logout

- **FR-01:** Tamu dapat membuat akun pengunjung dengan nama, email, kata sandi, dan konfirmasi kata sandi.
- **FR-02:** Admin dan pengunjung dapat masuk menggunakan email dan kata sandi; data pengguna disimpan dalam session.
- **FR-03:** Halaman admin hanya dapat diakses admin; halaman pemesanan dan riwayat hanya dapat diakses pengunjung yang sudah masuk.
- **FR-04:** Pengguna dapat keluar dari akun; session dihapus dan pengguna diarahkan ke Beranda.
- **Kriteria penerimaan:** Email harus unik dan kata sandi minimal 8 karakter. Kata sandi disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`. Pesan login gagal tidak membedakan email salah dan kata sandi salah. Tamu yang membuka halaman terbatas diarahkan ke halaman masuk.

### 6.2 Dashboard Admin

- **FR-05:** Dashboard menampilkan jumlah tiket tersedia, jumlah tiket terjual, total pemesanan, dan jumlah pesanan yang menunggu konfirmasi.
- **FR-06:** Dashboard menampilkan lima pemesanan terbaru beserta kode, pemesan, rincian tiket, total, dan status, serta sisa stok setiap kategori.
- **Kriteria penerimaan:** Tiket tersedia sama dengan jumlah stok seluruh kategori; tiket terjual sama dengan kuota dikurangi stok. Angka berubah setelah ada pemesanan baru atau perubahan status.

### 6.3 Informasi Acara

- **FR-07:** Admin dapat mengubah nama, deskripsi, tanggal, jam mulai, jam selesai, dan lokasi acara.
- **FR-08:** Admin dapat mengunggah dan mengganti poster festival.
- **Kriteria penerimaan:** Semua kolom wajib divalidasi di sisi klien dan server. Poster hanya menerima JPG atau PNG dengan ukuran maksimal 2 MB; poster lama dihapus setelah diganti. Perubahan langsung tampil di Beranda dan Detail Acara.

### 6.4 Kategori Tiket

- **FR-09:** Website menyediakan beberapa kategori tiket, seperti Regular, VIP, dan Premium.
- **FR-10:** Admin dapat menambah, mengedit, dan menghapus kategori beserta harga dan kuotanya.
- **Kriteria penerimaan:** Nama kategori unik, harga lebih dari 0, dan kuota minimal 1. Kuota tidak dapat diturunkan di bawah jumlah tiket yang sudah terjual. Penghapusan memerlukan konfirmasi dan ditolak jika kategori sudah pernah dipesan.

### 6.5 Pemesanan Tiket

- **FR-11:** Pengunjung dapat memilih satu atau beberapa kategori tiket dan menentukan jumlahnya.
- **FR-12:** Total harga dihitung otomatis saat jumlah tiket berubah, lalu ditampilkan dalam ringkasan sebelum pesanan dikirim.
- **FR-13:** Pesanan disimpan ke basis data dengan kode pesanan unik berformat `NTX-YYYYMMDD-0001` (nomor urut dari ID pesanan) dan status Pending.
- **Kriteria penerimaan:** Jumlah tiket tidak dapat kurang dari 0 atau melebihi stok. Pesanan tanpa tiket tidak dapat dikirim. Server menghitung ulang total dari harga di basis data, bukan dari nilai yang dikirim browser.

### 6.6 Stok Tiket

- **FR-14:** Website menampilkan jumlah tiket tersedia untuk setiap kategori.
- **FR-15:** Stok berkurang setelah pemesanan berhasil dan bertambah kembali saat pesanan dibatalkan.
- **FR-16:** Website mencegah pemesanan melebihi kuota yang tersedia.
- **Kriteria penerimaan:** Pengecekan dan pengurangan stok berjalan dalam satu transaksi; jika stok salah satu kategori tidak cukup, seluruh pesanan ditolak dan tidak ada data tersimpan. Kategori dengan stok 0 ditandai "Habis" dan tidak dapat dipilih.

### 6.7 Status Pemesanan

- **FR-17:** Pengunjung dapat melihat riwayat pemesanannya sendiri.
- **FR-18:** Pengunjung dapat mencari pesanan berdasarkan kode atau kategori dan menyaring berdasarkan status.
- **FR-19:** Detail pesanan menampilkan rincian tiket per kategori, subtotal, dan total pembayaran.
- **FR-20:** Admin dapat melihat, mencari (kode, nama, atau email pemesan), dan mengubah status pemesanan menjadi Pending, Confirmed, atau Cancelled.
- **Kriteria penerimaan:** Pengunjung tidak dapat melihat pesanan milik akun lain. Status ditampilkan dengan penanda warna yang konsisten: Pending (kuning), Confirmed (hijau), Cancelled (merah). Mengaktifkan kembali pesanan Cancelled hanya berhasil jika stok masih cukup.

## 7. Kebutuhan Nonfungsional

- **NFR-01 Responsif:** Tata letak menggunakan grid Bootstrap 5 dan menyesuaikan layar desktop, tablet, dan seluler.
- **NFR-02 Validasi:** Semua form divalidasi dengan JavaScript sebelum dikirim dan divalidasi ulang di PHP.
- **NFR-03 Keamanan data:** Semua query yang menggunakan input pengguna memakai prepared statement PDO. Semua data yang ditampilkan di-escape dengan `htmlspecialchars()`. Pesan error basis data tidak ditampilkan ke pengguna.
- **NFR-04 Autentikasi:** Session digunakan untuk login; setiap halaman admin memeriksa role pengguna.
- **NFR-05 Konsistensi data:** Pemesanan dan perubahan status yang memengaruhi stok dijalankan dalam transaksi basis data.
- **NFR-06 Upload aman:** Poster divalidasi tipe dan ukurannya, disimpan dengan nama acak, dan folder upload tidak menjalankan skrip.
- **NFR-07 Aksesibilitas dasar:** Form memiliki label, gambar memiliki teks alternatif, dan kontrol interaktif memiliki status fokus yang terlihat.
- **NFR-08 Teknologi:** HTML, CSS, Bootstrap 5, JavaScript, PHP Native tanpa framework, dan MySQL.

## 8. Data dan Batasan

- Data disimpan dalam lima tabel MySQL: `users`, `events`, `ticket_categories`, `bookings`, dan `booking_items`. Struktur lengkap ada di [ERD](ERD.md).
- Harga tiket dicatat pada setiap rincian pesanan, sehingga perubahan harga oleh admin tidak mengubah riwayat pesanan lama.
- Website mengelola satu acara; tabel `events` disiapkan untuk menyimpan informasinya.
- Tidak ada pembayaran di dalam website; pengunjung dan admin perlu menyepakati proses pembayaran di luar sistem.
- Akun admin dibuat melalui data awal (seeder), bukan melalui form registrasi.

## 9. Indikator Keberhasilan

Keberhasilan dinilai berdasarkan perilaku yang dapat diverifikasi berikut:

- Alur lengkap berjalan: daftar → pesan tiket → admin mengonfirmasi → status berubah di riwayat → stok dan dashboard sesuai.
- Pemesanan melebihi stok, pemesanan tanpa tiket, dan form kosong ditolak dengan pesan yang jelas.
- Pengunjung tidak dapat membuka halaman admin maupun pesanan milik akun lain.
- Pencarian dan filter pada riwayat pemesanan dan halaman pemesanan admin menampilkan hasil serta status kosong yang sesuai.
- Upload file selain JPG/PNG atau lebih dari 2 MB ditolak.
- Seluruh ketentuan teknis ujian terpenuhi: minimal 5 tabel, CRUD, login/logout dengan session, pencarian, dashboard admin, responsif, data dalam tabel/card, `password_hash`/`password_verify`, dan prepared statement.
