<?php
/**
 * includes/flash.php  (Frontend: Mushallina)
 *
 * Menampilkan pesan satu kali setelah redirect (pola Post/Redirect/Get, desc.md 2.4).
 * Backend mengisinya sebelum redirect:
 *   $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pesanan berhasil dibuat.'];
 * type yang dikenali: success, danger, warning, info.
 *
 * Include di dalam <main>, di atas isi halaman:
 *   <?php include __DIR__ . '/includes/flash.php'; ?>
 */
$flash = $_SESSION['flash'] ?? null;

if (is_array($flash) && !empty($flash['message'])) {
    unset($_SESSION['flash']);
    $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
        ? $flash['type']
        : 'info';
    echo '<div class="alert alert-' . $flashType . '" role="alert">' . e($flash['message']) . '</div>';
}