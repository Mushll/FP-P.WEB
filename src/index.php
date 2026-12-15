<?php
/* =====================================================================
   Beranda (PRD 5: hero festival + hitung mundur, ringkasan kategori, langkah pemesanan).
   ===================================================================== */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/queries.php';

$events     = getEvents($pdo);
$event      = $events[0] ?? null;
$categories = $event['categories'] ?? [];
$isAdmin    = currentRole() === 'admin';

// ----- FRONTEND (Mushallina) -----
$pageTitle = 'Beranda';
$navActive = 'home';
$base      = '';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="container pt-3"><?php include __DIR__ . '/includes/flash.php'; ?></div>
    <?php endif; ?>

    <?php if (!$event): ?>
        <div class="container nt-main">
            <div class="empty">
                <p class="empty-title">Festival belum diumumkan.</p>
                <p class="mb-0">Informasi acara belum diisi admin. Kembali lagi sebentar lagi.</p>
            </div>
        </div>
    <?php else: ?>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <h1><?= e($event['name']) ?></h1>
                <p class="hero-lead"><?= e(mb_strimwidth($event['description'], 0, 190, '…')) ?></p>

                <dl class="event-facts">
                    <div><dt>Tanggal</dt><dd><?= e(tanggal_id($event['event_date'])) ?></dd></div>
                    <div><dt>Waktu</dt><dd><?= e(jam($event['start_time'])) ?> sampai <?= e(jam($event['end_time'])) ?> WIB</dd></div>
                    <div><dt>Lokasi</dt><dd><?= e($event['location']) ?></dd></div>
                </dl>

                <div data-countdown="<?= e($event['event_date'] . 'T' . $event['start_time']) ?>">
                    <div class="countdown" data-countdown-grid role="timer" aria-label="Hitung mundur menuju acara">
                        <div class="countdown-unit"><b data-unit="days">--</b><span>hari</span></div>
                        <div class="countdown-unit"><b data-unit="hours">--</b><span>jam</span></div>
                        <div class="countdown-unit"><b data-unit="minutes">--</b><span>menit</span></div>
                        <div class="countdown-unit"><b data-unit="seconds">--</b><span>detik</span></div>
                    </div>
                    <p class="countdown-done" data-countdown-done hidden>Acara sedang atau sudah berlangsung.</p>
                </div>

                <div class="hero-actions">
                    <?php if ($isAdmin): ?>
                        <a class="btn btn-primary" href="admin/index.php">Buka dashboard admin</a>
                    <?php else: ?>
                        <a class="btn btn-primary" href="booking.php">Pesan tiket</a>
                    <?php endif; ?>
                    <a class="btn btn-ghost" href="event.php">Lihat detail acara</a>
                </div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <?php include __DIR__ . '/includes/fireworks.php'; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2>Pilih tiketmu</h2>
                <p>Harga dan sisa tiket diperbarui setiap ada pesanan.</p>
            </div>
            <?php $showBar = false; include __DIR__ . '/includes/ticket-list.php'; ?>
        </div>
    </section>

    <section class="section pt-0">
        <div class="container">
            <div class="section-head">
                <h2>Cara memesan</h2>
                <p>Pembayaran dilakukan di luar situs. Admin mengonfirmasi pesananmu setelah itu.</p>
            </div>
            <ol class="steps">
                <li><strong>Masuk atau daftar</strong><span>Satu akun untuk semua pesananmu.</span></li>
                <li><strong>Pilih kategori dan jumlah</strong><span>Boleh lebih dari satu kategori sekaligus. Total terhitung otomatis.</span></li>
                <li><strong>Kirim pesanan</strong><span>Pesananmu tercatat dengan status Pending dan stok langsung dikurangi.</span></li>
                <li><strong>Pantau di Pesananku</strong><span>Status berubah jadi Confirmed setelah admin memeriksanya.</span></li>
            </ol>
        </div>
    </section>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
