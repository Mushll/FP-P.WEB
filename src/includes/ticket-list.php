<?php
/**
 * includes/ticket-list.php  (Frontend)
 *
 * Daftar kategori tiket berbentuk tiket sobek, dipakai di index.php dan event.php.
 * Butuh: $categories (dari getEventById / getEvents). Opsional: $showBar = true untuk bar sisa stok.
 */
$categories = $categories ?? [];
$showBar    = $showBar ?? false;
?>
<?php if (!$categories): ?>
    <div class="empty">
        <p class="empty-title">Kategori tiket belum tersedia.</p>
        <p class="mb-0">Admin sedang menyiapkan pilihan tiket. Cek lagi nanti.</p>
    </div>
<?php else: ?>
<div class="ticket-grid">
    <?php foreach ($categories as $cat):
        $soldOut = $cat['stock'] <= 0;
        $left    = $cat['quota'] > 0 ? round($cat['stock'] / $cat['quota'] * 100) : 0;
        $low     = !$soldOut && $left <= 20;
    ?>
    <article class="ticket<?= $soldOut ? ' is-soldout' : '' ?>">
        <div class="ticket-main">
            <h3 class="ticket-name"><?= e($cat['name']) ?></h3>
            <p class="ticket-price"><?= e(rupiah($cat['price'])) ?><span> / tiket</span></p>
            <?php if ($showBar): ?>
                <div class="stock-bar<?= $low ? ' is-low' : '' ?>" role="img"
                     aria-label="Sisa <?= (int) $cat['stock'] ?> dari <?= (int) $cat['quota'] ?> tiket">
                    <span style="width: <?= (int) $left ?>%"></span>
                </div>
                <p class="ticket-note"><?= (int) $cat['stock'] ?> dari <?= (int) $cat['quota'] ?> tiket tersisa</p>
            <?php endif; ?>
        </div>
        <div class="ticket-stub">
            <?php if ($soldOut): ?>
                <span class="stub-flag">Habis</span>
            <?php else: ?>
                <span class="stub-count<?= $low ? ' is-low' : '' ?>"><?= (int) $cat['stock'] ?></span>
                <span class="stub-label">tiket tersisa</span>
            <?php endif; ?>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>
