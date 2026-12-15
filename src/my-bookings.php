<?php
/* =====================================================================
   Riwayat pemesanan pengunjung: pencarian (kode/kategori), filter status, detail pembayaran
   (FR-17 sampai FR-19). Hanya menampilkan pesanan milik akun yang sedang masuk.
   ===================================================================== */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/queries.php';

requireRole('pengunjung');

$statuses = ['Pending', 'Confirmed', 'Cancelled'];
$q        = trim((string) ($_GET['q'] ?? ''));
$status   = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';

$all      = getBookings($pdo, (int) $_SESSION['user_id']);
$bookings = array_values(array_filter($all, function (array $b) use ($q, $status): bool {
    if ($status !== '' && $b['status'] !== $status) {
        return false;
    }
    if ($q !== '') {
        $haystack = mb_strtolower($b['booking_code'] . ' ' . implode(' ', array_column($b['items'], 'category_name')));
        if (!str_contains($haystack, mb_strtolower($q))) {
            return false;
        }
    }
    return true;
}));
$filtered = $q !== '' || $status !== '';

// ----- FRONTEND (Mushallina) -----
$pageTitle = 'Pesananku';
$navActive = 'bookings';
$base      = '';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <div class="page-head">
        <div>
            <h1>Pesananku</h1>
            <p>Status pesanan diperbarui oleh admin setelah pembayaran diperiksa.</p>
        </div>
        <a class="btn btn-primary" href="booking.php">Pesan tiket lagi</a>
    </div>

    <?php include __DIR__ . '/includes/flash.php'; ?>

    <?php if ($all): ?>
    <form class="filter-bar" method="get" action="my-bookings.php" role="search">
        <div class="grow">
            <label class="form-label" for="q">Cari pesanan</label>
            <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Kode pesanan atau kategori">
        </div>
        <div>
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status" data-autosubmit>
                <option value="">Semua status</option>
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= e($s) ?>"<?= $status === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-ghost" type="submit">Cari</button>
            <?php if ($filtered): ?><a class="btn btn-ghost" href="my-bookings.php">Reset</a><?php endif; ?>
        </div>
    </form>
    <?php endif; ?>

    <?php if (!$all): ?>
        <div class="empty">
            <p class="empty-title">Kamu belum punya pesanan.</p>
            <p class="mb-0">Pilih kategori tiket dan pesananmu akan muncul di sini.</p>
            <a class="btn btn-primary" href="booking.php">Pesan tiket</a>
        </div>
    <?php elseif (!$bookings): ?>
        <div class="empty">
            <p class="empty-title">Tidak ada pesanan yang cocok.</p>
            <p class="mb-0">Ubah kata kunci atau pilih status lain.</p>
            <a class="btn btn-ghost" href="my-bookings.php">Tampilkan semua pesanan</a>
        </div>
    <?php else: ?>
    <div class="booking-list">
        <?php foreach ($bookings as $b):
            $tickets = array_sum(array_column($b['items'], 'quantity'));
        ?>
        <details class="booking-card">
            <summary>
                <div>
                    <p class="booking-code"><?= e($b['booking_code']) ?></p>
                    <p class="booking-meta"><?= e(waktu_id($b['created_at'])) ?>, <?= (int) $tickets ?> tiket</p>
                </div>
                <div class="booking-sum">
                    <?= status_badge($b['status']) ?>
                    <span class="total"><?= e(rupiah($b['total_price'])) ?></span>
                </div>
            </summary>
            <div class="booking-detail">
                <div class="table-responsive">
                    <table class="table">
                        <caption class="visually-hidden">Rincian pesanan <?= e($b['booking_code']) ?></caption>
                        <thead>
                            <tr><th scope="col">Kategori</th><th scope="col" class="num">Jumlah</th><th scope="col" class="num">Harga</th><th scope="col" class="num">Subtotal</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($b['items'] as $it): ?>
                            <tr>
                                <td><?= e($it['category_name']) ?></td>
                                <td class="num"><?= (int) $it['quantity'] ?></td>
                                <td class="num"><?= e(rupiah($it['price'])) ?></td>
                                <td class="num"><?= e(rupiah($it['subtotal'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3">Total pembayaran</td><td class="num"><?= e(rupiah($b['total_price'])) ?></td></tr>
                        </tfoot>
                    </table>
                </div>
                <?php if ($b['status'] === 'Pending'): ?>
                    <p class="booking-meta mt-3 mb-0">Menunggu konfirmasi admin.</p>
                <?php elseif ($b['status'] === 'Cancelled'): ?>
                    <p class="booking-meta mt-3 mb-0">Pesanan dibatalkan dan tiketnya sudah dikembalikan ke stok.</p>
                <?php endif; ?>
            </div>
        </details>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
