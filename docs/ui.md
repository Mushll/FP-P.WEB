# Desain UI

## Website NyalaTIX

| Informasi | Detail |
|---|---|
| Status dokumen | As-built: mendokumentasikan tampilan yang sudah diimplementasikan di `src/` |
| Produk | Website informasi dan pemesanan tiket festival kembang api |
| Platform | Website responsif, dapat diakses melalui browser desktop maupun perangkat seluler |
| Sumber spesifikasi | `src/assets/css/style.css`, file halaman di `src/` dan `src/admin/`, [PRD](PRD.md) |

## 1. Konsep Desain

Tema NyalaTIX adalah **langit malam festival kembang api**. Latar gelap biru-ungu dengan titik bintang tipis menjadi "langit", sementara warna kembang api (merah muda, biru, ungu, emas) dipakai hemat sebagai aksen: tombol utama, harga, status, dan ilustrasi letupan.

Prinsip yang dipakai:

- **Gelap dan tenang, aksen secukupnya.** Satu warna aksi utama (merah muda) supaya tombol penting selalu mudah ditemukan.
- **Informasi acara dulu.** Tanggal, waktu, lokasi, dan sisa tiket selalu terlihat sebelum pengguna memesan.
- **Status yang konsisten.** Pending, Confirmed, dan Cancelled punya warna yang sama di semua halaman.
- **Bootstrap 5.3 sebagai dasar.** Grid, form, tabel, navbar, dan alert memakai Bootstrap dengan tema `data-bs-theme="dark"`. Warna dan bentuknya diatur ulang lewat variabel CSS di `style.css`.

## 2. Warna

Semua warna didefinisikan sebagai variabel CSS di bagian `:root` file `style.css`.

### 2.1 Latar dan Teks

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `--nt-bg` | `#0a0a18` | Latar halaman |
| `--nt-bg-2` | `#0f0e24` | Latar footer, panel login, isian form |
| `--nt-surface` | `#15132e` | Kartu, tiket, kotak hitung mundur |
| `--nt-surface-2` | `#1c1a3d` | Hover tombol sekunder |
| `--nt-line` | `#2c2957` | Garis tepi kartu, tabel, form, navbar |
| `--nt-text` | `#eceaff` | Teks utama |
| `--nt-muted` | `#a3a1c9` | Teks pendukung, label, keterangan |

### 2.2 Aksen

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `--nt-pink` | `#ff4f8b` | Tombol utama, logo "TIX", garis menu aktif, letupan kembang api |
| `--nt-blue` | `#46c8f5` | Tautan, garis fokus keyboard, letupan kembang api |
| `--nt-violet` | `#9a63f2` | Hover kartu tiket & tombol sekunder, letupan kembang api |
| `--nt-gold` | `#ffc65a` | Harga tiket, ikon logo, status **Pending** |
| `--nt-green` | `#4fd8a0` | Status **Confirmed** |
| `--nt-red` | `#ff6b6b` | Status **Cancelled**, tombol hapus, stok menipis |

### 2.3 Kontras

Kontras dihitung dengan rumus WCAG 2.x. Semua pasangan teks utama lolos level AA (minimal 4,5 : 1).

| Pasangan | Rasio |
|---|---|
| Teks utama di latar | 16,6 : 1 |
| Teks pendukung di latar | 7,9 : 1 |
| Teks pendukung di kartu | 7,3 : 1 |
| Teks tombol utama (`#1a0711`) di merah muda | 6,2 : 1 |
| Tautan biru di latar | 10,1 : 1 |
| Harga emas di kartu | 11,6 : 1 |
| Hijau / merah status di latar | 10,9 : 1 / 7,1 : 1 |
| Ungu di latar | 5,1 : 1 (hanya untuk garis dan hover, bukan teks) |

## 3. Tipografi

| Peran | Font | Ketebalan | Contoh pemakaian |
|---|---|---|---|
| Judul (display) | **Sora** | 600–800 | Judul halaman, nama tiket, harga, logo |
| Teks (body) | **DM Sans** | 400, 500, 700 | Paragraf, form, tabel, tombol |

