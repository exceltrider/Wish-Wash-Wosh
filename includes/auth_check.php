<?php
/**
 * Modul Authorization & Session Validation (Role Guard + Revoking Access)
 * Bagian Backend (Novri) - Wish Wash Wosh
 */

if (!defined('APP_ACCESS')) {
    die('Akses langsung ke file sistem tidak diizinkan!');
}

require_once __DIR__ . '/logger.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

/**
 * Memastikan pengguna sudah memiliki sesi login yang valid.
 * Jika belum login, langsung redirect ke halaman login.
 */
function wajib_login(string $redirect_login = '../index.php'): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['username']) || empty($_SESSION['role'])) {
        header('Location: ' . $redirect_login . '?error=belum_login');
        exit;
    }
}

/**
 * Memvalidasi dua lapis keamanan sekaligus:
 * 1. Revoking Access: Memeriksa ulang ke database apakah status user masih 'aktif'.
 *    Jika Admin mengubah status menjadi 'nonaktif', user langsung di-logout paksa.
 * 2. Authorization (Role Guard): Memastikan role user termasuk dalam $allowed_roles.
 *    Jika mencoba menembak URL role lain, catat log SECURITY dan redirect ke error/403.php.
 *
 * @param array  $allowed_roles  Contoh: ['admin'] atau ['admin', 'owner']
 * @param mysqli $conn           Koneksi database aktif
 * @param string $redirect_403   Path ke halaman 403
 * @param string $redirect_login Path ke halaman login
 */
function wajib_role(
    array $allowed_roles,
    mysqli $conn,
    string $redirect_403 = '../error/403.php',
    string $redirect_login = '../index.php'
): void {
    wajib_login($redirect_login);

    $userId = (int)$_SESSION['user_id'];

    // Cek status & role terbaru langsung dari database (Prepared Statement)
    $stmt = $conn->prepare('SELECT id, username, nama_lengkap, role, status FROM users WHERE id = ? LIMIT 1');
    if (!$stmt) {
        http_response_code(500);
        die('Terjadi kesalahan validasi sesi pengguna.');
    }

    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $userDb = $result->fetch_assoc();
    $stmt->close();

    // Kasus 1: Akun dihapus atau dinonaktifkan oleh Admin (Revoking Access)
    if (!$userDb || strtolower($userDb['status']) !== 'aktif') {
        $override = [
            'id_user'  => $userId,
            'username' => $_SESSION['username'] ?? 'unknown',
            'role'     => $_SESSION['role'] ?? 'unknown',
        ];
        catat_log(
            $conn,
            'SECURITY',
            'Revoking Access: Sesi dihentikan paksa karena akun berstatus nonaktif atau tidak ditemukan.',
            $override
        );

        $_SESSION = [];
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
        session_destroy();

        header('Location: ' . $redirect_login . '?error=akun_nonaktif');
        exit;
    }

    // Sinkronkan role sesi dengan database agar tidak bisa dimanipulasi
    $_SESSION['role']         = $userDb['role'];
    $_SESSION['username']     = $userDb['username'];
    $_SESSION['nama_lengkap'] = $userDb['nama_lengkap'];

    // Kasus 2: User mencoba mengakses halaman role lain (Authorization Violation -> 403)
    $normalizedAllowed = array_map('strtolower', $allowed_roles);
    if (!in_array(strtolower($userDb['role']), $normalizedAllowed, true)) {
        $targetUrl = $_SERVER['REQUEST_URI'] ?? 'unknown';
        catat_log(
            $conn,
            'SECURITY',
            'Authorization ditolak (403): Role ' . $userDb['role'] . ' mencoba mengakses ' . $targetUrl
        );

        http_response_code(403);
        $sep = str_contains($redirect_403, '?') ? '&' : '?';
        header('Location: ' . $redirect_403 . $sep . 'role=' . urlencode($userDb['role']) . '&target=' . urlencode($targetUrl));
        exit;
    }
}
