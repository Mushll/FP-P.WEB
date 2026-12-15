<?php
/**
 * includes/footer.php  (Frontend: Mushallina)
 *
 * Menutup <body> dan memuat JavaScript.
 * Halaman login/register tidak memakai footer: set $hideFooter = true; sebelum include.
 * Skrip tambahan per halaman: $extraScripts = ['assets/js/booking.js'];
 */
$base         = $base ?? '';
$hideFooter   = $hideFooter ?? false;
$extraScripts = $extraScripts ?? [];
?>
<?php if (!$hideFooter): ?>
<footer class="nt-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div>
            <strong class="nt-brand-text">NyalaTIX</strong>
            <p class="mb-0 small">Tiket festival kembang api, dari pesan sampai konfirmasi.</p>
        </div>
        <p class="mb-0 small">EAS Pemrograman Web (B) 2026, Kelompok 15</p>
    </div>
</footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e($base) ?>assets/js/main.js"></script>
<?php foreach ($extraScripts as $script): ?>
<script src="<?= e($base . $script) ?>"></script>
<?php endforeach; ?>
</body>
</html>