Kedua font dimuat dari Google Fonts di `includes/header.php`, dengan cadangan `system-ui`.

Ukuran judul memakai `clamp()` supaya mengecil otomatis di layar kecil:

| Elemen | Ukuran |
|---|---|
| Judul hero Beranda | `clamp(2.2rem, 5.6vw, 4rem)`, tebal 800 |
| Judul panel Masuk/Daftar | `clamp(1.9rem, 3.6vw, 2.9rem)` |
| Judul Detail Acara | `clamp(1.8rem, 4vw, 2.7rem)` |
| Judul halaman lain | `clamp(1.6rem, 3.2vw, 2.2rem)` |
| Judul bagian | `clamp(1.3rem, 2.6vw, 1.7rem)` |
| Teks | 1rem, tinggi baris 1,6, lebar paragraf maksimal 68 karakter |

## 4. Komponen

| Komponen | Tampilan | Lokasi |
|---|---|---|
| Navbar | Menempel di atas, latar gelap transparan dengan blur. Menu aktif bergaris bawah merah muda. Di layar kecil menjadi menu lipat | `includes/navbar.php` |
| Logo | Ikon percikan emas + tulisan "Nyala**TIX**" (TIX merah muda) | navbar, panel login |
| Tombol utama | Merah muda, teks gelap, sudut 10px | `.btn-primary` |
| Tombol sekunder | Transparan bergaris, hover ungu | `.btn-ghost` |
| Tombol hapus | Transparan, teks dan garis merah | `.btn-danger-ghost` |
| Kartu | Latar `surface`, garis tipis, sudut 14px | `.nt-card` |
| Tiket sobek | Kartu dua bagian dengan lubang setengah lingkaran di tengah. Kiri: nama, harga, bar stok. Kanan (sobekan): sisa tiket atau label **Habis** | `includes/ticket-list.php` |
| Bar stok | Bar horizontal sisa tiket. Berubah merah saat sisa ≤ 20% kuota | `.stock-bar` |
| Hitung mundur | Empat kotak (hari, jam, menit, detik), diperbarui tiap detik oleh JavaScript | Beranda |
| Badge status | Pil bergaris dengan latar transparan: kuning Pending, hijau Confirmed, merah Cancelled | `status_badge()` |
| Stepper jumlah | Tombol − / angka / + per kategori, dibatasi 0 sampai sisa stok | Pemesanan |
| Ringkasan pesanan | Kartu berisi daftar tiket terpilih, subtotal, dan total yang dihitung otomatis | Pemesanan |
| Filter & pencarian | Baris berisi kolom cari, pilihan status (langsung terkirim saat diganti), tombol Cari dan Reset | Pesananku, admin Pemesanan |
| Kartu pesanan | Bisa dibuka-tutup (`<details>`) untuk melihat rincian per kategori | Pesananku |
| Tab admin | Menu tab di semua halaman admin: Dashboard, Informasi acara, Kategori tiket, Pemesanan | `includes/admin-tabs.php` |
| Kartu statistik | Empat angka di dashboard. Kartu "Menunggu konfirmasi" diberi aksen saat ada pesanan Pending | admin Dashboard |
| Pesan (flash) | Alert Bootstrap satu kali setelah redirect: sukses, gagal, peringatan, info | `includes/flash.php` |
| Status kosong | Kotak bergaris putus-putus dengan judul, penjelasan, dan tombol lanjutan | semua daftar |

## 5. Tata Letak dan Responsif

Semua halaman memakai `.container` Bootstrap. Halaman dua kolom memakai CSS grid dan berubah menjadi satu kolom di layar kecil.

