<?php
// Pesan dari flash() ditampilkan sekali setelah pengalihan, lalu dihapus dari sesi.
$flash = $_SESSION['flash'] ?? null;

if (is_array($flash) && !empty($flash['message'])) {
    unset($_SESSION['flash']);
    $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
        ? $flash['type']
        : 'info';
    echo '<div class="alert alert-' . $flashType . '" role="alert">' . e($flash['message']) . '</div>';
}