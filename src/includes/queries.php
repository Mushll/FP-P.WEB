<?php

/**
 * Mengambil data event beserta daftar kategori tiketnya.
 */
function getEvents(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC, id DESC");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$events) {
        return [];
    }

    $katStmt = $pdo->query("
        SELECT id, event_id, name, price, quota, stock, created_at
        FROM ticket_categories
        ORDER BY price ASC, id ASC
    ");
    $categories = $katStmt->fetchAll(PDO::FETCH_ASSOC);

    $grouped = [];
    foreach ($categories as $kat) {
        $kat['id'] = (int)$kat['id'];
        $kat['event_id'] = (int)$kat['event_id'];
        $kat['price'] = (int)$kat['price'];
        $kat['quota'] = (int)$kat['quota'];
        $kat['stock'] = (int)$kat['stock'];
        $kat['sold'] = max(0, $kat['quota'] - $kat['stock']);
        $grouped[$kat['event_id']][] = $kat;
    }

    foreach ($events as &$ev) {
        $ev['id'] = (int)$ev['id'];
        $ev['categories'] = $grouped[$ev['id']] ?? [];
    }
    unset($ev);

    return $events;
}

/**
 * Mengambil detail satu event beserta daftar kategori tiketnya.
 */
function getEventById(PDO $pdo, int $eventId): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $eventId]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        return null;
    }

    $katStmt = $pdo->prepare("
        SELECT id, event_id, name, price, quota, stock, created_at
        FROM ticket_categories
        WHERE event_id = :event_id
        ORDER BY price ASC, id ASC
    ");
    $katStmt->execute([':event_id' => $eventId]);
    $categories = $katStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($categories as &$kat) {
        $kat['id'] = (int)$kat['id'];
        $kat['event_id'] = (int)$kat['event_id'];
        $kat['price'] = (int)$kat['price'];
        $kat['quota'] = (int)$kat['quota'];
        $kat['stock'] = (int)$kat['stock'];
        $kat['sold'] = max(0, $kat['quota'] - $kat['stock']);
    }
    unset($kat);

    $event['id'] = (int)$event['id'];
    $event['categories'] = $categories;

    return $event;
}

/**
 * Mengurangi stok satu kategori tiket di dalam transaksi aktif.
 */
function reduceStock(PDO $pdo, int $categoryId, int $quantity): array
{
    if ($quantity <= 0) {
        throw new InvalidArgumentException("Jumlah tiket harus lebih dari 0.");
    }

    $stmt = $pdo->prepare("
        SELECT id, name, price, quota, stock
        FROM ticket_categories
        WHERE id = :id
        FOR UPDATE
    ");
    $stmt->execute([':id' => $categoryId]);
    $kat = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$kat) {
        throw new RuntimeException("Kategori tiket tidak ditemukan.");
    }

    $currentStock = (int)$kat['stock'];
    if ($quantity > $currentStock) {
        throw new RuntimeException("Stok kategori {$kat['name']} tidak mencukupi (tersisa {$currentStock}).");
    }

    $newStock = $currentStock - $quantity;
    $upd = $pdo->prepare("UPDATE ticket_categories SET stock = :stock WHERE id = :id");
    $upd->execute([
        ':stock' => $newStock,
        ':id'    => $categoryId,
    ]);

    return [
        'category_id' => (int)$kat['id'],
        'name'        => $kat['name'],
        'price'       => (int)$kat['price'],
        'stock_after' => $newStock,
    ];
}

/**
 * Membuat pesanan baru (bisa 1 atau beberapa kategori sekaligus) dalam 1 transaksi.
 */
