<?php
/**
 * includes/functions.php
 *
 * Fungsi bantu bersama: escape, redirect, flash, format rupiah/tanggal/jam, badge status.
 * Semua dibungkus function_exists supaya tidak bentrok dengan fungsi yang sama di file lain.
 */

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url)
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('flash')) {
    /** Simpan pesan satu kali untuk ditampilkan includes/flash.php setelah redirect. */
    function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}

if (!function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (!function_exists('bulan_id')) {
    function bulan_id(int $month): string
    {
        $names = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
                  'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $names[$month] ?? '';
    }
}

if (!function_exists('tanggal_id')) {
    /** "2026-12-31" menjadi "31 Desember 2026". */
    function tanggal_id(?string $date): string
    {
        if (!$date) {
            return '';
        }
        $ts = strtotime($date);
        if ($ts === false) {
            return '';
        }
        return date('j', $ts) . ' ' . bulan_id((int) date('n', $ts)) . ' ' . date('Y', $ts);
    }
}

if (!function_exists('waktu_id')) {
    /** "2026-12-15 14:05:00" menjadi "15 Desember 2026, 14.05". */
    function waktu_id(?string $datetime): string
    {
        if (!$datetime) {
            return '';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '';
        }
        return tanggal_id(date('Y-m-d', $ts)) . ', ' . date('H.i', $ts);
    }
}

if (!function_exists('jam')) {
    /** "19:00:00" menjadi "19.00". */
    function jam(?string $time): string
    {
        return $time ? str_replace(':', '.', substr($time, 0, 5)) : '';
    }
}

if (!function_exists('status_badge')) {
    /** Penanda status dengan warna konsisten: Pending kuning, Confirmed hijau, Cancelled merah. */
    function status_badge(string $status): string
    {
        $map = ['Pending' => 'pending', 'Confirmed' => 'confirmed', 'Cancelled' => 'cancelled'];
        $class = $map[$status] ?? 'pending';
        return '<span class="status-badge status-' . $class . '">' . e($status) . '</span>';
    }
}

if (!function_exists('poster_url')) {
    /** Alamat poster relatif terhadap halaman, atau null kalau belum ada file-nya. */
    function poster_url(?string $file, string $base = ''): ?string
    {
        if (!$file) {
            return null;
        }
        $path = dirname(__DIR__) . '/uploads/posters/' . basename($file);
        if (!is_file($path)) {
            return null;
        }
        return $base . 'uploads/posters/' . rawurlencode(basename($file));
    }
}
