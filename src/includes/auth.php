<?php
/**
 * includes/auth.php
 *
 * Session dan pemeriksa akses (desc.md 2.5).
 * Isi session: $_SESSION['user_id'], $_SESSION['name'], $_SESSION['role'] ('admin' | 'pengunjung').
 * Dipanggil di awal halaman terbatas:
 *   requireRole('pengunjung');            // halaman di src/
 *   requireRole('admin', '../');          // halaman di src/admin/
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }
}

if (!function_exists('currentRole')) {
    function currentRole(): ?string
    {
        return $_SESSION['role'] ?? null;
    }
}

if (!function_exists('homeFor')) {
    /** Halaman awal sesuai peran: admin ke dashboard, lainnya ke beranda. */
    function homeFor(?string $role, string $base = ''): string
    {
        return $role === 'admin' ? $base . 'admin/index.php' : $base . 'index.php';
    }
}

if (!function_exists('requireLogin')) {
    function requireLogin(string $base = ''): void
    {
        if (!isLoggedIn()) {
            flash('info', 'Masuk dulu untuk melanjutkan.');
            redirect($base . 'login.php');
        }
    }
}

if (!function_exists('requireRole')) {
    function requireRole(string $role, string $base = ''): void
    {
        requireLogin($base);
        if (currentRole() !== $role) {
            flash('warning', 'Halaman itu bukan untuk akunmu.');
            redirect(homeFor(currentRole(), $base));
        }
    }
}

if (!function_exists('redirectIfLoggedIn')) {
    /** Untuk login.php dan register.php: yang sudah masuk tidak perlu melihatnya. */
    function redirectIfLoggedIn(string $base = ''): void
    {
        if (isLoggedIn()) {
            redirect(homeFor(currentRole(), $base));
        }
    }
}