function createBooking(PDO $pdo, int $userId, array $items): array
{
    if (empty($items)) {
        throw new InvalidArgumentException("Pilih minimal satu kategori tiket.");
    }

    $mergedItems = [];
    foreach ($items as $item) {
        $catId = (int)($item['category_id'] ?? 0);
        $qty   = (int)($item['quantity'] ?? 0);
        if ($catId <= 0 || $qty <= 0) {
            continue;
        }
        $mergedItems[$catId] = ($mergedItems[$catId] ?? 0) + $qty;
    }

    if (empty($mergedItems)) {
        throw new InvalidArgumentException("Jumlah tiket tidak valid.");
    }

    $pdo->beginTransaction();

    try {
        $totalPrice = 0;
        $preparedItems = [];

        foreach ($mergedItems as $catId => $qty) {
            $stockInfo = reduceStock($pdo, $catId, $qty);
            $price     = $stockInfo['price'];
            $subtotal  = $price * $qty;
            $totalPrice += $subtotal;

            $preparedItems[] = [
                'category_id' => $catId,
                'name'        => $stockInfo['name'],
                'quantity'    => $qty,
                'price'       => $price,
                'subtotal'    => $subtotal,
            ];
        }

        // Pakai kode sementara sampai ID pesanan tersedia.
        $bookingCode = 'TMP-' . bin2hex(random_bytes(8));

        $insBooking = $pdo->prepare("
            INSERT INTO bookings (booking_code, user_id, total_price, status)
            VALUES (:code, :user_id, :total_price, 'Pending')
        ");
        $insBooking->execute([
            ':code'        => $bookingCode,
            ':user_id'     => $userId,
            ':total_price' => $totalPrice,
        ]);

        $bookingId = (int)$pdo->lastInsertId();

        // Bentuk kode final dari tanggal dan ID pesanan.
        $bookingCode = 'NTX-' . date('Ymd') . '-' . str_pad((string)$bookingId, 4, '0', STR_PAD_LEFT);
        $updCode = $pdo->prepare("UPDATE bookings SET booking_code = :code WHERE id = :id");
        $updCode->execute([
            ':code' => $bookingCode,
            ':id'   => $bookingId,
        ]);

        $insItem = $pdo->prepare("
            INSERT INTO booking_items (booking_id, category_id, quantity, price, subtotal)
            VALUES (:booking_id, :category_id, :quantity, :price, :subtotal)
        ");

        foreach ($preparedItems as $pItem) {
            $insItem->execute([
                ':booking_id'  => $bookingId,
                ':category_id' => $pItem['category_id'],
                ':quantity'    => $pItem['quantity'],
                ':price'       => $pItem['price'],
                ':subtotal'    => $pItem['subtotal'],
            ]);
        }

        $pdo->commit();

        return [
            'booking_id'   => $bookingId,
            'booking_code' => $bookingCode,
            'user_id'      => $userId,
            'total_price'  => $totalPrice,
            'status'       => 'Pending',
            'items'        => $preparedItems,
        ];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

/**
 * Mengambil daftar booking beserta rincian booking_items-nya.
 */
function getBookings(PDO $pdo, ?int $userId = null): array
{
    $sql = "
        SELECT
            b.id,
            b.booking_code,
            b.user_id,
            u.name AS user_name,
            u.email AS user_email,
            b.total_price,
            b.status,
            b.created_at,
            b.updated_at
        FROM bookings b
        JOIN users u ON b.user_id = u.id
    ";

    $params = [];
    if ($userId !== null) {
        $sql .= " WHERE b.user_id = :user_id";
        $params[':user_id'] = $userId;
    }
    $sql .= " ORDER BY b.created_at DESC, b.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$bookings) {
        return [];
    }

    $itemStmt = $pdo->prepare("
        SELECT
            bi.id,
            bi.booking_id,
            bi.category_id,
            tc.name AS category_name,
            e.name AS event_name,
            bi.quantity,
            bi.price,
            bi.subtotal
        FROM booking_items bi
        JOIN ticket_categories tc ON bi.category_id = tc.id
        JOIN events e ON tc.event_id = e.id
        WHERE bi.booking_id = :booking_id
        ORDER BY bi.id ASC
    ");

    foreach ($bookings as &$b) {
        $b['id'] = (int)$b['id'];
        $b['user_id'] = (int)$b['user_id'];
        $b['total_price'] = (int)$b['total_price'];

        $itemStmt->execute([':booking_id' => $b['id']]);
        $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($items as &$it) {
            $it['id'] = (int)$it['id'];
            $it['booking_id'] = (int)$it['booking_id'];
            $it['category_id'] = (int)$it['category_id'];
            $it['quantity'] = (int)$it['quantity'];
            $it['price'] = (int)$it['price'];
            $it['subtotal'] = (int)$it['subtotal'];
        }
        unset($it);

        $b['items'] = $items;
    }
    unset($b);

    return $bookings;
}

/**
 * Mengubah status booking ('Pending', 'Confirmed', 'Cancelled') dan menyesuaikan stok
 * di dalam transaksi.
 */
function updateBookingStatus(PDO $pdo, int $bookingId, string $newStatus): array
{
    $allowed = ['Pending', 'Confirmed', 'Cancelled'];
    if (!in_array($newStatus, $allowed, true)) {
        throw new InvalidArgumentException("Status pemesanan tidak valid.");
    }

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("
            SELECT id, status
            FROM bookings
            WHERE id = :id
            FOR UPDATE
        ");
        $stmt->execute([':id' => $bookingId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            throw new RuntimeException("Data pemesanan tidak ditemukan.");
        }

        $oldStatus = $booking['status'];

        if ($oldStatus !== $newStatus) {
            $itemsStmt = $pdo->prepare("
                SELECT category_id, quantity
                FROM booking_items
                WHERE booking_id = :booking_id
            ");
            $itemsStmt->execute([':booking_id' => $bookingId]);
            $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

            if ($oldStatus !== 'Cancelled' && $newStatus === 'Cancelled') {
                foreach ($items as $it) {
                    $catId = (int)$it['category_id'];
                    $qty   = (int)$it['quantity'];

                    $lockKat = $pdo->prepare("SELECT stock FROM ticket_categories WHERE id = :id FOR UPDATE");
                    $lockKat->execute([':id' => $catId]);
                    $kat = $lockKat->fetch(PDO::FETCH_ASSOC);

                    if ($kat) {
                        $newStock = (int)$kat['stock'] + $qty;
                        $updKat = $pdo->prepare("UPDATE ticket_categories SET stock = :stock WHERE id = :id");
                        $updKat->execute([
                            ':stock' => $newStock,
                            ':id'    => $catId,
                        ]);
                    }
                }
            }

            if ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
                foreach ($items as $it) {
                    reduceStock($pdo, (int)$it['category_id'], (int)$it['quantity']);
                }
            }

            $updBooking = $pdo->prepare("UPDATE bookings SET status = :status WHERE id = :id");
            $updBooking->execute([
                ':status' => $newStatus,
                ':id'     => $bookingId,
            ]);
        }

        $pdo->commit();

        return [
            'booking_id' => $bookingId,
            'old_status' => $oldStatus,
            'status'     => $newStatus,
        ];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
