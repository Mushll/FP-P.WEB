<?php
/*
 * Tetapkan $pageTitle dan $bodyClass jika diperlukan.
 * Gunakan $base = '../' dari halaman admin agar tautan aset mengarah ke src/.
 */

// Gunakan e() yang sudah dimuat bila tersedia.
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