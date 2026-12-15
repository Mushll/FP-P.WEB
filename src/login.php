<?php
/* =====================================================================
   BACKEND (Khalisya): isi logika login di blok ini, di atas tanda "END".
   Alurnya: require config/database.php + includes/auth.php, lalu kalau
   $_SERVER['REQUEST_METHOD'] === 'POST' validasi email & kata sandi,
   password_verify(), session_regenerate_id(), isi $_SESSION['user_id',
   'name', 'role'], lalu redirect (admin -> admin/index.php, pengunjung -> index.php).

   Variabel yang dibaca tampilan di bawah:
     $errors['general'] / $errors['email'] / $errors['password']  (teks pesan)
     $old['email']                                                 (isi email sebelumnya)
   Pesan login gagal tidak boleh membedakan email salah dan kata sandi salah (PRD 6.1).
   ===================================================================== */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

redirectIfLoggedIn();

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $old['email'] = $email;

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Masukkan email yang valid.';
    }
    if ($password === '') {
        $errors['password'] = 'Isi kata sandi.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, name, password, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // Pesan sama untuk email salah dan kata sandi salah (PRD 6.1).
        if (!$user || !password_verify($password, $user['password'])) {
            $errors['general'] = 'Email atau kata sandi salah.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            redirect(homeFor($user['role']));
        }
    }
}
$errors = $errors ?? [];
$old    = $old ?? [];
/* ============================== END BACKEND ============================== */

// ----- FRONTEND (Mushallina) -----
$pageTitle = 'Masuk';
$bodyClass = 'auth-page';
$base      = '';
$hideFooter = true;

include __DIR__ . '/includes/header.php';
?>
<div class="auth-shell">
    <aside class="auth-hero">
        <div class="auth-hero-inner">
            <a class="nt-brand" href="index.php" aria-label="NyalaTIX, ke beranda">
                <svg class="brand-mark" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2v5M12 17v5M2 12h5M17 12h5M5 5l3.5 3.5M15.5 15.5L19 19M19 5l-3.5 3.5M8.5 15.5L5 19"
                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Nyala<b>TIX</b></span>
            </a>

            <div>
                <h1>Satu tiket untuk satu malam penuh cahaya.</h1>
                <p>Masuk untuk memesan tiket festival kembang api dan memantau status pesananmu.</p>
            </div>

            <?php include __DIR__ . '/includes/fireworks.php'; ?>
        </div>
    </aside>

    <main id="main" class="auth-panel">
        <div class="auth-card">
            <h2>Masuk ke akunmu</h2>
            <p class="sub">Pakai email dan kata sandi yang kamu daftarkan.</p>

            <?php include __DIR__ . '/includes/flash.php'; ?>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-danger" role="alert"><?= e($errors['general']) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" required
                           class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>"
                           placeholder="nama@email.com" autocomplete="email"
                           value="<?= e($old['email'] ?? '') ?>">
                    <div class="invalid-feedback"><?= e($errors['email'] ?? 'Masukkan email yang valid.') ?></div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Kata sandi</label>
                    <div class="input-group has-validation">
                        <input type="password" id="password" name="password" required
                               class="form-control<?= isset($errors['password']) ? ' is-invalid' : '' ?>"
                               autocomplete="current-password">
                        <button type="button" class="btn btn-ghost" data-toggle-password="password"
                                aria-pressed="false">Tampilkan</button>
                        <div class="invalid-feedback"><?= e($errors['password'] ?? 'Isi kata sandi.') ?></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
        </div>
    </main>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>