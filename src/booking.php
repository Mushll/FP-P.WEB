<?php
/* =====================================================================
   Form pemesanan tiket (FR-11 sampai FR-13, FR-16).
   Logika simpan + stok memakai createBooking() di includes/queries.php (transaksi, SELECT ... FOR UPDATE).
   ===================================================================== */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/queries.php';

requireRole('pengunjung');

$events     = getEvents($pdo);
$event      = $events[0] ?? null;
$categories = $event['categories'] ?? [];
$errors     = [];
$old        = [];

if ($event && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted = $_POST['qty'] ?? [];
    $items  = [];
    foreach ($categories as $cat) {
        $qty = is_array($posted) ? (int) ($posted[$cat['id']] ?? 0) : 0;
        $old[$cat['id']] = max(0, $qty);
        if ($qty > 0) {
            $items[] = ['category_id' => $cat['id'], 'quantity' => $qty];
        }
    }

    if (!$items) {
        $errors['general'] = 'Pilih minimal satu tiket sebelum memesan.';
    } else {
        try {
            $booking = createBooking($pdo, (int) $_SESSION['user_id'], $items);
            flash('success', 'Pesanan ' . $booking['booking_code'] . ' tersimpan dengan status Pending. Total ' . rupiah($booking['total_price']) . '. Admin akan mengonfirmasinya.');
            redirect('my-bookings.php');
        } catch (InvalidArgumentException | RuntimeException $ex) {
            $errors['general'] = $ex->getMessage();
        } catch (Throwable $ex) {
            $errors['general'] = 'Pesanan belum bisa disimpan. Coba kirim ulang sebentar lagi.';
        }
        // Stok bisa berubah selagi pesanan diproses: muat ulang supaya angka di layar akurat.
        $event      = getEvents($pdo)[0] ?? $event;
        $categories = $event['categories'] ?? [];
    }
}

// ----- FRONTEND (Mushallina) -----
$pageTitle    = 'Pesan tiket';
$navActive    = 'event';
$base         = '';
$extraScripts = ['assets/js/booking.js'];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <div class="page-head">
        <div>
            <h1>Pesan tiket</h1>
            <p><?= $event ? e($event['name']) . ', ' . e(tanggal_id($event['event_date'])) : 'Festival belum tersedia' ?></p>
        </div>
    </div>

    <?php include __DIR__ . '/includes/flash.php'; ?>
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger" role="alert"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <?php if (!$event || !$categories): ?>
        <div class="empty">
            <p class="empty-title">Belum ada tiket yang bisa dipesan.</p>
            <p class="mb-0">Admin belum menyiapkan kategori tiket.</p>
            <a class="btn btn-ghost" href="index.php">Kembali ke beranda</a>
        </div>
    <?php else: ?>
    <form method="post" action="booking.php" id="bookingForm" novalidate>
        <div class="booking-layout">
            <div class="booking-rows">
                <?php foreach ($categories as $cat):
                    $soldOut = $cat['stock'] <= 0;
                    $value   = $soldOut ? 0 : min($old[$cat['id']] ?? 0, $cat['stock']);
                    $low     = !$soldOut && $cat['quota'] > 0 && $cat['stock'] / $cat['quota'] <= 0.2;
                ?>
                <div class="booking-row<?= $soldOut ? ' is-soldout' : '' ?>" data-booking-row
                     data-price="<?= (int) $cat['price'] ?>" data-name="<?= e($cat['name']) ?>">
                    <div>
                        <h3><?= e($cat['name']) ?></h3>
                        <p class="price"><?= e(rupiah($cat['price'])) ?> / tiket</p>
                        <p class="left<?= $low ? ' is-low' : '' ?>">
                            <?= $soldOut ? 'Habis' : 'Sisa ' . (int) $cat['stock'] . ' tiket' ?>
                        </p>
                    </div>
                    <div class="qty" role="group" aria-label="Jumlah tiket <?= e($cat['name']) ?>">
                        <button type="button" data-qty-minus aria-label="Kurangi satu tiket <?= e($cat['name']) ?>" <?= $soldOut ? 'disabled' : '' ?>>&minus;</button>
                        <input type="number" name="qty[<?= (int) $cat['id'] ?>]" value="<?= (int) $value ?>"
                               min="0" max="<?= (int) $cat['stock'] ?>" inputmode="numeric"
                               aria-label="Jumlah tiket <?= e($cat['name']) ?>" <?= $soldOut ? 'disabled' : '' ?>>
                        <button type="button" data-qty-plus aria-label="Tambah satu tiket <?= e($cat['name']) ?>" <?= $soldOut ? 'disabled' : '' ?>>+</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <aside class="nt-card summary" aria-labelledby="summaryTitle">
                <h2 id="summaryTitle">Ringkasan pesanan</h2>
                <p class="summary-empty" id="summaryEmpty">Belum ada tiket dipilih.</p>
                <ul class="summary-list" id="summaryList" hidden></ul>
                <div class="summary-total">
                    <span>Total</span>
                    <strong id="summaryTotal">Rp 0</strong>
                </div>
                <button type="submit" id="bookingSubmit" class="btn btn-primary w-100 py-2">Kirim pesanan</button>
                <p class="note">Pesanan baru berstatus Pending. Pembayaran dikonfirmasi admin di luar situs.</p>
            </aside>
        </div>
    </form>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
