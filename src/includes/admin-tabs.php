<?php
// Tetapkan $adminActive ke dashboard, event, categories, atau bookings untuk menandai tab aktif.
$adminActive = $adminActive ?? '';
$tabs = [
    'dashboard'  => ['index.php',      'Dashboard'],
    'event'      => ['event.php',      'Informasi acara'],
    'categories' => ['categories.php', 'Kategori tiket'],
    'bookings'   => ['bookings.php',   'Pemesanan'],
];
?>
<nav class="admin-tabs" aria-label="Menu admin">
    <?php foreach ($tabs as $key => [$href, $label]): ?>
        <a href="<?= e($href) ?>" class="admin-tab<?= $adminActive === $key ? ' active' : '' ?>"
           <?= $adminActive === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
