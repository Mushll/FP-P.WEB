# Entity Relationship Diagram (ERD)

## Website NyalaTIX

| Informasi | Detail |
|---|---|
| Status dokumen | As-built: sesuai `database/nyalatix.sql` |
| Produk | Website informasi dan pemesanan tiket festival kembang api |
| Basis data | `nyalatix` · MySQL (InnoDB, utf8mb4) · 5 tabel |
| Sumber spesifikasi | README repositori, [PRD](PRD.md), dan [Deskripsi & Arsitektur](desc.md) |

## 1. Daftar Tabel

| Tabel | Isi |
|---|---|
| `users` | Akun admin & pengunjung |
| `events` | Informasi festival + poster |
| `ticket_categories` | Kategori tiket, harga, kuota, stok |
| `bookings` | Data pemesanan & status |
| `booking_items` | Rincian tiket per pemesanan |

## 2. Diagram ERD

```mermaid
erDiagram
    users ||--o{ bookings : "membuat"
    events ||--o{ ticket_categories : "memiliki"
    bookings ||--|{ booking_items : "berisi"
    ticket_categories ||--o{ booking_items : "dipesan pada"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password "hasil password_hash"
        enum role "admin | pengunjung"
        timestamp created_at
    }

    events {
        int id PK
        varchar name
        text description
        date event_date
        time start_time
        time end_time
        varchar location
        varchar poster "nama file poster"
        timestamp updated_at
    }

    ticket_categories {
        int id PK
        int event_id FK
        varchar name "Regular | VIP | Premium"
        int price
        int quota "kuota total"
        int stock "sisa tiket"
        timestamp created_at
    }

    bookings {
        int id PK
        varchar booking_code UK
        int user_id FK
        int total_price
        enum status "Pending | Confirmed | Cancelled"
        timestamp created_at
        timestamp updated_at
    }

    booking_items {
        int id PK
        int booking_id FK
        int category_id FK
        int quantity
        int price "harga saat dipesan"
        int subtotal
    }
```

## 3. Relasi

| Relasi | Kardinalitas | Arti |
|---|---|---|
| `users` → `bookings` | 1 : N | Satu pengunjung bisa punya banyak pemesanan |
| `events` → `ticket_categories` | 1 : N | Satu acara punya beberapa kategori tiket |
| `bookings` → `booking_items` | 1 : N (minimal 1) | Satu pemesanan berisi satu atau lebih kategori, misalnya VIP ×2 + Regular ×1 |
| `ticket_categories` → `booking_items` | 1 : N | Satu kategori bisa dipesan di banyak pemesanan |

## 4. Struktur Tabel

### 4.1 `users`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `name` | VARCHAR(100) | NOT NULL | Nama lengkap |
| `email` | VARCHAR(150) | NOT NULL, UNIQUE | Dipakai untuk login |
| `password` | VARCHAR(255) | NOT NULL | Hasil `password_hash()`, dicek dengan `password_verify()` |
| `role` | ENUM('admin','pengunjung') | NOT NULL, DEFAULT 'pengunjung' | Membatasi akses fitur |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | |

### 4.2 `events`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `name` | VARCHAR(150) | NOT NULL | Nama festival |
| `description` | TEXT | NOT NULL | Deskripsi acara |
| `event_date` | DATE | NOT NULL | Tanggal acara |
| `start_time` | TIME | NOT NULL | Jam mulai |
| `end_time` | TIME | NOT NULL | Jam selesai |
| `location` | VARCHAR(255) | NOT NULL | Venue & alamat |
| `poster` | VARCHAR(255) | NULL | Nama file acak di folder `src/uploads/posters/` |
| `updated_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

### 4.3 `ticket_categories`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `event_id` | INT UNSIGNED | FK → `events.id`, ON DELETE CASCADE | |
| `name` | VARCHAR(50) | NOT NULL, UNIQUE (`event_id`, `name`) | Regular, VIP, Premium, … |
| `price` | INT UNSIGNED | NOT NULL | Harga dalam rupiah |
| `quota` | INT UNSIGNED | NOT NULL | Kuota total kategori |
| `stock` | INT UNSIGNED | NOT NULL | Sisa tiket. Awalnya = `quota` |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | |

### 4.4 `bookings`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `booking_code` | VARCHAR(20) | NOT NULL, UNIQUE | Format `NTX-YYYYMMDD-0001`, nomor urut dari `id` |
| `user_id` | INT UNSIGNED | FK → `users.id` | Pengunjung yang memesan. Akun yang punya pesanan tidak bisa dihapus |
| `total_price` | INT UNSIGNED | NOT NULL | Jumlah semua `subtotal` |
| `status` | ENUM('Pending','Confirmed','Cancelled') | NOT NULL, DEFAULT 'Pending' | Diubah oleh admin |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pesan |
| `updated_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Waktu status terakhir diubah |

### 4.5 `booking_items`

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `booking_id` | INT UNSIGNED | FK → `bookings.id`, ON DELETE CASCADE | |
| `category_id` | INT UNSIGNED | FK → `ticket_categories.id` | Kategori tidak bisa dihapus kalau sudah dipesan |
| `quantity` | INT UNSIGNED | NOT NULL | Jumlah tiket, minimal 1 (dijaga di `createBooking()`) |
| `price` | INT UNSIGNED | NOT NULL | Harga per tiket saat dipesan, agar riwayat tidak berubah kalau admin mengubah harga |
| `subtotal` | INT UNSIGNED | NOT NULL | `quantity × price` |

## 5. Aturan Stok

| Aturan | Cara kerja | Kode |
|---|---|---|
| Pesan tiket | Dalam satu transaksi, setiap kategori dikunci dengan `SELECT ... FOR UPDATE`, dicek `quantity <= stock`, lalu `stock` dikurangi dan `bookings` + `booking_items` disimpan. Kalau satu kategori kurang, seluruh pesanan dibatalkan (rollback) | `createBooking()`, `reduceStock()` di `src/includes/queries.php` |
| Status jadi Cancelled | `stock` dikembalikan sebanyak `quantity` | `updateBookingStatus()` |
| Cancelled diaktifkan lagi | `stock` dicek dan dikurangi lagi. Kalau tidak cukup, perubahan status ditolak | `updateBookingStatus()` |
| Tiket terjual (dashboard) | `quota − stock` | `getEvents()`, `src/admin/index.php` |
| Admin edit kuota | `stock` ikut berubah sebesar selisihnya. Kuota baru tidak boleh di bawah jumlah tiket yang sudah terjual | `src/admin/categories.php` |

Semua aturan di atas diuji oleh `tests/backend-test.php`.
