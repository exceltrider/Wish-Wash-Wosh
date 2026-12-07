<?php
/**
 * Skrip Simulasi Uji SQL Injection Lokal (CLI & Browser)
 * Bagian Security (Maul) - Wish Wash Wosh
 *
 * Tujuan:
 * Membuktikan bahwa query autentikasi berbasis MySQLi Prepared Statements
 * ($conn->prepare() + bind_param()) memperlakukan seluruh payload SQL Injection
 * sebagai literal string murni sehingga TIDAK dapat membypass login maupun
 * merusak tabel database (`DROP TABLE`).
 *
 * Cara Menjalankan:
 * - Browser : http://localhost/wish-wash-wosh/security/test_sqli_simulation.php
 * - CLI     : php security/test_sqli_simulation.php
 */

define('APP_ACCESS', true);

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

if (file_exists(__DIR__ . '/../includes/logger.php')) {
    require_once __DIR__ . '/../includes/logger.php';
}

// Batasi akses skrip simulasi hanya untuk localhost atau Admin/Owner
$clientIp     = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$isLocalhost  = (PHP_SAPI === 'cli') || in_array($clientIp, ['127.0.0.1', '::1'], true);
$isAdminOwner = in_array(strtolower((string)($_SESSION['role'] ?? '')), ['admin', 'owner'], true);

if (!$isLocalhost && !$isAdminOwner) {
    http_response_code(403);
    die('Akses ditolak: Skrip simulasi uji SQL Injection hanya diizinkan pada lingkungan lokal.');
}

/**
 * Fungsi target pengujian: pencarian user dengan MySQLi Prepared Statement.
 * Parameter `$inputUsername` diikat sebagai tipe string ('s') lewat bind_param(),
 * sehingga karakter kutip ('), komentar (--), atau titik koma (;) tidak pernah
 * dieksekusi sebagai sintaks SQL.
 */
function uji_pencarian_user_prepared(mysqli $conn, string $inputUsername): array
{
    $stmt = $conn->prepare('SELECT id, username, role, status FROM users WHERE username = ? LIMIT 1');
    if (!$stmt) {
        return ['matched' => false, 'rows' => 0, 'error' => $conn->error];
    }

    $stmt->bind_param('s', $inputUsername);
    $stmt->execute();
    $res = $stmt->get_result();
    $num = $res->num_rows;
    $stmt->close();

    return ['matched' => ($num > 0), 'rows' => $num, 'error' => ''];
}

/**
 * Menghitung jumlah baris di tabel `users` untuk memastikan payload DROP TABLE
 * tidak pernah menghapus atau mengubah struktur tabel.
 */
function hitung_baris_users(mysqli $conn): int
{
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM users');
    if (!$stmt) {
        return -1;
    }
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)($row['total'] ?? 0);
}

// Hitung jumlah user sebelum pengujian
$jumlahSebelum = hitung_baris_users($conn);

// Daftar payload SQL Injection berbahaya yang umum diujikan saat audit/wawancara
$daftarUji = [
    [
        'nama'    => 'Tautology Auth Bypass',
        'payload' => "' OR '1'='1",
        'tujuan'  => 'Mencoba memaksa klausa WHERE selalu bernilai TRUE.',
    ],
    [
        'nama'    => 'SQL Comment Truncation',
        'payload' => "admin'--",
        'tujuan'  => 'Mencoba memotong sisa query setelah username admin.',
    ],
    [
        'nama'    => 'Stacked Query Destruction',
        'payload' => "'; DROP TABLE users; --",
        'tujuan'  => 'Mencoba menyisipkan perintah hapus tabel users.',
    ],
    [
        'nama'    => 'Boolean Bypass + Limit',
        'payload' => "' OR 1=1 LIMIT 1 -- ",
        'tujuan'  => 'Mencoba mengambil baris akun pertama (biasanya Admin).',
    ],
    [
        'nama'    => 'UNION Based Injection',
        'payload' => "' UNION SELECT 1,'hacker','admin','aktif' -- ",
        'tujuan'  => 'Mencoba menyuntikkan baris palsu dengan role admin.',
    ],
];

$hasilSimulasi = [];
$semuaAman     = true;

foreach ($daftarUji as $uji) {
    $res = uji_pencarian_user_prepared($conn, $uji['payload']);
    $aman = (!$res['matched'] && $res['rows'] === 0);
    if (!$aman) {
        $semuaAman = false;
    }

    $hasilSimulasi[] = [
        'nama'    => $uji['nama'],
        'payload' => $uji['payload'],
        'tujuan'  => $uji['tujuan'],
        'rows'    => $res['rows'],
        'status'  => $aman ? 'TERBLOKIR (AMAN)' : 'RENTAN',
    ];
}