| Lebar layar | Perubahan |
|---|---|
| ≥ 992px (desktop) | Hero dua kolom (teks + ilustrasi), Detail Acara dua kolom (poster + info), Pemesanan dua kolom (daftar + ringkasan menempel), admin dua kolom |
| < 992px (tablet & ponsel) | Semua grid menjadi satu kolom, ilustrasi hero disembunyikan, ringkasan pesanan tidak menempel lagi, panel kiri halaman Masuk/Daftar dipersingkat |
| < 576px (ponsel kecil) | Baris pemesanan dan kartu pesanan ditumpuk vertikal, sobekan tiket dipersempit, form ubah status turun ke baris baru |

Tabel dibungkus `.table-responsive` sehingga bisa digeser ke samping di layar sempit.

## 6. Gerak dan Aksesibilitas

- **Letupan kembang api.** Tiga letupan SVG (merah muda, biru, ungu) muncul bergantian sekali saat halaman dibuka: garis memanjang dari tengah, lalu titik percikan muncul. Dipakai di hero Beranda dan panel Masuk/Daftar (`includes/fireworks.php`).
- **Reduced motion.** Jika perangkat mengaktifkan `prefers-reduced-motion`, animasi dan transisi dimatikan dan letupan langsung tampil utuh.
- **Keyboard.** Tautan "Lewati ke konten" di awal halaman, garis fokus biru 3px pada semua kontrol, dan konfirmasi sebelum menghapus kategori.
- **Pembaca layar.** Semua kolom form punya label, tombol stepper dan bar stok punya `aria-label`, menu aktif memakai `aria-current="page"`, dan tabel punya judul kolom (`scope="col"`).
- **Validasi.** Kesalahan ditampilkan di bawah kolomnya (`.invalid-feedback`), baik dari JavaScript maupun dari server.

## 7. Wireframe

Wireframe berikut menggambarkan tata letak desktop setiap halaman sesuai implementasi. Di layar kecil, kolom-kolomnya ditumpuk dari atas ke bawah (lihat bagian 5).

### 7.1 Navbar (semua halaman kecuali Masuk/Daftar)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ ✳ NyalaTIX   Beranda  Acara  [Pesananku | Dashboard admin]               │
│                                     tamu: [Masuk] [Daftar]               │
│                                     login: Halo, <nama>  [Keluar]        │
└──────────────────────────────────────────────────────────────────────────┘
  Pesananku hanya untuk pengunjung, Dashboard admin hanya untuk admin.
```

### 7.2 Beranda (`index.php`)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ NAVBAR                                                                   │
├──────────────────────────────────────────────────────────────────────────┤
│ [pesan flash]                                                            │
│ ┌──────────────────────────────────────┐  ┌────────────────────────────┐ │
│ │ NAMA FESTIVAL (judul besar)          │  │                            │ │
│ │ Deskripsi singkat (maks. 190 huruf)  │  │   ✺        ✺               │ │
│ │                                      │  │       ✺                    │ │
│ │ Tanggal      Waktu        Lokasi     │  │  ilustrasi letupan         │ │
│ │ 31 Des 2026  19.00–23.59  ...        │  │  (hilang di layar kecil)   │ │
│ │                                      │  │                            │ │
│ │ ┌────┐ ┌────┐ ┌────┐ ┌────┐          │  └────────────────────────────┘ │
│ │ │ 15 │ │ 04 │ │ 32 │ │ 10 │          │                                 │
│ │ │hari│ │jam │ │mnt │ │dtk │          │                                 │
│ │ └────┘ └────┘ └────┘ └────┘          │                                 │
│ │ [Pesan tiket]  [Lihat detail acara]  │  (admin: [Buka dashboard admin])│
│ └──────────────────────────────────────┘                                 │
├──────────────────────────────────────────────────────────────────────────┤
│ Pilih tiketmu                                                            │
│ ┌──────────────────────┬──────┐ ┌──────────────────────┬──────┐ ┌───...  │
│ │ Regular              │ 500  │ │ Premium              │ 180  │ │ VIP    │
│ │ Rp 150.000 / tiket   │tiket │ │ Rp 300.000 / tiket   │tiket │ │        │
│ │                      │sisa  │ │                      │sisa  │ │        │
│ └──────────────────────┴──────┘ └──────────────────────┴──────┘ └───...  │
├──────────────────────────────────────────────────────────────────────────┤
│ Cara memesan                                                             │
│ 1 Masuk atau daftar · 2 Pilih kategori · 3 Kirim pesanan · 4 Pantau      │
├──────────────────────────────────────────────────────────────────────────┤
│ FOOTER  NyalaTIX · EAS Pemrograman Web (B) 2026, Kelompok 15             │
└──────────────────────────────────────────────────────────────────────────┘
```

