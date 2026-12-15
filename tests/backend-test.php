<?php
/**
 * tests/backend-test.php
 *
 * Skrip tes backend NyalaTIX. Dijalankan dari terminal, bukan dari browser.
 *
 *   Bagian A (selalu): fungsi query & aturan stok, di database terpisah `nyalatix_test`
 *                      yang dibuat dari database/nyalatix.sql lalu dihapus lagi.
 *   Bagian B (opsional): alur lewat HTTP ke web yang sedang jalan (login, role, pemesanan,
 *                      ubah status). Memakai database `nyalatix` asli; data uji dihapus di akhir.
 *
 * Cara pakai (dari folder repo):
 *   C:\xampp\php\php.exe tests\backend-test.php
 *   C:\xampp\php\php.exe tests\backend-test.php --http=http://localhost:8000
 * Opsi lain: --host=localhost --user=root --pass=
 *
 * Kode keluar 0 kalau semua lolos, 1 kalau ada yang gagal.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Jalankan dari terminal.');
}

$opt  = getopt('', ['http::', 'host::', 'user::', 'pass::']);
$host = $opt['host'] ?? 'localhost';
$user = $opt['user'] ?? 'root';
$pass = $opt['pass'] ?? '';
$http = isset($opt['http']) ? rtrim((string) $opt['http'], '/') : null;

$root = dirname(__DIR__);
require $root . '/src/includes/functions.php';
require $root . '/src/includes/queries.php';
date_default_timezone_set('Asia/Jakarta');

// Fungsi bantu pengujian.
$passed = 0;
$failed = [];

function check(string $name, callable $fn): void
{
    global $passed, $failed;
    try {
        $fn();
        $passed++;
        echo "  \033[32mLOLOS\033[0m  $name\n";
    } catch (Throwable $e) {
        $failed[] = $name;
        echo "  \033[31mGAGAL\033[0m  $name\n         -> " . $e->getMessage() . "\n";
    }
}

function ok(bool $cond, string $msg): void
{
    if (!$cond) {
        throw new Exception($msg);
    }
}

/** Jalankan $fn dan pastikan melempar exception kelas $class. */
function throwsA(string $class, callable $fn): Throwable
{
    try {
        $fn();
    } catch (Throwable $e) {
        ok($e instanceof $class, 'Exception ' . get_class($e) . ' ("' . $e->getMessage() . '"), seharusnya ' . $class);
        return $e;
    }
    throw new Exception("Seharusnya melempar $class, tapi tidak.");
}

function connect(string $host, string $user, string $pass, ?string $db = null): PDO
{
    $dsn = "mysql:host={$host};charset=utf8mb4" . ($db ? ";dbname={$db}" : '');
    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

function stockOf(PDO $pdo, int $catId): int
{
    $s = $pdo->prepare('SELECT stock FROM ticket_categories WHERE id = ?');
    $s->execute([$catId]);
    return (int) $s->fetchColumn();
}

function countRows(PDO $pdo, string $table): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}

// Pengujian fungsi database dan stok.
echo "\nBagian A: fungsi query & aturan stok (database nyalatix_test)\n";

try {
    $server = connect($host, $user, $pass);
} catch (PDOException $e) {
    echo "  Tidak bisa terhubung ke MySQL ($host, user $user). Pastikan MySQL di XAMPP sudah Start.\n";
    exit(1);
}

$sql = file_get_contents($root . '/database/nyalatix.sql');
$sql = preg_replace('/(CREATE DATABASE IF NOT EXISTS|USE)\s+nyalatix\b/', '$1 nyalatix_test', $sql);
$server->exec('DROP DATABASE IF EXISTS nyalatix_test');
foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $stmt) {
    if (trim(preg_replace('/^\s*--.*$/m', '', $stmt)) !== '') {
        $server->exec($stmt);
    }
}
$pdo = connect($host, $user, $pass, 'nyalatix_test');

