<?php
/**
 * Logout Aman (Pencatatan Log + Pembersihan Session & Cookie)
 * Bagian Security (Maul) - Wish Wash Wosh
 */

define('APP_ACCESS', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

if (file_exists(__DIR__ . '/includes/logger.php')) {
    require_once __DIR__ . '/includes/logger.php';
}

// 1. Catat event LOGOUT sebelum sesi dihapus (jika user memang sedang login)
if (!empty($_SESSION['user_id']) && !empty($_SESSION['username'])) {
    $deskripsi = 'Pengguna @' . $_SESSION['username'] . ' keluar (Logout) dari sistem secara aman.';

    if (function_exists('catat_log')) {
        catat_log($conn, 'LOGOUT', $deskripsi);
    } else {
        $waktu   = date('Y-m-d H:i:s');
        $ip      = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $ref     = $_SERVER['HTTP_REFERER'] ?? '-';
        $url     = $_SERVER['REQUEST_URI'] ?? '/logout.php';
        $agent   = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown-Agent';
        $logFile = defined('SYSTEM_LOG_FILE') ? SYSTEM_LOG_FILE : (__DIR__ . '/logs/system_log.txt');
        $line    = "[{$waktu}] | User: {$_SESSION['username']} (ID: {$_SESSION['user_id']}) | Role: " . ($_SESSION['role'] ?? 'unknown') . " | Aksi: LOGOUT | IP: {$ip} | Referrer: {$ref} | URL: {$url} | Agent: {$agent} | Deskripsi: {$deskripsi}" . PHP_EOL;
        @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }
}

// 2. Kosongkan seluruh variabel session
$_SESSION = [];

// 3. Hapus cookie session PHP di browser secara eksplisit
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 4. Hancurkan sesi di sisi server
session_destroy();

// 5. Arahkan kembali ke halaman login dengan status logout
header('Location: index.php?status=logout');
exit;
