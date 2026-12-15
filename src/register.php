<?php
/* =====================================================================
   BACKEND (Khalisya): isi logika registrasi di blok ini, di atas tanda "END".
   Alurnya: POST -> validasi nama, email (format + unik), kata sandi (min. 8),
   konfirmasi cocok -> password_hash() -> INSERT users dengan role 'pengunjung'
   (prepared statement) -> $_SESSION['flash'] = ['type'=>'success','message'=>...]
   -> redirect ke login.php.

   Variabel yang dibaca tampilan di bawah:
     $errors['general'] / ['name'] / ['email'] / ['password'] / ['password_confirm']
     $old['name'], $old['email']   (isi sebelumnya; kata sandi tidak pernah diisi ulang)
   ===================================================================== */
$errors = $errors ?? [];
$old    = $old ?? [];
/* ============================== END BACKEND ============================== */

// ----- FRONTEND (Mushallina) -----
$pageTitle  = 'Daftar';
$bodyClass  = 'auth-page';
$base       = '';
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
                <h1>Buat akun, amankan tiketmu.</h1>
                <p>Dengan satu akun kamu bisa memesan beberapa kategori tiket sekaligus dan melihat riwayat pesananmu kapan saja.</p>
            </div>

            <?php include __DIR__ . '/includes/fireworks.php'; ?>
        </div>
    </aside>

    <main id="main" class="auth-panel">
        <div class="auth-card">
            <h2>Buat akun baru</h2>
            <p class="sub">Daftar dulu sebelum memesan tiket.</p>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-danger" role="alert"><?= e($errors['general']) ?></div>
            <?php endif; ?>

            <form method="post" action="register.php" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama lengkap</label>
                    <input type="text" id="name" name="name" maxlength="100" required
                           class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>"
                           placeholder="Nama sesuai identitas" autocomplete="name"
                           value="<?= e($old['name'] ?? '') ?>">
                    <div class="invalid-feedback"><?= e($errors['name'] ?? 'Isi nama lengkap.') ?></div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" required
                           class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>"
                           placeholder="nama@email.com" autocomplete="email"
                           value="<?= e($old['email'] ?? '') ?>">
                    <div class="invalid-feedback"><?= e($errors['email'] ?? 'Masukkan email yang valid.') ?></div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata sandi</label>
                    <div class="input-group has-validation">
                        <input type="password" id="password" name="password" minlength="8" required
                               class="form-control<?= isset($errors['password']) ? ' is-invalid' : '' ?>"
                               autocomplete="new-password" aria-describedby="passwordHint">
                        <button type="button" class="btn btn-ghost" data-toggle-password="password"
                                aria-pressed="false">Tampilkan</button>
                        <div class="invalid-feedback"><?= e($errors['password'] ?? 'Kata sandi minimal 8 karakter.') ?></div>
                    </div>
                    <div id="passwordHint" class="form-hint">Minimal 8 karakter.</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirm" class="form-label">Ulangi kata sandi</label>
                    <input type="password" id="password_confirm" name="password_confirm" required
                           class="form-control<?= isset($errors['password_confirm']) ? ' is-invalid' : '' ?>"
                           autocomplete="new-password">
                    <div class="invalid-feedback"><?= e($errors['password_confirm'] ?? 'Kata sandi harus sama persis.') ?></div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Buat akun</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk</a></p>
        </div>
    </main>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>