<?php
/**
 * includes/navbar.php  (Frontend: Mushallina)
 *
 * Membaca $_SESSION['name'] dan $_SESSION['role'] (kesepakatan teknis desc.md 3.3).
 * Halaman bisa menandai menu aktif lewat: $navActive = 'home' | 'event' | 'bookings' | 'admin';
 */
$base      = $base ?? '';
$navActive = $navActive ?? '';
$userName  = $_SESSION['name'] ?? null;
$userRole  = $_SESSION['role'] ?? null;
$loggedIn  = !empty($_SESSION['user_id']);

$navLink = function (string $key, string $href, string $label) use ($navActive, $base): string {
    $active = $navActive === $key;
    return '<li class="nav-item"><a class="nav-link' . ($active ? ' active' : '') . '"'
        . ($active ? ' aria-current="page"' : '')
        . ' href="' . e($base . $href) . '">' . e($label) . '</a></li>';
};
?>
<nav class="navbar navbar-expand-lg nt-navbar sticky-top">
    <div class="container">
        <a class="nt-brand" href="<?= e($base) ?>index.php" aria-label="NyalaTIX, ke beranda">
            <svg class="brand-mark" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 2v5M12 17v5M2 12h5M17 12h5M5 5l3.5 3.5M15.5 15.5L19 19M19 5l-3.5 3.5M8.5 15.5L5 19"
                      fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Nyala<b>TIX</b></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false"
                aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <?= $navLink('home', 'index.php', 'Beranda') ?>
                <?= $navLink('event', 'event.php', 'Acara') ?>
                <?php if ($loggedIn && $userRole === 'pengunjung'): ?>
                    <?= $navLink('bookings', 'my-bookings.php', 'Pesananku') ?>
                <?php endif; ?>
                <?php if ($loggedIn && $userRole === 'admin'): ?>
                    <?= $navLink('admin', 'admin/index.php', 'Dashboard admin') ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-2">
                <?php if ($loggedIn): ?>
                    <span class="nav-user">Halo, <?= e($userName) ?></span>
                    <a class="btn btn-ghost btn-sm" href="<?= e($base) ?>logout.php">Keluar</a>
                <?php else: ?>
                    <a class="btn btn-ghost btn-sm" href="<?= e($base) ?>login.php">Masuk</a>
                    <a class="btn btn-primary btn-sm" href="<?= e($base) ?>register.php">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>