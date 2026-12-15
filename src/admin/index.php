<?php
/* =====================================================================
   Admin: dashboard (FR-05, FR-06).
   Tiket tersedia = jumlah stok semua kategori; tiket terjual = kuota dikurangi stok.
   ===================================================================== */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/queries.php';

requireRole('admin', '../');

$event      = getEvents($pdo)[0] ?? null;
$categories = $event['categories'] ?? [];
$bookings   = getBookings($pdo);

$available = array_sum(array_column($categories, 'stock'));
$sold      = array_sum(array_column($categories, 'sold'));
$pending   = count(array_filter($bookings, fn ($b) => $b['status'] === 'Pending'));
$recent    = array_slice($bookings, 0, 5);

// ----- FRONTEND (Mushallina) -----
$pageTitle   = 'Dashboard admin';
$navActive   = 'admin';
$adminActive = 'dashboard';
$base        = '../';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <p><?= $event ? e($event['name']) : 'Belum ada informasi acara' ?></p>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/admin-tabs.php'; ?>
    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <dl class="stat-grid">
        <div class="stat"><dt>Tiket tersedia</dt><dd><?= number_format($available, 0, ',', '.') ?></dd></div>
        <div class="stat"><dt>Tiket terjual</dt><dd><?= number_format($sold, 0, ',', '.') ?></dd></div>
        <div class="stat"><dt>Total pemesanan</dt><dd><?= number_format(count($bookings), 0, ',', '.') ?></dd></div>
        <div class="stat<?= $pending ? ' is-accent' : '' ?>"><dt>Menunggu konfirmasi</dt><dd><?= number_format($pending, 0, ',', '.') ?></dd></div>
    </dl>

    <div class="admin-grid">
        <section aria-labelledby="recentTitle">
            <div class="section-head d-flex justify-content-between align-items-end gap-3">
                <h2 id="recentTitle" class="mb-0">Pemesanan terbaru</h2>
                <a href="bookings.php">Lihat semua</a>
            </div>
            <?php if (!$recent): ?>
                <div class="empty">
                    <p class="empty-title">Belum ada pemesanan.</p>
                    <p class="mb-0">Pesanan pengunjung akan muncul di sini.</p>
                </div>
            <?php else: ?>
            <div class="table-wrap">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th scope="col">Kode</th><th scope="col">Pemesan</th><th scope="col">Tiket</th><th scope="col" class="num">Total</th><th scope="col">Status</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recent as $b): ?>
                            <tr>
                                <td><a href="bookings.php?q=<?= e(urlencode($b['booking_code'])) ?>"><?= e($b['booking_code']) ?></a></td>
                                <td><?= e($b['user_name']) ?></td>
                                <td>
                                    <ul class="chips">
                                        <?php foreach ($b['items'] as $it): ?>
                                            <li><?= e($it['category_name']) ?> × <?= (int) $it['quantity'] ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td class="num"><?= e(rupiah($b['total_price'])) ?></td>
                                <td><?= status_badge($b['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <section aria-labelledby="stockTitle">
            <div class="section-head"><h2 id="stockTitle">Stok per kategori</h2></div>
            <?php if (!$categories): ?>
                <div class="empty"><p class="mb-0">Belum ada kategori tiket.</p><a class="btn btn-ghost" href="categories.php">Tambah kategori</a></div>
            <?php else: ?>
            <div class="nt-card">
                <?php foreach ($categories as $i => $cat):
                    $left = $cat['quota'] > 0 ? round($cat['stock'] / $cat['quota'] * 100) : 0;
                ?>
                <div<?= $i < count($categories) - 1 ? ' class="mb-4"' : '' ?>>
                    <div class="d-flex justify-content-between">
                        <strong><?= e($cat['name']) ?></strong>
                        <span><?= (int) $cat['stock'] ?> / <?= (int) $cat['quota'] ?></span>
                    </div>
                    <div class="stock-bar<?= $left <= 20 ? ' is-low' : '' ?>" role="img"
                         aria-label="<?= e($cat['name']) ?>: sisa <?= (int) $cat['stock'] ?> dari <?= (int) $cat['quota'] ?>">
                        <span style="width: <?= (int) $left ?>%"></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
