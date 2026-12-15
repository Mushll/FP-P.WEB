<?php
/* =====================================================================
   Detail acara (PRD 5: poster, deskripsi, tanggal, waktu, lokasi, kategori + sisa stok, tombol pesan).
   ===================================================================== */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/queries.php';

$events     = getEvents($pdo);
$event      = $events[0] ?? null;
$categories = $event['categories'] ?? [];
$isAdmin    = currentRole() === 'admin';
$hasStock   = (bool) array_filter($categories, fn ($c) => $c['stock'] > 0);

// ----- FRONTEND (Mushallina) -----
$pageTitle = $event ? $event['name'] : 'Acara';
$navActive = 'event';
$base      = '';
$poster    = $event ? poster_url($event['poster'] ?? null, $base) : null;

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <?php include __DIR__ . '/includes/flash.php'; ?>

    <?php if (!$event): ?>
        <div class="empty">
            <p class="empty-title">Informasi acara belum tersedia.</p>
            <p class="mb-0">Admin belum mengisi detail festival.</p>
            <a class="btn btn-ghost" href="index.php">Kembali ke beranda</a>
        </div>
    <?php else: ?>
    <div class="event-layout">
        <div class="poster-frame">
            <?php if ($poster): ?>
                <img src="<?= e($poster) ?>" alt="Poster <?= e($event['name']) ?>">
            <?php else: ?>
                <div class="poster-empty">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v5M12 17v5M2 12h5M17 12h5M5 5l3.5 3.5M15.5 15.5L19 19M19 5l-3.5 3.5M8.5 15.5L5 19" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <p class="mb-0">Poster belum diunggah.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="event-body">
            <h1><?= e($event['name']) ?></h1>
            <dl class="event-facts">
                <div><dt>Tanggal</dt><dd><?= e(tanggal_id($event['event_date'])) ?></dd></div>
                <div><dt>Waktu</dt><dd><?= e(jam($event['start_time'])) ?> sampai <?= e(jam($event['end_time'])) ?> WIB</dd></div>
                <div><dt>Lokasi</dt><dd><?= e($event['location']) ?></dd></div>
            </dl>
            <p class="event-desc"><?= nl2br(e($event['description'])) ?></p>

            <div class="section-head mb-3"><h2>Kategori tiket</h2></div>
            <?php $showBar = true; include __DIR__ . '/includes/ticket-list.php'; ?>

            <div class="event-cta">
                <?php if ($isAdmin): ?>
                    <a class="btn btn-primary" href="admin/event.php">Ubah informasi acara</a>
                <?php elseif ($hasStock): ?>
                    <a class="btn btn-primary" href="booking.php">Pesan tiket</a>
                    <?php if (!isLoggedIn()): ?><p>Kamu perlu masuk dulu sebelum memesan.</p><?php endif; ?>
                <?php else: ?>
                    <button class="btn btn-primary" type="button" disabled>Semua tiket habis</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
