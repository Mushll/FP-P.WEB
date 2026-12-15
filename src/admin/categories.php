<?php
/* =====================================================================
   Admin: CRUD kategori tiket (FR-09, FR-10).
   Aturan: nama unik per acara, harga > 0, kuota >= 1, kuota tidak boleh di bawah tiket terjual
   (stok ikut berubah sebesar selisih kuota), hapus ditolak jika kategori sudah pernah dipesan.
   ===================================================================== */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/queries.php';

requireRole('admin', '../');

$event = getEvents($pdo)[0] ?? null;
if (!$event) {
    flash('warning', 'Isi informasi acara dulu sebelum menambah kategori tiket.');
    redirect('event.php');
}

$errors = [];
$form   = ['id' => 0, 'name' => '', 'price' => '', 'quota' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id    = (int) ($_POST['id'] ?? 0);
        $count = $pdo->prepare('SELECT COUNT(*) FROM booking_items WHERE category_id = :id');
        $count->execute([':id' => $id]);
        if ((int) $count->fetchColumn() > 0) {
            flash('danger', 'Kategori ini sudah pernah dipesan, jadi tidak bisa dihapus.');
        } else {
            $pdo->prepare('DELETE FROM ticket_categories WHERE id = :id AND event_id = :event')
                ->execute([':id' => $id, ':event' => $event['id']]);
            flash('success', 'Kategori dihapus.');
        }
        redirect('categories.php');
    }

    if ($action === 'save') {
        $form = [
            'id'    => (int) ($_POST['id'] ?? 0),
            'name'  => trim((string) ($_POST['name'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'quota' => trim((string) ($_POST['quota'] ?? '')),
        ];

        if ($form['name'] === '' || mb_strlen($form['name']) > 50) {
            $errors['name'] = 'Isi nama kategori (maksimal 50 karakter).';
        }
        if (!ctype_digit($form['price']) || (int) $form['price'] < 1) {
            $errors['price'] = 'Harga harus lebih dari 0.';
        }
        if (!ctype_digit($form['quota']) || (int) $form['quota'] < 1) {
            $errors['quota'] = 'Kuota minimal 1 tiket.';
        }

        if (!$errors) {
            $dup = $pdo->prepare('SELECT id FROM ticket_categories WHERE event_id = :event AND name = :name AND id <> :id LIMIT 1');
            $dup->execute([':event' => $event['id'], ':name' => $form['name'], ':id' => $form['id']]);
            if ($dup->fetch()) {
                $errors['name'] = 'Nama kategori sudah dipakai.';
            }
        }

        if (!$errors) {
            $price = (int) $form['price'];
            $quota = (int) $form['quota'];
            try {
                if ($form['id'] > 0) {
                    $pdo->beginTransaction();
                    $cur = $pdo->prepare('SELECT quota, stock FROM ticket_categories WHERE id = :id AND event_id = :event FOR UPDATE');
                    $cur->execute([':id' => $form['id'], ':event' => $event['id']]);
                    $row = $cur->fetch();
                    if (!$row) {
                        $pdo->rollBack();
                        flash('danger', 'Kategori tidak ditemukan.');
                        redirect('categories.php');
                    }
                    $sold = (int) $row['quota'] - (int) $row['stock'];
                    if ($quota < $sold) {
                        $pdo->rollBack();
                        $errors['quota'] = 'Kuota tidak boleh di bawah tiket yang sudah terjual (' . $sold . ').';
                    } else {
                        $pdo->prepare('UPDATE ticket_categories SET name = :name, price = :price, quota = :quota, stock = :stock WHERE id = :id')
                            ->execute([':name' => $form['name'], ':price' => $price, ':quota' => $quota, ':stock' => $quota - $sold, ':id' => $form['id']]);
                        $pdo->commit();
                        flash('success', 'Kategori ' . $form['name'] . ' diperbarui.');
                        redirect('categories.php');
                    }
                } else {
                    $pdo->prepare('INSERT INTO ticket_categories (event_id, name, price, quota, stock) VALUES (:event, :name, :price, :quota, :quota2)')
                        ->execute([':event' => $event['id'], ':name' => $form['name'], ':price' => $price, ':quota' => $quota, ':quota2' => $quota]);
                    flash('success', 'Kategori ' . $form['name'] . ' ditambahkan.');
                    redirect('categories.php');
                }
            } catch (PDOException $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors['general'] = 'Kategori belum tersimpan. Coba lagi sebentar lagi.';
            }
        }
    }
} elseif (isset($_GET['edit'])) {
    foreach ($event['categories'] as $cat) {
        if ($cat['id'] === (int) $_GET['edit']) {
            $form = ['id' => $cat['id'], 'name' => $cat['name'], 'price' => (string) $cat['price'], 'quota' => (string) $cat['quota']];
        }
    }
}

// Muat ulang setelah kemungkinan perubahan
$categories = (getEvents($pdo)[0] ?? $event)['categories'];
$editing    = $form['id'] > 0;

// ----- FRONTEND (Mushallina) -----
$pageTitle   = 'Kategori tiket';
$navActive   = 'admin';
$adminActive = 'categories';
$base        = '../';
$invalid     = fn (string $f): string => isset($errors[$f]) ? ' is-invalid' : '';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <div class="page-head">
        <div>
            <h1>Kategori tiket</h1>
            <p>Atur nama, harga, dan kuota tiket. Stok berkurang otomatis saat ada pemesanan.</p>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/admin-tabs.php'; ?>
    <?php include __DIR__ . '/../includes/flash.php'; ?>
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger" role="alert"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <div class="admin-grid">
        <section aria-labelledby="listTitle">
            <h2 id="listTitle" class="visually-hidden">Daftar kategori</h2>
            <?php if (!$categories): ?>
                <div class="empty">
                    <p class="empty-title">Belum ada kategori tiket.</p>
                    <p class="mb-0">Tambahkan kategori pertama lewat formulir di samping.</p>
                </div>
            <?php else: ?>
            <div class="table-wrap">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th scope="col">Kategori</th><th scope="col" class="num">Harga</th><th scope="col" class="num">Kuota</th><th scope="col" class="num">Terjual</th><th scope="col" class="num">Sisa</th><th scope="col"><span class="visually-hidden">Aksi</span></th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><strong><?= e($cat['name']) ?></strong></td>
                                <td class="num"><?= e(rupiah($cat['price'])) ?></td>
                                <td class="num"><?= (int) $cat['quota'] ?></td>
                                <td class="num"><?= (int) $cat['sold'] ?></td>
                                <td class="num"><?= (int) $cat['stock'] ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-ghost" href="categories.php?edit=<?= (int) $cat['id'] ?>">Edit</a>
                                        <form method="post" action="categories.php" data-confirm="Hapus kategori <?= e($cat['name']) ?>? Tindakan ini tidak bisa dibatalkan.">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                                            <button class="btn btn-danger-ghost" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <aside class="nt-card" aria-labelledby="formTitle">
            <h2 id="formTitle"><?= $editing ? 'Edit kategori' : 'Tambah kategori' ?></h2>
            <form method="post" action="categories.php" class="needs-validation" novalidate>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
                <div class="mb-3">
                    <label class="form-label" for="name">Nama kategori</label>
                    <input class="form-control<?= $invalid('name') ?>" type="text" id="name" name="name" maxlength="50" required placeholder="Contoh: Regular" value="<?= e($form['name']) ?>">
                    <div class="invalid-feedback"><?= e($errors['name'] ?? 'Isi nama kategori.') ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="price">Harga per tiket (Rp)</label>
                    <input class="form-control<?= $invalid('price') ?>" type="number" id="price" name="price" min="1" step="1" required inputmode="numeric" value="<?= e($form['price']) ?>">
                    <div class="invalid-feedback"><?= e($errors['price'] ?? 'Harga harus lebih dari 0.') ?></div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="quota">Kuota</label>
                    <input class="form-control<?= $invalid('quota') ?>" type="number" id="quota" name="quota" min="1" step="1" required inputmode="numeric" value="<?= e($form['quota']) ?>">
                    <div class="invalid-feedback"><?= e($errors['quota'] ?? 'Kuota minimal 1 tiket.') ?></div>
                    <?php if ($editing): ?><div class="form-hint">Kuota tidak bisa lebih kecil dari tiket yang sudah terjual.</div><?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><?= $editing ? 'Simpan perubahan' : 'Tambah kategori' ?></button>
                    <?php if ($editing): ?><a class="btn btn-ghost" href="categories.php">Batal</a><?php endif; ?>
                </div>
            </form>
        </aside>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