try {
    // ID kategori dari data awal: 1 Regular (500), 2 Premium (180), 3 VIP (70)
    [$REG, $PRE, $VIP] = [1, 2, 3];
    $VISITOR = 2;

    check('Skema punya 5 tabel sesuai ERD', function () use ($pdo) {
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        sort($tables);
        ok($tables === ['booking_items', 'bookings', 'events', 'ticket_categories', 'users'], 'Tabel: ' . implode(', ', $tables));
    });

    check('Hash akun contoh cocok dengan kata sandi 123456', function () use ($pdo) {
        foreach ($pdo->query('SELECT email, password FROM users') as $u) {
            ok(password_verify('123456', $u['password']), "Kata sandi {$u['email']} bukan 123456");
        }
    });

    check('getEvents(): 1 acara, 3 kategori urut harga, terjual = 0', function () use ($pdo) {
        $events = getEvents($pdo);
        ok(count($events) === 1, 'Jumlah acara ' . count($events));
        ok(array_column($events[0]['categories'], 'name') === ['Regular', 'Premium', 'VIP'], 'Urutan kategori salah');
        ok(array_sum(array_column($events[0]['categories'], 'sold')) === 0, 'Terjual awal bukan 0');
    });

    check('getEventById(): id tidak ada mengembalikan null', function () use ($pdo) {
        ok(getEventById($pdo, 999) === null, 'Seharusnya null');
    });

    $first = null;
    check('createBooking() banyak kategori: total, stok, rincian, status Pending', function () use ($pdo, $REG, $VIP, $VISITOR, &$first) {
        $first = createBooking($pdo, $VISITOR, [
            ['category_id' => $REG, 'quantity' => 2],
            ['category_id' => $VIP, 'quantity' => 1],
        ]);
        ok($first['total_price'] === 2 * 150000 + 650000, 'Total ' . $first['total_price']);
        ok($first['status'] === 'Pending', 'Status ' . $first['status']);
        ok(stockOf($pdo, $REG) === 498 && stockOf($pdo, $VIP) === 69, 'Stok tidak berkurang dengan benar');
        ok(countRows($pdo, 'booking_items') === 2, 'Jumlah booking_items ' . countRows($pdo, 'booking_items'));
        $row = $pdo->query('SELECT booking_code, total_price FROM bookings WHERE id = ' . $first['booking_id'])->fetch();
        ok((int) $row['total_price'] === $first['total_price'], 'Total di database berbeda');
        ok($row['booking_code'] === $first['booking_code'], 'Kode di database berbeda dengan yang dikembalikan');
    });

    check('Kode pesanan berformat NTX-YYYYMMDD-0001 (tanggal WIB hari ini)', function () use (&$first) {
        ok((bool) preg_match('/^NTX-' . date('Ymd') . '-\d{4,}$/', $first['booking_code'] ?? ''), 'Kode ' . ($first['booking_code'] ?? '-'));
    });

    check('Kode pesanan selalu unik (20 pesanan berturut-turut)', function () use ($pdo, $REG, $VISITOR) {
        $codes = [];
        for ($i = 0; $i < 20; $i++) {
            $codes[] = createBooking($pdo, $VISITOR, [['category_id' => $REG, 'quantity' => 1]])['booking_code'];
        }
        ok(count(array_unique($codes)) === 20, 'Ada kode kembar');
        ok(stockOf($pdo, $REG) === 478, 'Stok Regular ' . stockOf($pdo, $REG));
    });

    check('Kategori yang sama dikirim dua kali digabung jadi satu baris', function () use ($pdo, $PRE, $VISITOR) {
        $b = createBooking($pdo, $VISITOR, [
            ['category_id' => $PRE, 'quantity' => 1],
            ['category_id' => $PRE, 'quantity' => 2],
        ]);
        ok(count($b['items']) === 1 && $b['items'][0]['quantity'] === 3, 'Item tidak digabung');
        ok(stockOf($pdo, $PRE) === 177, 'Stok Premium ' . stockOf($pdo, $PRE));
    });

    check('Pesan melebihi stok ditolak, stok & data tidak berubah (rollback)', function () use ($pdo, $REG, $VIP, $VISITOR) {
        $before = [stockOf($pdo, $REG), stockOf($pdo, $VIP), countRows($pdo, 'bookings'), countRows($pdo, 'booking_items')];
        $e = throwsA(RuntimeException::class, fn () => createBooking($pdo, $VISITOR, [
            // Kategori valid ini harus ikut dibatalkan saat kategori lain gagal.
            ['category_id' => $REG, 'quantity' => 1],
            ['category_id' => $VIP, 'quantity' => 1000],
        ]));
        ok(!($e instanceof PDOException), 'Yang keluar error database, bukan pesan stok');
        ok(str_contains($e->getMessage(), 'tidak mencukupi'), 'Pesan: ' . $e->getMessage());
        $after = [stockOf($pdo, $REG), stockOf($pdo, $VIP), countRows($pdo, 'bookings'), countRows($pdo, 'booking_items')];
        ok($before === $after, 'Ada perubahan yang tidak di-rollback');
        ok(!$pdo->inTransaction(), 'Transaksi masih terbuka');
    });

    check('Daftar item kosong, jumlah 0, dan jumlah negatif ditolak', function () use ($pdo, $REG, $VISITOR) {
        throwsA(InvalidArgumentException::class, fn () => createBooking($pdo, $VISITOR, []));
        throwsA(InvalidArgumentException::class, fn () => createBooking($pdo, $VISITOR, [['category_id' => $REG, 'quantity' => 0]]));
        throwsA(InvalidArgumentException::class, fn () => createBooking($pdo, $VISITOR, [['category_id' => $REG, 'quantity' => -5]]));
        throwsA(InvalidArgumentException::class, fn () => reduceStock($pdo, $REG, 0));
    });

    check('Kategori yang tidak ada ditolak dan di-rollback', function () use ($pdo, $VISITOR) {
        $before = countRows($pdo, 'bookings');
        throwsA(RuntimeException::class, fn () => createBooking($pdo, $VISITOR, [['category_id' => 999, 'quantity' => 1]]));
        ok(countRows($pdo, 'bookings') === $before, 'Pesanan tetap tersimpan');
    });

    $vipAll = null;
    check('Batas stok: pesan tepat sisa stok berhasil, 1 tiket lagi ditolak', function () use ($pdo, $VIP, $VISITOR, &$vipAll) {
        $vipAll = createBooking($pdo, $VISITOR, [['category_id' => $VIP, 'quantity' => stockOf($pdo, $VIP)]]);
        ok(stockOf($pdo, $VIP) === 0, 'Stok VIP ' . stockOf($pdo, $VIP));
        throwsA(RuntimeException::class, fn () => createBooking($pdo, $VISITOR, [['category_id' => $VIP, 'quantity' => 1]]));
    });

    check('Status Pending -> Confirmed: stok tidak berubah', function () use ($pdo, $REG, &$first) {
        $before = stockOf($pdo, $REG);
        $r = updateBookingStatus($pdo, $first['booking_id'], 'Confirmed');
        ok($r['old_status'] === 'Pending' && $r['status'] === 'Confirmed', 'Hasil ' . json_encode($r));
        ok(stockOf($pdo, $REG) === $before, 'Stok berubah');
    });

    check('Status -> Cancelled: stok semua kategori dikembalikan', function () use ($pdo, $REG, $VIP, &$first) {
        [$reg, $vip] = [stockOf($pdo, $REG), stockOf($pdo, $VIP)];
        updateBookingStatus($pdo, $first['booking_id'], 'Cancelled');
        ok(stockOf($pdo, $REG) === $reg + 2 && stockOf($pdo, $VIP) === $vip + 1, 'Stok tidak kembali');
    });

    check('Cancelled -> Cancelled lagi: stok tidak bertambah dua kali', function () use ($pdo, $REG, &$first) {
        $before = stockOf($pdo, $REG);
        $r = updateBookingStatus($pdo, $first['booking_id'], 'Cancelled');
        ok($r['old_status'] === $r['status'], 'Status seharusnya tidak berubah');
        ok(stockOf($pdo, $REG) === $before, 'Stok bertambah lagi');
    });

    check('Cancelled -> Pending: stok dipotong ulang', function () use ($pdo, $REG, &$first) {
        $before = stockOf($pdo, $REG);
        updateBookingStatus($pdo, $first['booking_id'], 'Pending');
        ok(stockOf($pdo, $REG) === $before - 2, 'Stok tidak dipotong ulang');
    });

    check('Cancelled -> Confirmed saat stok sudah habis: ditolak, status tetap Cancelled', function () use ($pdo, $VIP, &$vipAll, $VISITOR) {
        updateBookingStatus($pdo, $vipAll['booking_id'], 'Cancelled');
        createBooking($pdo, $VISITOR, [['category_id' => $VIP, 'quantity' => stockOf($pdo, $VIP)]]);
        throwsA(RuntimeException::class, fn () => updateBookingStatus($pdo, $vipAll['booking_id'], 'Confirmed'));
        $st = $pdo->query('SELECT status FROM bookings WHERE id = ' . $vipAll['booking_id'])->fetchColumn();
        ok($st === 'Cancelled', 'Status jadi ' . $st);
        ok(stockOf($pdo, $VIP) === 0, 'Stok VIP ' . stockOf($pdo, $VIP));
        ok(!$pdo->inTransaction(), 'Transaksi masih terbuka');
    });

    check('Status tidak dikenal dan pesanan tidak ada ditolak', function () use ($pdo, &$first) {
        throwsA(InvalidArgumentException::class, fn () => updateBookingStatus($pdo, $first['booking_id'], 'Paid'));
        throwsA(InvalidArgumentException::class, fn () => updateBookingStatus($pdo, $first['booking_id'], 'confirmed'));
        throwsA(RuntimeException::class, fn () => updateBookingStatus($pdo, 99999, 'Confirmed'));
    });

    check('Aturan stok: terjual = kuota - stok, cocok dengan pesanan aktif', function () use ($pdo) {
        $active = $pdo->query("SELECT bi.category_id, SUM(bi.quantity) q FROM booking_items bi
                               JOIN bookings b ON b.id = bi.booking_id WHERE b.status <> 'Cancelled'
                               GROUP BY bi.category_id")->fetchAll(PDO::FETCH_KEY_PAIR);
        foreach (getEvents($pdo)[0]['categories'] as $c) {
            ok($c['sold'] === (int) ($active[$c['id']] ?? 0), "Kategori {$c['name']}: terjual {$c['sold']}, pesanan aktif " . ($active[$c['id']] ?? 0));
        }
    });

    check('getBookings(): pengunjung hanya melihat pesanannya sendiri, ada rincian item', function () use ($pdo, $REG) {
        $pdo->exec("INSERT INTO users (name, email, password, role) VALUES ('Lain', 'lain@nyalatix.test', 'x', 'pengunjung')");
        $other = (int) $pdo->lastInsertId();
        createBooking($pdo, $other, [['category_id' => $REG, 'quantity' => 1]]);
        $own = getBookings($pdo, $other);
        ok(count($own) === 1 && $own[0]['user_id'] === $other, 'Pesanan milik orang lain ikut tampil');
        ok(count($own[0]['items']) === 1 && $own[0]['items'][0]['category_name'] === 'Regular', 'Rincian item salah');
        ok(count(getBookings($pdo)) === countRows($pdo, 'bookings'), 'Admin tidak melihat semua pesanan');
    });

    check('Constraint: email unik, kategori yang sudah dipesan tidak bisa dihapus', function () use ($pdo, $REG) {
        throwsA(PDOException::class, fn () => $pdo->exec("INSERT INTO users (name, email, password) VALUES ('X', 'admin@nyalatix.test', 'x')"));
        throwsA(PDOException::class, fn () => $pdo->exec("DELETE FROM ticket_categories WHERE id = $REG"));
    });

    check('Fungsi bantu: escape, rupiah, tanggal, jam, badge', function () {
        ok(e('<b>"x"</b>') === '&lt;b&gt;&quot;x&quot;&lt;/b&gt;', 'e() tidak meng-escape');
        ok(rupiah(1500000) === 'Rp 1.500.000', 'rupiah() ' . rupiah(1500000));
        ok(tanggal_id('2026-12-31') === '31 Desember 2026', 'tanggal_id() ' . tanggal_id('2026-12-31'));
        ok(tanggal_id(null) === '' && tanggal_id('bukan tanggal') === '', 'tanggal_id() input kosong/salah');
        ok(jam('19:00:00') === '19.00', 'jam() ' . jam('19:00:00'));
        ok(str_contains(status_badge('Confirmed'), 'status-confirmed'), 'Badge Confirmed');
        ok(!str_contains(status_badge('<x>'), '<x>'), 'Badge tidak meng-escape');
    });
} finally {
    $pdo = null;
    $server->exec('DROP DATABASE IF EXISTS nyalatix_test');
    echo "  (database nyalatix_test sudah dihapus)\n";
}

// Pengujian HTTP.
if ($http === null) {
    echo "\nBagian B dilewati. Tambahkan --http=http://localhost:8000 untuk tes alur lewat web.\n";
} else {
    echo "\nBagian B: alur lewat HTTP ($http, database nyalatix)\n";

    $jar = [];
    /** Kirim request tanpa mengikuti redirect. Mengembalikan [status, location, body]. */
    $req = function (string $method, string $path, array $data = []) use ($http, &$jar): array {
        $headers = ['Content-Type: application/x-www-form-urlencoded'];
        if ($jar) {
            $headers[] = 'Cookie: ' . implode('; ', array_map(fn ($k, $v) => "$k=$v", array_keys($jar), $jar));
        }
        $ctx = stream_context_create(['http' => [
            'method' => $method, 'header' => implode("\r\n", $headers),
            'content' => $method === 'POST' ? http_build_query($data) : '',
            'follow_location' => 0, 'ignore_errors' => true, 'timeout' => 15,
        ]]);
        $body = @file_get_contents($http . '/' . ltrim($path, '/'), false, $ctx);
        if ($body === false) {
            throw new Exception("Tidak bisa membuka $http/$path");
        }
        $status = 0;
        $location = '';
        $responseHeaders = function_exists('http_get_last_response_headers')
            ? (http_get_last_response_headers() ?? [])
            : ($http_response_header ?? []);
        foreach ($responseHeaders as $h) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) {
                $status = (int) $m[1];
                $location = '';
            } elseif (stripos($h, 'Location:') === 0) {
                $location = trim(substr($h, 9));
            } elseif (stripos($h, 'Set-Cookie:') === 0 && preg_match('/^Set-Cookie:\s*([^=]+)=([^;]*)/i', $h, $m)) {
                if ($m[2] === '' || $m[2] === 'deleted') {
                    unset($jar[$m[1]]);
                } else {
                    $jar[$m[1]] = $m[2];
                }
            }
        }
        return [$status, $location, $body];
    };
    $redirectsTo = function (array $res, string $target): void {
        ok(in_array($res[0], [301, 302, 303], true), "Status {$res[0]}, seharusnya redirect ke $target");
        ok(str_ends_with(parse_url($res[1], PHP_URL_PATH) ?? '', $target), "Redirect ke '{$res[1]}', seharusnya $target");
    };

    try {
        $real = connect($host, $user, $pass, 'nyalatix');
    } catch (PDOException $e) {
        echo "  Database nyalatix belum ada. Import database/nyalatix.sql dulu lewat phpMyAdmin.\n";
        exit(1);
    }
    $email = 'uji' . time() . '@nyalatix.test';
    $xss    = '<script>alert(1)</script>';
    $cat    = $real->query('SELECT id, name, stock FROM ticket_categories WHERE stock > 1 ORDER BY price LIMIT 1')->fetch();
    $code   = null;

    try {
        check('Beranda & detail acara terbuka tanpa login', function () use ($req) {
            foreach (['index.php', 'event.php', 'login.php', 'register.php'] as $p) {
                [$st, , $body] = $req('GET', $p);
                ok($st === 200, "$p status $st");
                ok(!preg_match('/(Fatal error|Warning|Notice|Deprecated|Uncaught)\b/', $body), "$p menampilkan pesan error PHP");
            }
        });

        check('Halaman terbatas mengarahkan tamu ke login', function () use ($req, $redirectsTo) {
            $redirectsTo($req('GET', 'booking.php'), 'login.php');
            $redirectsTo($req('GET', 'my-bookings.php'), 'login.php');
            $redirectsTo($req('GET', 'admin/index.php'), 'login.php');
            $redirectsTo($req('GET', 'admin/categories.php'), 'login.php');
        });

        check('Daftar: data tidak valid ditolak dengan pesan', function () use ($req) {
            [, , $b] = $req('POST', 'register.php', ['name' => '', 'email' => 'bukan-email', 'password' => '123', 'password_confirm' => '456']);
            // Periksa penanda is-invalid dan pesan dari server karena teks bawaan selalu ada di HTML.
            ok(substr_count($b, ' is-invalid') >= 4, 'Kolom yang salah tidak ditandai is-invalid oleh server');
            ok(str_contains($b, 'Isi nama lengkap (maksimal 100 karakter)'), 'Pesan nama dari server tidak muncul');
        });

        check('Daftar: akun baru berhasil, email yang sama ditolak', function () use ($req, $redirectsTo, $email, $xss) {
            $data = ['name' => $xss, 'email' => $email, 'password' => 'rahasia123', 'password_confirm' => 'rahasia123'];
            $redirectsTo($req('POST', 'register.php', $data), 'login.php');
            [, , $b] = $req('POST', 'register.php', $data);
            ok(str_contains($b, 'sudah terdaftar'), 'Email ganda tidak ditolak');
        });

        check('Login: sandi salah ditolak dengan pesan umum', function () use ($req, $email) {
            [, , $b] = $req('POST', 'login.php', ['email' => $email, 'password' => 'salah-sandi']);
            ok(str_contains($b, 'Email atau kata sandi salah'), 'Pesan login gagal tidak muncul');
            [, , $b] = $req('POST', 'login.php', ['email' => 'tidakada@nyalatix.test', 'password' => 'apasaja']);
            ok(str_contains($b, 'Email atau kata sandi salah'), 'Email tidak terdaftar memberi pesan berbeda');
        });

        check('Login pengunjung berhasil, nama di-escape (anti-XSS)', function () use ($req, $redirectsTo, $email, $xss) {
            $redirectsTo($req('POST', 'login.php', ['email' => $email, 'password' => 'rahasia123']), 'index.php');
            [, , $b] = $req('GET', 'index.php');
            ok(!str_contains($b, $xss), 'Nama tampil mentah: XSS');
            ok(str_contains($b, e($xss)), 'Nama tidak tampil di navbar');
            $redirectsTo($req('GET', 'login.php'), 'index.php');
        });

        check('Pengunjung tidak bisa membuka halaman admin', function () use ($req, $redirectsTo) {
            $redirectsTo($req('GET', 'admin/index.php'), 'index.php');
            $redirectsTo($req('GET', 'admin/bookings.php'), 'index.php');
        });

        check('Pesan tanpa tiket & melebihi stok ditolak dengan pesan', function () use ($req, $cat) {
            [, , $b] = $req('POST', 'booking.php', ['qty' => [$cat['id'] => 0]]);
            ok(str_contains($b, 'Pilih minimal satu tiket'), 'Pesanan kosong tidak ditolak');
            [, , $b] = $req('POST', 'booking.php', ['qty' => [$cat['id'] => (int) $cat['stock'] + 1]]);
            ok(str_contains($b, 'tidak mencukupi'), 'Pesanan melebihi stok tidak ditolak');
            ok(!str_contains($b, 'SQLSTATE'), 'Pesan error SQL tampil');
        });

        check('Pesan tiket berhasil: stok berkurang, muncul di Pesananku', function () use ($req, $redirectsTo, $real, $cat, &$code) {
            $redirectsTo($req('POST', 'booking.php', ['qty' => [$cat['id'] => 2]]), 'my-bookings.php');
            ok(stockOf($real, (int) $cat['id']) === (int) $cat['stock'] - 2, 'Stok tidak berkurang 2');
            [, , $b] = $req('GET', 'my-bookings.php');
            ok((bool) preg_match('/NTX-\d{8}-\d{4,}/', $b, $m), 'Kode pesanan tidak tampil');
            $code = $m[0];
            ok(str_contains($b, 'Pending'), 'Status Pending tidak tampil');
            [, , $b] = $req('GET', 'my-bookings.php?q=' . urlencode($code));
            ok(str_contains($b, $code), 'Pencarian kode tidak menemukan pesanan');
            [, , $b] = $req('GET', 'my-bookings.php?q=TIDAK-ADA-XYZ');
            ok(str_contains($b, 'Tidak ada pesanan yang cocok'), 'Pencarian kosong tidak memberi pesan');
        });

        check('Logout menghapus session', function () use ($req, $redirectsTo) {
            $redirectsTo($req('GET', 'logout.php'), 'index.php');
            $redirectsTo($req('GET', 'my-bookings.php'), 'login.php');
        });

        check('Admin: login, cari pesanan, batalkan, stok kembali', function () use ($req, $redirectsTo, $real, $cat, &$code) {
            $redirectsTo($req('POST', 'login.php', ['email' => 'admin@nyalatix.test', 'password' => '123456']), 'admin/index.php');
            [, , $b] = $req('GET', 'admin/index.php');
            ok(str_contains($b, 'Tiket terjual'), 'Dashboard tidak tampil');
            [, , $b] = $req('GET', 'admin/bookings.php?q=' . urlencode((string) $code));
            ok(str_contains($b, (string) $code), 'Pesanan tidak ditemukan lewat pencarian admin');
            $id = (int) $real->query('SELECT id FROM bookings WHERE booking_code = ' . $real->quote((string) $code))->fetchColumn();
            $redirectsTo($req('POST', 'admin/bookings.php', ['booking_id' => $id, 'new_status' => 'Cancelled']), 'bookings.php');
            ok(stockOf($real, (int) $cat['id']) === (int) $cat['stock'], 'Stok tidak kembali setelah dibatalkan');
            $req('GET', 'logout.php');
        });
    } finally {
        // Bersihkan data uji: kembalikan stok pesanan yang belum dibatalkan, lalu hapus pesanan & akun uji.
        $uid = $real->prepare('SELECT id FROM users WHERE email = ?');
        $uid->execute([$email]);
        if ($uid = $uid->fetchColumn()) {
            foreach (getBookings($real, (int) $uid) as $b) {
                if ($b['status'] !== 'Cancelled') {
                    updateBookingStatus($real, $b['id'], 'Cancelled');
                }
            }
            $real->prepare('DELETE FROM bookings WHERE user_id = ?')->execute([$uid]);
            $real->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
        }
        echo "  (akun & pesanan uji sudah dihapus dari database nyalatix)\n";
    }
}

// Ringkasan hasil pengujian.
$total = $passed + count($failed);
echo "\nHasil: $passed dari $total tes lolos.\n";
if ($failed) {
    echo "Gagal:\n - " . implode("\n - ", $failed) . "\n";
    exit(1);
}
exit(0);
