<?php
/**
 * Proses Autentikasi & Proteksi Brute Force (Salah 3x -> Blokir 30 Detik)
 * Bagian Security (Maul) - Wish Wash Wosh
 *
 * Fitur Keamanan:
 * 1. MySQLi Prepared Statements ($conn->prepare + bind_param) -> anti SQL Injection.
 * 2. password_verify() -> verifikasi hash BCRYPT/Argon2ID tanpa menyimpan plaintext.
 * 3. Cek status akun ('aktif' vs 'nonaktif') -> Revoking Access saat login.
 * 4. Brute-force guard berbasis server timestamp ($_SESSION['login_attempts'] & $_SESSION['block_until']).
 * 5. session_regenerate_id(true) saat login sukses -> anti Session Fixation.
 * 6. Dual Logging via catat_log() (dengan fallback langsung ke logs/system_log.txt).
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

/**
 * Helper logging aman: memakai catat_log() milik Novri bila tersedia,
 * atau fallback menulis langsung ke logs/system_log.txt bila dipanggil terpisah.
 */
function maul_log_event(mysqli $conn, string $aksi, string $deskripsi, ?array $overrideUser = null): void
{
    if (function_exists('catat_log')) {
        catat_log($conn, $aksi, $deskripsi, $overrideUser);
        return;
    }

    $waktu    = date('Y-m-d H:i:s');
    $username = $overrideUser['username'] ?? ($_SESSION['username'] ?? 'guest');
    $idUser   = $overrideUser['id_user']  ?? ($_SESSION['user_id']  ?? 'NULL');
    $role     = $overrideUser['role']     ?? ($_SESSION['role']     ?? 'guest');
    $ip       = $_SERVER['REMOTE_ADDR']   ?? '127.0.0.1';
    $ref      = $_SERVER['HTTP_REFERER']  ?? '-';
    $url      = $_SERVER['REQUEST_URI']   ?? '/proses_login.php';
    $agent    = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown-Agent';
    $desc     = preg_replace('/[\r\n]+/', ' ', trim($deskripsi));

    $logFile = defined('SYSTEM_LOG_FILE') ? SYSTEM_LOG_FILE : (__DIR__ . '/logs/system_log.txt');
    if (!is_dir(dirname($logFile))) {
        @mkdir(dirname($logFile), 0755, true);
    }

    $line = "[{$waktu}] | User: {$username} (ID: {$idUser}) | Role: {$role} | Aksi: {$aksi} | IP: {$ip} | Referrer: {$ref} | URL: {$url} | Agent: {$agent} | Deskripsi: {$desc}" . PHP_EOL;
    @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

// 1. Hanya terima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// 2. Validasi sisi server: apakah sesi sedang dalam masa blokir 30 detik?
if (!empty($_SESSION['block_until'])) {
    if (time() < (int)$_SESSION['block_until']) {
        header('Location: blokir.php');
        exit;
    }
    // Masa blokir telah habis -> bersihkan state blokir
    unset($_SESSION['block_until']);
    $_SESSION['login_attempts'] = 0;
}

// 3. Ambil & validasi input dasar
$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: index.php?error=kosong');
    exit;
}

// 4. Ambil data user dengan MySQLi Prepared Statement (Anti SQL Injection)
$stmt = $conn->prepare(
    'SELECT id, username, nama_lengkap, password, role, status FROM users WHERE username = ? LIMIT 1'
);

if (!$stmt) {
    http_response_code(500);
    die('Terjadi kesalahan sistem autentikasi.');
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

// 5. Cek apakah user ada & password cocok menggunakan password_verify()
$passwordValid = ($user !== null) && password_verify($password, $user['password']);

if (!$passwordValid) {
    // Hitung percobaan gagal berturut-turut di session server
    $attempts = (int)($_SESSION['login_attempts'] ?? 0) + 1;
    $_SESSION['login_attempts'] = $attempts;

    $guestMeta = [
        'id_user'  => $user['id'] ?? null,
        'username' => $username,
        'role'     => $user['role'] ?? 'guest',
    ];

    // Jika salah 3 kali berturut-turut -> Blokir 30 detik (Brute-Force Protection)
    if ($attempts >= 3) {
        $_SESSION['block_until']    = time() + 30;
        $_SESSION['login_attempts'] = 0;
        $_SESSION['blocked_user']   = $username;

        maul_log_event(
            $conn,
            'SECURITY',
            'Brute-Force Guard aktif: Gagal login 3/3 berturut-turut untuk username "' . $username . '". Akses diblokir 30 detik.',
            $guestMeta
        );

        header('Location: blokir.php');
        exit;
    }

    maul_log_event(
        $conn,
        'SECURITY',
        'Login gagal (Percobaan ' . $attempts . '/3) untuk username "' . $username . '".',
        $guestMeta
    );

    $_SESSION['login_error'] = 'Username atau password salah (Percobaan ' . $attempts . '/3).';
    header('Location: index.php?attempt=' . $attempts);
    exit;
}

// 6. Cek Status Akun (Revoking Access: tolak login jika status 'nonaktif')
if (strtolower((string)$user['status']) !== 'aktif') {
    maul_log_event(
        $conn,
        'SECURITY',
        'Login ditolak (Revoking Access): Akun @' . $user['username'] . ' berstatus nonaktif.',
        [
            'id_user'  => (int)$user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]
    );

    $_SESSION['login_error'] = 'Akun Anda sedang dinonaktifkan oleh Admin. Hubungi administrator sistem.';
    header('Location: index.php?error=nonaktif');
    exit;
}

// 7. Login Berhasil -> Regenerasi Session ID (anti Session Fixation) & reset counter
session_regenerate_id(true);
unset($_SESSION['login_attempts'], $_SESSION['block_until'], $_SESSION['blocked_user'], $_SESSION['login_error']);

$_SESSION['user_id']             = (int)$user['id'];
$_SESSION['username']            = $user['username'];
$_SESSION['nama_lengkap']        = $user['nama_lengkap'];
$_SESSION['role']                = strtolower($user['role']);
$_SESSION['status']              = strtolower($user['status']);
$_SESSION['is_locked']           = false;
$_SESSION['last_activity']       = time();
$_SESSION['redirect_after_lock'] = '';

maul_log_event(
    $conn,
    'LOGIN',
    'Login berhasil sebagai ' . strtoupper($user['role']) . ' (@' . $user['username'] . ').'
);

// 8. Arahkan ke dashboard sesuai role
$roleRedirects = [
    'admin' => 'admin/dashboard.php',
    'kasir' => 'kasir/dashboard.php',
    'owner' => 'owner/dashboard.php',
];

$tujuan = $roleRedirects[$_SESSION['role']] ?? 'index.php';
header('Location: ' . $tujuan);
exit;