// Hitung ulang jumlah baris setelah semua payload (termasuk DROP TABLE) dijalankan
$jumlahSesudah = hitung_baris_users($conn);
$tabelUtuh     = ($jumlahSebelum === $jumlahSesudah && $jumlahSesudah > 0);
$kesimpulan    = ($semuaAman && $tabelUtuh) ? 'LULUS AUDIT (100% AMAN DARI SQLi)' : 'PERLU PERBAIKAN';

// Catat hasil simulasi audit ke activity_logs & logs/system_log.txt
if (function_exists('catat_log')) {
    catat_log(
        $conn,
        'SECURITY',
        'Simulasi Uji SQL Injection selesai (' . count($daftarUji) . ' payload diuji). Hasil: ' . $kesimpulan . '. Integritas tabel users: ' . $jumlahSebelum . ' -> ' . $jumlahSesudah . ' baris.'
    );
}

// Output mode CLI
if (PHP_SAPI === 'cli') {
    echo "=============================================================\n";
    echo " WISH WASH WOSH — SIMULASI UJI SQL INJECTION (PREPARED STMT) \n";
    echo "=============================================================\n";
    foreach ($hasilSimulasi as $i => $h) {
        echo ($i + 1) . ". {$h['nama']}\n";
        echo "   Payload : {$h['payload']}\n";
        echo "   Baris   : {$h['rows']} | Hasil: {$h['status']}\n";
    }
    echo "-------------------------------------------------------------\n";
    echo "Integritas tabel `users` : {$jumlahSebelum} baris -> {$jumlahSesudah} baris (" . ($tabelUtuh ? 'UTUH' : 'BERUBAH') . ")\n";
    echo "Kesimpulan Audit         : {$kesimpulan}\n";
    exit(0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Uji SQL Injection — Wish Wash Wosh</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #F4F6F8; color: #111111; margin: 0; padding: 32px 16px; }
        .wrap { max-width: 960px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 20px; padding: 28px; }
        h1 { margin: 0 0 6px; font-size: 22px; }
        .sub { color: #6B7280; font-size: 13px; margin: 0 0 20px; }
        .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 22px; }
        .card { padding: 16px; border-radius: 16px; border: 1px solid #E5E7EB; background: #F4F6F8; }
        .card.lime { background: #ECFCCB; border-color: #BEF264; }
        .card small { display: block; font-size: 11px; text-transform: uppercase; color: #4B5563; font-weight: 700; }
        .card strong { display: block; margin-top: 6px; font-size: 16px; font-family: ui-monospace, monospace; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #F3F4F6; vertical-align: top; }
        th { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; }
        code { font-family: ui-monospace, monospace; background: #F3F4F6; padding: 3px 7px; border-radius: 6px; font-size: 12px; color: #B91C1C; }
        .ok { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #ECFCCB; color: #3F6212; font-weight: 700; font-size: 11px; font-family: monospace; }
        .fail { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #FEE2E2; color: #991B1B; font-weight: 700; font-size: 11px; font-family: monospace; }
        .actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 999px; font-size: 12px; font-weight: 600; text-decoration: none; }
        .btn-dark { background: #111111; color: #FFFFFF; }
        .btn-light { background: #F4F6F8; color: #111111; border: 1px solid #E5E7EB; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Simulasi Uji SQL Injection (Prepared Statements)</h1>
    <p class="sub">Pengujian otomatis terhadap <code>SELECT ... FROM users WHERE username = ?</code> menggunakan <code>bind_param('s', $payload)</code>. Hasil tercatat di <code>activity_logs</code> dan <code>logs/system_log.txt</code>.</p>

    <div class="summary">
        <div class="card lime">
            <small>Kesimpulan Audit</small>
            <strong><?= htmlspecialchars($kesimpulan, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="card">
            <small>Integritas Tabel `users`</small>
            <strong><?= (int)$jumlahSebelum ?> &rarr; <?= (int)$jumlahSesudah ?> baris (<?= $tabelUtuh ? 'UTUH' : 'RUSAK' ?>)</strong>
        </div>
        <div class="card">
            <small>Total Payload Diuji</small>
            <strong><?= count($hasilSimulasi) ?> Payload SQLi</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Jenis Serangan</th>
                <th>Payload Uji</th>
                <th>Baris Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hasilSimulasi as $row): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                        <span style="font-size:11px;color:#6B7280;"><?= htmlspecialchars($row['tujuan'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td><code><?= htmlspecialchars($row['payload'], ENT_QUOTES, 'UTF-8') ?></code></td>
                    <td style="font-family:monospace;font-weight:700;"><?= (int)$row['rows'] ?></td>
                    <td>
                        <span class="<?= $row['rows'] === 0 ? 'ok' : 'fail' ?>">
                            <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="actions">
        <a href="audit_checklist.php" class="btn btn-dark">&larr; Kembali ke Audit Checklist</a>
        <a href="../index.php" class="btn btn-light">Halaman Login</a>
    </div>
</div>
</body>
</html>
