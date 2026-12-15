<?php
/**
 * includes/fireworks.php  (Frontend: Mushallina)
 *
 * Tiga letupan kembang api SVG, animasi sekali saat halaman dibuka.
 * Dipakai di hero login.php dan register.php. Warna dan animasi ada di style.css.
 */
$bursts = [
    ['x' => 130, 'y' => 140, 'color' => 'var(--nt-pink)',   'delay' => '0.2s', 'scale' => 1.0],
    ['x' => 320, 'y' => 90,  'color' => 'var(--nt-blue)',   'delay' => '0.7s', 'scale' => 0.8],
    ['x' => 235, 'y' => 235, 'color' => 'var(--nt-violet)', 'delay' => '1.1s', 'scale' => 1.1],
];
$rays = 14;
?>
<svg class="auth-fireworks" viewBox="0 0 440 320" role="img" aria-label="Ilustrasi tiga letupan kembang api">
    <?php foreach ($bursts as $b): ?>
    <g class="burst" transform="translate(<?= $b['x'] ?> <?= $b['y'] ?>) scale(<?= $b['scale'] ?>)"
       style="color: <?= $b['color'] ?>; --delay: <?= $b['delay'] ?>;">
        <?php for ($i = 0; $i < $rays; $i++): ?>
        <g transform="rotate(<?= round($i * 360 / $rays, 2) ?>)">
            <line x1="0" y1="-16" x2="0" y2="-62" pathLength="1"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <circle cx="0" cy="-74" r="2.5" fill="currentColor"/>
        </g>
        <?php endfor; ?>
        <circle r="5" fill="currentColor"/>
    </g>
    <?php endforeach; ?>
</svg>