<?php
/**
 * Endpoint JSON Validasi Status Blokir Server-Side (Brute Force 30 Detik)
 * Bagian Security (Maul) - Wish Wash Wosh
 *
 * Dipanggil oleh blokir.php untuk memverifikasi sisa waktu tunggu langsung ke server
 * agar countdown tidak bisa diakali hanya lewat inspect element/JavaScript browser.
 */

define('APP_ACCESS', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/app.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$blockUntil = (int)($_SESSION['block_until'] ?? 0);
$now        = time();

if ($blockUntil > $now) {
    echo json_encode([
        'blocked'           => true,
        'remaining_seconds' => $blockUntil - $now,
        'server_time'       => date('Y-m-d H:i:s', $now),
    ]);
    exit;
}

// Masa blokir habis -> bersihkan status blokir pada session server
unset($_SESSION['block_until'], $_SESSION['blocked_user']);
$_SESSION['login_attempts'] = 0;

echo json_encode([
    'blocked'           => false,
    'remaining_seconds' => 0,
    'server_time'       => date('Y-m-d H:i:s', $now),
]);
exit;
