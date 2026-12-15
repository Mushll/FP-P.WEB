CREATE DATABASE IF NOT EXISTS nyalatix
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE nyalatix;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'pengunjung') NOT NULL DEFAULT 'pengunjung',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    poster VARCHAR(255) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ticket_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id INT UNSIGNED NOT NULL,
    name VARCHAR(50) NOT NULL,
    price INT UNSIGNED NOT NULL,
    quota INT UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_event_category_name UNIQUE (event_id, name),
    CONSTRAINT fk_category_event FOREIGN KEY (event_id)
        REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(20) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    total_price INT UNSIGNED NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_booking_user FOREIGN KEY (user_id)
        REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS booking_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    price INT UNSIGNED NOT NULL,
    subtotal INT UNSIGNED NOT NULL,
    CONSTRAINT fk_item_booking FOREIGN KEY (booking_id)
        REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_category FOREIGN KEY (category_id)
        REFERENCES ticket_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data awal pengguna (password untuk keduanya: 123456)
INSERT IGNORE INTO users (id, name, email, password, role) VALUES
(1, 'Admin NyalaTIX', 'admin@nyalatix.test', '$2y$10$3omNmB8dhcynGQJHRJhOyOsaEltbcYXl8r5gf6VIfHAu9rT1Q2Ini', 'admin'),
(2, 'Pengunjung NyalaTIX', 'pengunjung@nyalatix.test', '$2y$10$3omNmB8dhcynGQJHRJhOyOsaEltbcYXl8r5gf6VIfHAu9rT1Q2Ini', 'pengunjung');

-- Data awal festival
INSERT IGNORE INTO events (id, name, description, event_date, start_time, end_time, location, poster) VALUES
(1, 'NyalaTIX Fireworks Festival 2027', 'Perayaan malam pergantian tahun dengan pertunjukan kembang api spektakuler, live music, dan area kuliner.', '2026-12-31', '19:00:00', '23:59:00', 'Pantai Ria Kenjeran, Surabaya', NULL);

-- Data awal kategori tiket
INSERT IGNORE INTO ticket_categories (id, event_id, name, price, quota, stock) VALUES
(1, 1, 'Regular', 150000, 500, 500),
(2, 1, 'Premium', 300000, 180, 180),
(3, 1, 'VIP', 650000, 70, 70);
