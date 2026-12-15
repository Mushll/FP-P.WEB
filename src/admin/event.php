<?php
/* =====================================================================
   Admin: informasi acara + upload poster (FR-07, FR-08).
   Poster: hanya JPG/PNG, maks. 2 MB, disimpan dengan nama acak, poster lama dihapus setelah diganti.
   ===================================================================== */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/queries.php';

requireRole('admin', '../');

const POSTER_MAX_BYTES = 2 * 1024 * 1024;
$posterDir = dirname(__DIR__) . '/uploads/posters/';

$event  = getEvents($pdo)[0] ?? null;
$errors = [];
$old    = $event ? [
    'name'        => $event['name'],
    'description' => $event['description'],
    'event_date'  => $event['event_date'],
    'start_time'  => substr($event['start_time'], 0, 5),
    'end_time'    => substr($event['end_time'], 0, 5),
    'location'    => $event['location'],
] : ['name' => '', 'description' => '', 'event_date' => '', 'start_time' => '', 'end_time' => '', 'location' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $field) {
        $old[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
        $errors['name'] = 'Isi nama acara (maksimal 150 karakter).';
    }
    if ($old['description'] === '') {
        $errors['description'] = 'Isi deskripsi acara.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $old['event_date']);
    if (!$date || $date->format('Y-m-d') !== $old['event_date']) {
        $errors['event_date'] = 'Pilih tanggal acara.';
    }
    foreach (['start_time' => 'jam mulai', 'end_time' => 'jam selesai'] as $f => $label) {
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $old[$f])) {
            $errors[$f] = 'Isi ' . $label . '.';
        }
    }
    if (!isset($errors['start_time']) && !isset($errors['end_time']) && $old['end_time'] <= $old['start_time']) {
        $errors['end_time'] = 'Jam selesai harus setelah jam mulai.';
    }
    if ($old['location'] === '' || mb_strlen($old['location']) > 255) {
        $errors['location'] = 'Isi lokasi acara (maksimal 255 karakter).';
    }

    // Poster (opsional: kosong berarti poster lama dipertahankan)
    $newPoster = null;
    $file = $_FILES['poster'] ?? null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > POSTER_MAX_BYTES) {
            $errors['poster'] = 'Ukuran poster maksimal 2 MB.';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['poster'] = 'Poster gagal diunggah. Coba pilih file lagi.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
            if (!$ext || @getimagesize($file['tmp_name']) === false) {
                $errors['poster'] = 'Poster harus berformat JPG atau PNG.';
            } else {
                $newPoster = ['tmp' => $file['tmp_name'], 'ext' => $ext];
            }
        }
    }

    if (!$errors) {
        try {
            $posterName = $event['poster'] ?? null;
            if ($newPoster) {
                if (!is_dir($posterDir)) {
                    mkdir($posterDir, 0755, true);
                }
                $generated = bin2hex(random_bytes(12)) . '.' . $newPoster['ext'];
                if (!move_uploaded_file($newPoster['tmp'], $posterDir . $generated)) {
                    throw new RuntimeException('Poster tidak bisa disimpan di server.');
                }
                $oldPoster  = $posterName;
                $posterName = $generated;
            }

            $params = [
                ':name' => $old['name'], ':description' => $old['description'], ':event_date' => $old['event_date'],
                ':start_time' => $old['start_time'], ':end_time' => $old['end_time'],
                ':location' => $old['location'], ':poster' => $posterName,
            ];
            if ($event) {
                $params[':id'] = $event['id'];
                $pdo->prepare('UPDATE events SET name=:name, description=:description, event_date=:event_date,
                               start_time=:start_time, end_time=:end_time, location=:location, poster=:poster WHERE id=:id')
                    ->execute($params);
            } else {
                $pdo->prepare('INSERT INTO events (name, description, event_date, start_time, end_time, location, poster)
                               VALUES (:name, :description, :event_date, :start_time, :end_time, :location, :poster)')
                    ->execute($params);
            }

            if ($newPoster && !empty($oldPoster)) {
                $oldPath = $posterDir . basename($oldPoster);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            flash('success', 'Informasi acara tersimpan.');
            redirect('event.php');
        } catch (Throwable $ex) {
            if (!empty($generated) && is_file($posterDir . $generated)) {
                @unlink($posterDir . $generated);
            }
            $errors['general'] = 'Perubahan belum tersimpan. ' . ($ex instanceof RuntimeException ? $ex->getMessage() : 'Coba lagi sebentar lagi.');
        }
    }
}

// ----- FRONTEND (Mushallina) -----
$pageTitle   = 'Informasi acara';
$navActive   = 'admin';
$adminActive = 'event';
$base        = '../';
$posterSrc   = $event ? poster_url($event['poster'] ?? null, '../') : null;

$invalid = fn (string $f): string => isset($errors[$f]) ? ' is-invalid' : '';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main id="main" class="container nt-main">
    <div class="page-head">
        <div>
            <h1>Informasi acara</h1>
            <p>Perubahan langsung tampil di Beranda dan Detail Acara.</p>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/admin-tabs.php'; ?>
    <?php include __DIR__ . '/../includes/flash.php'; ?>
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger" role="alert"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form method="post" action="event.php" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="admin-grid">
            <div class="nt-card">
                <div class="mb-3">
                    <label class="form-label" for="name">Nama acara</label>
                    <input class="form-control<?= $invalid('name') ?>" type="text" id="name" name="name" maxlength="150" required value="<?= e($old['name']) ?>">
                    <div class="invalid-feedback"><?= e($errors['name'] ?? 'Isi nama acara.') ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea class="form-control<?= $invalid('description') ?>" id="description" name="description" rows="5" required><?= e($old['description']) ?></textarea>
                    <div class="invalid-feedback"><?= e($errors['description'] ?? 'Isi deskripsi acara.') ?></div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="event_date">Tanggal</label>
                        <input class="form-control<?= $invalid('event_date') ?>" type="date" id="event_date" name="event_date" required value="<?= e($old['event_date']) ?>">
                        <div class="invalid-feedback"><?= e($errors['event_date'] ?? 'Pilih tanggal acara.') ?></div>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label" for="start_time">Jam mulai</label>
                        <input class="form-control<?= $invalid('start_time') ?>" type="time" id="start_time" name="start_time" required value="<?= e($old['start_time']) ?>">
                        <div class="invalid-feedback"><?= e($errors['start_time'] ?? 'Isi jam mulai.') ?></div>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label" for="end_time">Jam selesai</label>
                        <input class="form-control<?= $invalid('end_time') ?>" type="time" id="end_time" name="end_time" required value="<?= e($old['end_time']) ?>">
                        <div class="invalid-feedback"><?= e($errors['end_time'] ?? 'Isi jam selesai.') ?></div>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="location">Lokasi</label>
                    <input class="form-control<?= $invalid('location') ?>" type="text" id="location" name="location" maxlength="255" required value="<?= e($old['location']) ?>">
                    <div class="invalid-feedback"><?= e($errors['location'] ?? 'Isi lokasi acara.') ?></div>
                </div>
                <button class="btn btn-primary px-4" type="submit">Simpan perubahan</button>
            </div>

            <div class="nt-card">
                <h2>Poster festival</h2>
                <img id="posterPreview" class="poster-preview" alt="Pratinjau poster"
                     src="<?= e($posterSrc ?? '') ?>"<?= $posterSrc ? '' : ' hidden' ?>>
                <?php if (!$posterSrc): ?><p class="form-hint mt-0">Belum ada poster.</p><?php endif; ?>
                <label class="form-label" for="poster"><?= $posterSrc ? 'Ganti poster' : 'Unggah poster' ?></label>
                <input class="form-control<?= $invalid('poster') ?>" type="file" id="poster" name="poster"
                       accept="image/jpeg,image/png" data-preview="#posterPreview" data-max-bytes="<?= POSTER_MAX_BYTES ?>">
                <div class="invalid-feedback"><?= e($errors['poster'] ?? 'Poster harus JPG atau PNG, maksimal 2 MB.') ?></div>
                <div class="form-hint">JPG atau PNG, maksimal 2 MB. Kosongkan untuk mempertahankan poster saat ini.</div>
            </div>
        </div>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
