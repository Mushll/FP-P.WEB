<?php
/**
 * includes/header.php  (Frontend: Mushallina)
 *
 * Cara pakai di setiap halaman, sebelum meng-include file ini:
 *   $pageTitle = 'Masuk';        // judul tab, opsional
 *   $bodyClass = 'auth-page';    // class tambahan di <body>, opsional
 *   $base      = '';             // '' untuk src/, '../' untuk src/admin/
 */

// Escape output. Dibungkus function_exists supaya tidak bentrok
// kalau includes/functions.php (Backend) sudah punya fungsi e().
if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$base      = $base ?? '';
$pageTitle = $pageTitle ?? '';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle !== '' ? e($pageTitle) . ' | NyalaTIX' : 'NyalaTIX' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e($base) ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Lewati ke konten</a>