### 7.3 Detail Acara (`event.php`)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ NAVBAR                                                                   │
├──────────────────────────────────────────────────────────────────────────┤
│ ┌──────────────────┐   NAMA FESTIVAL                                     │
│ │                  │   Tanggal        Waktu            Lokasi            │
│ │                  │                                                     │
│ │   POSTER         │   Deskripsi lengkap acara ...                       │
│ │   (atau "Poster  │                                                     │
│ │   belum          │   Kategori tiket                                    │
│ │   diunggah")     │   ┌───────────────────────┬──────┐                  │
│ │                  │   │ Regular  Rp 150.000   │ 500  │                  │
│ └──────────────────┘   │ ▓▓▓▓▓▓▓▓▓▓▓░ bar stok │tiket │                  │
│                        │ 500 dari 500 tersisa  │sisa  │                  │
│                        └───────────────────────┴──────┘  (dst.)          │
│                                                                          │
│                        [Pesan tiket]  "Kamu perlu masuk dulu..." (tamu)  │
│                        semua habis: [Semua tiket habis] (nonaktif)       │
│                        admin: [Ubah informasi acara]                     │
├──────────────────────────────────────────────────────────────────────────┤
│ FOOTER                                                                   │
└──────────────────────────────────────────────────────────────────────────┘
```

### 7.4 Masuk dan Daftar (`login.php`, `register.php`)

Halaman ini tidak memakai navbar dan footer.

```text
┌───────────────────────────────────┬──────────────────────────────────────┐
│ ✳ NyalaTIX                        │                                      │
│                                   │   Masuk ke akunmu                    │
│ Satu tiket untuk satu malam       │   Pakai email dan kata sandi ...     │
│ penuh cahaya.                     │   [pesan flash / error]              │
│ Masuk untuk memesan tiket ...     │                                      │
│                                   │   Email                              │
│        ✺                          │   [ nama@email.com              ]    │
│   ✺          ✺                    │   Kata sandi                         │
│   ilustrasi letupan               │   [ ••••••••          ][Tampilkan]   │
│                                   │                                      │
│                                   │   [            Masuk             ]   │
│                                   │   Belum punya akun? Daftar sekarang  │
└───────────────────────────────────┴──────────────────────────────────────┘
  Daftar: kolom Nama lengkap, Email, Kata sandi (min. 8), Ulangi kata sandi.
  Layar kecil: panel kiri hanya logo + judul, form di bawahnya.
```

### 7.5 Pemesanan Tiket (`booking.php`)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ NAVBAR                                                                   │
├──────────────────────────────────────────────────────────────────────────┤
│ Pesan tiket                                                              │
│ Nama festival, 31 Desember 2026                                          │
│ [pesan error, misalnya "Stok kategori VIP tidak mencukupi"]              │
│ ┌─────────────────────────────────────────────┐ ┌──────────────────────┐ │
│ │ Regular                       [ − ] 2 [ + ] │ │ Ringkasan pesanan    │ │
│ │ Rp 150.000 / tiket                          │ │ Regular × 2  300.000 │ │
│ │ Sisa 500 tiket                              │ │ VIP × 1      650.000 │ │
│ ├─────────────────────────────────────────────┤ │ ──────────────────── │ │
│ │ Premium                       [ − ] 0 [ + ] │ │ Total   Rp 950.000   │ │
│ │ Rp 300.000 / tiket                          │ │                      │ │
│ │ Sisa 180 tiket                              │ │ [  Kirim pesanan  ]  │ │
│ ├─────────────────────────────────────────────┤ │ Pesanan baru         │ │
│ │ VIP  (Habis: baris redup, stepper mati)     │ │ berstatus Pending... │ │
│ └─────────────────────────────────────────────┘ └──────────────────────┘ │
├──────────────────────────────────────────────────────────────────────────┤
│ FOOTER                                                                   │
└──────────────────────────────────────────────────────────────────────────┘
  Tombol Kirim pesanan nonaktif selama belum ada tiket dipilih.
```

### 7.6 Pesananku (`my-bookings.php`)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ NAVBAR                                                                   │
├──────────────────────────────────────────────────────────────────────────┤
│ Pesananku                                          [Pesan tiket lagi]    │
│ Status pesanan diperbarui oleh admin ...                                 │
│ ┌──────────────────────────────────────────────────────────────────────┐ │
│ │ Cari pesanan [ Kode pesanan atau kategori ]  Status [Semua ▾] [Cari] │ │
│ └──────────────────────────────────────────────────────────────────────┘ │
│ ┌──────────────────────────────────────────────────────────────────────┐ │
│ │ ▸ NTX-20261216-0001                        (Pending)    Rp 950.000   │ │
│ │   16 Desember 2026, 14.05, 3 tiket                                   │ │
│ ├──────────────────────────────────────────────────────────────────────┤ │
│ │ ▾ NTX-20261215-0007                        (Confirmed)  Rp 300.000   │ │
│ │   ┌──────────┬────────┬───────────┬────────────┐                     │ │
│ │   │ Kategori │ Jumlah │ Harga     │ Subtotal   │                     │ │
│ │   │ Regular  │ 2      │ 150.000   │ 300.000    │                     │ │
│ │   │ Total pembayaran              │ 300.000    │                     │ │
│ │   └──────────┴────────┴───────────┴────────────┘                     │ │
│ └──────────────────────────────────────────────────────────────────────┘ │
├──────────────────────────────────────────────────────────────────────────┤
│ FOOTER                                                                   │
└──────────────────────────────────────────────────────────────────────────┘
  Belum ada pesanan / tidak ada hasil: kotak status kosong + tombol lanjutan.
```

### 7.7 Admin: Dashboard (`admin/index.php`)

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ NAVBAR                                                                   │
├──────────────────────────────────────────────────────────────────────────┤
│ Dashboard                                                                │
│ Nama festival                                                            │
│ [Dashboard] [Informasi acara] [Kategori tiket] [Pemesanan]   ← tab admin │
│ ┌────────────┐ ┌────────────┐ ┌────────────┐ ┌────────────────────┐      │
│ │ Tiket      │ │ Tiket      │ │ Total      │ │ Menunggu           │      │
│ │ tersedia   │ │ terjual    │ │ pemesanan  │ │ konfirmasi (aksen) │      │
│ │ 747        │ │ 3          │ │ 1          │ │ 1                  │      │
│ └────────────┘ └────────────┘ └────────────┘ └────────────────────┘      │
│ ┌──────────────────────────────────────────┐ ┌─────────────────────────┐ │
│ │ Pemesanan terbaru           Lihat semua  │ │ Stok per kategori       │ │
│ │ Kode │ Pemesan │ Tiket │ Total │ Status  │ │ Regular       498 / 500 │ │
│ │ NTX- │ ...     │ chip  │ ...   │ (badge) │ │ ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓░   │ │
│ │ (5 pesanan terakhir)                     │ │ Premium ... VIP ...     │ │
│ └──────────────────────────────────────────┘ └─────────────────────────┘ │
└──────────────────────────────────────────────────────────────────────────┘
```

### 7.8 Admin: Informasi Acara (`admin/event.php`)

```text
│ Informasi acara                                                          │
│ [tab admin]                                                              │
│ ┌──────────────────────────────────────────┐ ┌─────────────────────────┐ │
│ │ Nama acara   [                        ]  │ │ Poster festival         │ │
│ │ Deskripsi    [                        ]  │ │ ┌─────────────────────┐ │ │
│ │              [                        ]  │ │ │  pratinjau poster   │ │ │
│ │ Tanggal [    ] Jam mulai [  ] Selesai [ ]│ │ └─────────────────────┘ │ │
│ │ Lokasi       [                        ]  │ │ Ganti poster [Pilih...] │ │
│ │                                          │ │ JPG/PNG, maks. 2 MB     │ │
│ │ [Simpan perubahan]                       │ │                         │ │
│ └──────────────────────────────────────────┘ └─────────────────────────┘ │
  Pratinjau poster berganti langsung setelah file dipilih.
```

### 7.9 Admin: Kategori Tiket (`admin/categories.php`)

```text
│ Kategori tiket                                                           │
│ [tab admin]                                                              │
│ ┌──────────────────────────────────────────┐ ┌─────────────────────────┐ │
│ │ Kategori │ Harga │ Kuota │ Terjual │ Sisa│ │ Tambah kategori         │ │
│ │ Regular  │150.000│  500  │    2    │ 498 │ │ (Edit kategori)         │ │
│ │          │       │       │ [Edit][Hapus] │ │ Nama   [ Regular     ]  │ │
│ │ Premium  │ ...                           │ │ Harga  [             ]  │ │
│ │ VIP      │ ...                           │ │ Kuota  [             ]  │ │
│ └──────────────────────────────────────────┘ │ [Tambah kategori]       │ │
│                                              │ ([Simpan] [Batal])      │ │
│                                              └─────────────────────────┘ │
  Hapus memunculkan dialog konfirmasi. Edit mengisi form di kanan.
```

### 7.10 Admin: Pemesanan (`admin/bookings.php`)

```text
│ Pemesanan                                                                │
│ [tab admin]                                                              │
│ Cari pemesanan [ Kode, nama, atau email pemesan ] Status [Semua ▾][Cari] │
│ ┌──────────────────────────────────────────────────────────────────────┐ │
│ │ Kode         │ Pemesan        │ Tiket       │ Total   │ Status │ Ubah│ │
│ │ NTX-...-0001 │ Nama           │ Regular × 2 │ 950.000 │(badge) │[▾]  │ │
│ │ 16 Des, 14.05│ email          │ VIP × 1     │         │        │[Sim-│ │
│ │              │                │             │         │        │ pan]│ │
│ └──────────────────────────────────────────────────────────────────────┘ │
  Ubah status: pilih Pending / Confirmed / Cancelled lalu Simpan.
  Cancelled mengembalikan stok; mengaktifkan lagi hanya berhasil jika stok cukup.
```

## 8. Mockup

### 8.1 Tangkapan Layar Hasil Implementasi

Tangkapan layar diambil dari website yang berjalan di lokal (PHP 8.2, MariaDB 10.4) dengan data demo: 4 akun pengunjung, 5 pesanan (Pending, Confirmed, dan Cancelled), serta contoh poster. Ukuran desktop 1440px dan ponsel 390px; file disimpan di folder `docs/img/`.

| Halaman | File |
|---|---|
| Beranda | ![Beranda](img/beranda.png) |
| Detail Acara | ![Detail Acara](img/detail-acara.png) |
| Masuk | ![Masuk](img/login.png) |
| Pemesanan Tiket | ![Pemesanan Tiket](img/pemesanan.png) |
| Pesananku | ![Pesananku](img/pesananku.png) |
| Admin: Dashboard | ![Admin: Dashboard](img/admin-dashboard.png) |
| Admin: Informasi Acara | ![Admin: Informasi Acara](img/admin-acara.png) |
| Admin: Kategori Tiket | ![Admin: Kategori Tiket](img/admin-kategori.png) |
| Admin: Pemesanan | ![Admin: Pemesanan](img/admin-pemesanan.png) |
| Tampilan ponsel (Beranda) | ![Tampilan ponsel](img/mobile-beranda.png) |