<?php
/* =====================================================================
   Admin: kelola pemesanan (FR-20): cari (kode, nama, email), filter status, ubah status.
   Stok dikembalikan/dikurangi oleh updateBookingStatus() di includes/queries.php.
   ===================================================================== */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/queries.php';

requireRole('admin', '../');

$statuses = ['Pending', 'Confirmed', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int) ($_POST['booking_id'] ?? 0);
    $new    = (string) ($_POST['new_status'] ?? '');
    $return = 'bookings.php?' . http_build_query(array_filter([
        'q'      => trim((string) ($_POST['q'] ?? '')),
        'status' => in_array($_POST['status'] ?? '', $statuses, true) ? $_POST['status'] : '',
    ], fn ($v) => $v !== ''));

    try {
        $result = updateBookingStatus($pdo, $id, $new);
        if ($result['old_status'] === $result['status']) {
            flash('info', 'Status pesanan tidak berubah.');
        } else {
            flash('success', 'Status pesanan menjadi ' . $result['status'] . '.');
        }
    } catch (InvalidArgumentException | RuntimeException $ex) {
        flash('danger', $ex->getMessage());
    } catch (Throwable $ex) {
        flash('danger', 'Status belum bisa diubah. Coba lagi sebentar lagi.');
    }
    redirect(rtrim($return, '?'));
}

$q      = trim((string) ($_GET['q'] ?? ''));
$status = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';

$all      = getBookings($pdo);
$bookings = array_values(array_filter($all, function (array $b) use ($q, $status): bool {
    if ($status !== '' && $b['status'] !== $status) {
        return false;
    }
    if ($q !== '') {
        $haystack = mb_strtolower($b['booking_code'] . ' ' . $b['user_name'] . ' ' . $b['user_email']);
        if (!str_contains($haystack, mb_strtolower($q))) {
            return false;
        }
    }
    return true;
}));
$filtered = $q !== '' || $status !== '';

// ----- FRONTEND (Mushallina) -----
$pageTitle   = 'Pemesanan';
$navActive   = 'admin';
$adminActive = 'bookings';
$base        = '../';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <div class="page-head">
        <div>
            <h1>Pemesanan</h1>
            <p>Konfirmasi pesanan setelah pembayaran diterima. Membatalkan pesanan mengembalikan stok.</p>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/admin-tabs.php'; ?>
    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <form class="filter-bar" method="get" action="bookings.php" role="search">
        <div class="grow">
            <label class="form-label" for="q">Cari pemesanan</label>
            <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Kode, nama, atau email pemesan">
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
            <?php if ($filtered): ?><a class="btn btn-ghost" href="bookings.php">Reset</a><?php endif; ?>
        </div>
    </form>

    <?php if (!$all): ?>
        <div class="empty">
            <p class="empty-title">Belum ada pemesanan.</p>
            <p class="mb-0">Pesanan pengunjung akan muncul di sini.</p>
        </div>
    <?php elseif (!$bookings): ?>
        <div class="empty">
            <p class="empty-title">Tidak ada pemesanan yang cocok.</p>
            <p class="mb-0">Ubah kata kunci atau pilih status lain.</p>
            <a class="btn btn-ghost" href="bookings.php">Tampilkan semua</a>
        </div>
    <?php else: ?>
    <div class="table-wrap">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Pemesan</th>
                        <th scope="col">Tiket</th>
                        <th scope="col" class="num">Total</th>
                        <th scope="col">Status</th>
                        <th scope="col">Ubah status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td>
                            <strong><?= e($b['booking_code']) ?></strong><br>
                            <small class="text-secondary"><?= e(waktu_id($b['created_at'])) ?></small>
                        </td>
                        <td>
                            <?= e($b['user_name']) ?><br>
                            <small class="text-secondary"><?= e($b['user_email']) ?></small>
                        </td>
                        <td>
                            <ul class="chips">
                                <?php foreach ($b['items'] as $it): ?>
                                    <li><?= e($it['category_name']) ?> × <?= (int) $it['quantity'] ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td class="num"><?= e(rupiah($b['total_price'])) ?></td>
                        <td><?= status_badge($b['status']) ?></td>
                        <td>
                            <form method="post" action="bookings.php" class="status-form">
                                <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                <input type="hidden" name="q" value="<?= e($q) ?>">
                                <input type="hidden" name="status" value="<?= e($status) ?>">
                                <label class="visually-hidden" for="st<?= (int) $b['id'] ?>">Status untuk <?= e($b['booking_code']) ?></label>
                                <select class="form-select" id="st<?= (int) $b['id'] ?>" name="new_status">
                                    <?php foreach ($statuses as $s): ?>
                                        <option value="<?= e($s) ?>"<?= $b['status'] === $s ? ' selected' : '' ?>><?= e($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-ghost" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
