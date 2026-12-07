<?php
/**
 * Modul Auditing & Pemeriksaan Keamanan Internal (Konsep A5: Auditing)
 * Bagian Security (Maul) - Wish Wash Wosh
 *
 * Memeriksa dan mendemonstrasikan secara langsung:
 * 1. Pencegahan SQL Injection (MySQLi Prepared Statements: prepare + bind_param + execute).
 * 2. Pencegahan Stored/Reflected XSS (htmlspecialchars ENT_QUOTES UTF-8).
 * 3. Audit kualitas hash password di tabel `users` (BCRYPT / Argon2ID, nol plaintext).
 * 4. Audit proteksi `.htaccess` (Options -Indexes, ErrorDocument 403/404, file sensitif).
 * 5. Audit guard akses langsung (`APP_ACCESS`) dan izin tulis folder `logs/`.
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

// Batasi akses halaman audit hanya untuk localhost (demo lokal) atau sesi Admin/Owner
$clientIp     = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$isLocalhost  = (PHP_SAPI === 'cli') || in_array($clientIp, ['127.0.0.1', '::1'], true);
$isAdminOwner = in_array(strtolower((string)($_SESSION['role'] ?? '')), ['admin', 'owner'], true);

if (!$isLocalhost && !$isAdminOwner) {
    http_response_code(403);
    die('Akses ditolak: Halaman audit keamanan hanya dapat diakses dari localhost atau oleh Admin/Owner.');
}

/**
 * Helper sanitasi output HTML anti-XSS yang menjadi standar seluruh tampilan.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$auditResults = [];

// ============================================================================
// 1. AUDIT SQL INJECTION (MySQLi Prepared Statements)
// ============================================================================
$sqliPayloads = [
    "' OR '1'='1",
    "admin'--",
    "' UNION SELECT 1,'hacker','x','y','admin','aktif' -- ",
];

$sqliBypassed = 0;
foreach ($sqliPayloads as $payload) {
    $stmt = $conn->prepare('SELECT id, username FROM users WHERE username = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('s', $payload);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $sqliBypassed++;
        }
        $stmt->close();
    }
}

$auditResults[] = [
    'kategori' => 'SQL Injection Protection',
    'status'   => ($sqliBypassed === 0) ? 'PASS' : 'FAIL',
    'detail'   => ($sqliBypassed === 0)
        ? 'Seluruh ' . count($sqliPayloads) . ' payload SQLi klasik ("\' OR \'1\'=\'1", "admin\'--", "UNION SELECT") gagal menembus query Prepared Statements (0 baris bocor).'
        : 'Terdeteksi ' . $sqliBypassed . ' payload yang mengembalikan baris!',
];

// ============================================================================
// 2. AUDIT XSS PROTECTION (htmlspecialchars ENT_QUOTES UTF-8)
// ============================================================================
$xssSampleRaw     = '<script>alert("XSS")</script><img src=x onerror=alert(1)>';
$xssSampleEscaped = e($xssSampleRaw);
$xssSafe          = (!str_contains($xssSampleEscaped, '<script>') && str_contains($xssSampleEscaped, '&lt;script&gt;'));

$auditResults[] = [
    'kategori' => 'XSS Output Hardening',
    'status'   => $xssSafe ? 'PASS' : 'FAIL',
    'detail'   => 'Fungsi htmlspecialchars($val, ENT_QUOTES, "UTF-8") mengubah payload berbahaya menjadi entitas teks aman: ' . $xssSampleEscaped,
];

// ============================================================================
// 3. AUDIT HASH PASSWORD DI DATABASE (`users`)
// ============================================================================
$totalUsers   = 0;
$hashedUsers  = 0;
$weakAccounts = [];

$stmtUsers = $conn->prepare('SELECT username, password FROM users');
if ($stmtUsers) {
    $stmtUsers->execute();
    $resUsers = $stmtUsers->get_result();
    while ($u = $resUsers->fetch_assoc()) {
        $totalUsers++;
        $info = password_get_info($u['password']);
        if (!empty($info['algo']) && in_array($info['algoName'], ['bcrypt', 'argon2i', 'argon2id'], true)) {
            $hashedUsers++;
        } else {
            $weakAccounts[] = $u['username'];
        }
    }
    $stmtUsers->close();
}

$auditResults[] = [
    'kategori' => 'Password Hashing (BCRYPT/Argon2)',
    'status'   => ($totalUsers > 0 && $hashedUsers === $totalUsers) ? 'PASS' : 'FAIL',
    'detail'   => ($hashedUsers === $totalUsers)
        ? "{$hashedUsers}/{$totalUsers} akun pada tabel `users` tersimpan dalam format hash kriptografi kuat (BCRYPT/Argon2), 0 plaintext."
        : 'Akun belum ter-hash standar: ' . implode(', ', $weakAccounts),
];

// ============================================================================
// 4. AUDIT DIRECT ACCESS GUARD & `.htaccess`
// ============================================================================
$htaccessPath = __DIR__ . '/../.htaccess';
$htaccessText = file_exists($htaccessPath) ? (string)file_get_contents($htaccessPath) : '';
$hasNoIndex   = str_contains($htaccessText, 'Options -Indexes');
$hasErr403    = str_contains($htaccessText, 'ErrorDocument 403');
$hasErr404    = str_contains($htaccessText, 'ErrorDocument 404');
$hasGuardFile = file_exists(__DIR__ . '/../includes/direct_access_guard.php');

$htaccessOk = ($hasNoIndex && $hasErr403 && $hasErr404 && $hasGuardFile);
$auditResults[] = [
    'kategori' => 'Directory & Direct-Access Hardening',
    'status'   => $htaccessOk ? 'PASS' : 'WARN',
    'detail'   => 'Options -Indexes: ' . ($hasNoIndex ? 'OK' : 'MISSING')
        . ' | ErrorDocument 403/404: ' . (($hasErr403 && $hasErr404) ? 'OK' : 'MISSING')
        . ' | includes/direct_access_guard.php: ' . ($hasGuardFile ? 'OK' : 'MISSING'),
];

// ============================================================================
// 5. AUDIT IZIN TULIS LOG FILE (`logs/system_log.txt`)
// ============================================================================
$logFilePath = defined('SYSTEM_LOG_FILE') ? SYSTEM_LOG_FILE : (__DIR__ . '/../logs/system_log.txt');
$logDirOk    = is_dir(dirname($logFilePath)) && is_writable(dirname($logFilePath));
$logFileOk   = file_exists($logFilePath) && is_writable($logFilePath);

$auditResults[] = [
    'kategori' => 'Accountability Log File',
    'status'   => ($logDirOk && $logFileOk) ? 'PASS' : 'FAIL',
    'detail'   => ($logDirOk && $logFileOk)
        ? 'Folder logs/ dan file logs/system_log.txt tersedia serta dapat ditulis oleh PHP (' . filesize($logFilePath) . ' bytes).'
        : 'Periksa izin tulis (chmod/permission) pada folder logs/ dan file logs/system_log.txt.',
];

// Catat pelaksanaan audit ke activity_logs & system_log.txt
$passCount = count(array_filter($auditResults, fn($r) => $r['status'] === 'PASS'));
if (function_exists('catat_log')) {
    catat_log(
        $conn,
        'SECURITY',
        'Menjalankan Audit Checklist Keamanan A5: ' . $passCount . '/' . count($auditResults) . ' pemeriksaan berstatus PASS.'
    );
}

// Output CLI jika dijalankan lewat terminal
if (PHP_SAPI === 'cli') {
    echo "=== WISH WASH WOSH — SECURITY AUDIT CHECKLIST ===\n";
    echo "Waktu Audit : " . date('Y-m-d H:i:s') . " WIB\n\n";
    foreach ($auditResults as $idx => $item) {
        echo ($idx + 1) . ". [{$item['status']}] {$item['kategori']}\n";
        echo "   {$item['detail']}\n";
    }
    exit(0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Audit Checklist — Wish Wash Wosh</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #F4F6F8; color: #111111; margin: 0; padding: 32px 16px; }
        .wrap { max-width: 920px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 20px; padding: 28px; }
        h1 { margin: 0 0 6px; font-size: 22px; }
        .sub { color: #6B7280; font-size: 13px; margin: 0 0 22px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #F3F4F6; vertical-align: top; }
        th { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-weight: 700; font-size: 11px; font-family: monospace; }
        .PASS { background: #ECFCCB; color: #3F6212; }
        .WARN { background: #FEF08A; color: #854D0E; }
        .FAIL { background: #FEE2E2; color: #991B1B; }
        .meta { margin-top: 20px; padding: 14px 16px; background: #F4F6F8; border-radius: 14px; font-size: 12px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        code { font-family: ui-monospace, monospace; background: #F3F4F6; padding: 2px 6px; border-radius: 6px; font-size: 12px; }
        .actions { margin-top: 18px; display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 999px; font-size: 12px; font-weight: 600; text-decoration: none; }
        .btn-dark { background: #111111; color: #FFFFFF; }
        .btn-light { background: #F4F6F8; color: #111111; border: 1px solid #E5E7EB; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Security Audit Checklist — Wish Wash Wosh</h1>
    <p class="sub">Laporan verifikasi otomatis Konsep Keamanan A5 (Auditing, SQLi, XSS, Hashing, &amp; Hardening) &middot; Modul Maul</p>

    <table>
        <thead>
            <tr>
                <th style="width: 26%;">Aspek Audit</th>
                <th style="width: 12%;">Status</th>
                <th>Hasil Pemeriksaan Teknis</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($auditResults as $row): ?>
                <tr>
                    <td><strong><?= e($row['kategori']) ?></strong></td>
                    <td><span class="badge <?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                    <td><?= e($row['detail']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="meta">
        <span>Ringkasan: <strong><?= (int)$passCount ?> / <?= count($auditResults) ?> PASS</strong></span>
        <span>Waktu Server: <code><?= e(date('Y-m-d H:i:s')) ?> WIB</code></span>
        <span>Demo XSS Escaped: <code><?= e($xssSampleRaw) ?></code></span>
    </div>

    <div class="actions">
        <a href="test_sqli_simulation.php" class="btn btn-dark">Jalankan Simulasi Uji SQL Injection &rarr;</a>
        <a href="../index.php" class="btn btn-light">Kembali ke Login</a>
    </div>
</div>
</body>
</html>
