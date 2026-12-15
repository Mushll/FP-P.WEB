<?php
/* Keluar: hapus session lalu arahkan ke Beranda (FR-04). */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Session baru hanya untuk membawa pesan "sudah keluar".
session_start();
session_regenerate_id(true);
flash('info', 'Kamu sudah keluar.');
redirect('index.php');
