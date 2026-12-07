<?php
/**
 * Modul Accountability (Dual Logging: MySQL activity_logs + logs/system_log.txt)
 * Bagian Backend (Novri) - Wish Wash Wosh
 */

if (!defined('APP_ACCESS')) {
    die('Akses langsung ke file sistem tidak diizinkan!');
}

/**
 * Mengambil alamat IP klien secara aman.
 */
function ambil_ip_klien(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($parts[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    $remote = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    return filter_var($remote, FILTER_VALIDATE_IP) ? $remote : '0.0.0.0';
}

/**
 * Mencatat setiap aktivitas penting secara ganda (Dual Logging):
 * 1. Insert ke tabel MySQL `activity_logs` dengan Prepared Statement.
 * 2. Append ke file teks `logs/system_log.txt` dengan informasi request lengkap.
 *
 * @param mysqli     $conn          Koneksi database aktif
 * @param string     $aksi          Salah satu ENUM: LOGIN, LOGOUT, LOCK, CRUD, TRANSAKSI, SECURITY
 * @param string     $deskripsi     Penjelasan rinci kejadian
 * @param array|null $override_user Opsional: ['id_user' => int|null, 'username' => string, 'role' => string]
 * @return bool
 */
function catat_log(mysqli $conn, string $aksi, string $deskripsi, ?array $override_user = null): bool
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }

    $allowedAksi = ['LOGIN', 'LOGOUT', 'LOCK', 'CRUD', 'TRANSAKSI', 'SECURITY'];
    $aksiUpper   = strtoupper(trim($aksi));
    if (!in_array($aksiUpper, $allowedAksi, true)) {
        $aksiUpper = 'CRUD';
    }

    // Identitas pelaku dari override atau sesi aktif
    $idUser   = $override_user['id_user']  ?? ($_SESSION['user_id']  ?? null);
    $username = $override_user['username'] ?? ($_SESSION['username'] ?? 'guest');
    $role     = $override_user['role']     ?? ($_SESSION['role']     ?? 'guest');

    $idUserInt = ($idUser !== null && is_numeric($idUser)) ? (int)$idUser : null;
    $username  = substr(trim((string)$username), 0, 50);
    $role      = substr(trim((string)$role), 0, 20);
    $deskripsi = trim($deskripsi);

    $ipAddress = ambil_ip_klien();
    $waktu     = date('Y-m-d H:i:s');
    $referrer  = $_SERVER['HTTP_REFERER']    ?? '-';
    $url       = $_SERVER['REQUEST_URI']     ?? 'CLI';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown-Agent';

    // Bersihkan karakter newline agar format satu baris log file tetap utuh (cegah log forging)
    $cleanDesc  = preg_replace('/[\r\n]+/', ' ', $deskripsi);
    $cleanRef   = preg_replace('/[\r\n]+/', ' ', $referrer);
    $cleanUrl   = preg_replace('/[\r\n]+/', ' ', $url);
    $cleanAgent = preg_replace('/[\r\n]+/', ' ', $userAgent);

    // 1. Simpan ke tabel MySQL `activity_logs` (MySQLi Prepared Statement)
    $dbSuccess = false;
    $sql = 'INSERT INTO activity_logs (id_user, username, role, aksi, deskripsi, ip_address, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param(
            'issssss',
            $idUserInt,
            $username,
            $role,
            $aksiUpper,
            $cleanDesc,
            $ipAddress,
            $waktu
        );
        $dbSuccess = $stmt->execute();
        $stmt->close();
    }

    // 2. Append ke file logs/system_log.txt
    $logFile = defined('SYSTEM_LOG_FILE') ? SYSTEM_LOG_FILE : (__DIR__ . '/../logs/system_log.txt');
    $logDir  = dirname($logFile);
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }

    $idLabel = $idUserInt !== null ? (string)$idUserInt : 'NULL';
    $barisLog = sprintf(
        "[%s] | User: %s (ID: %s) | Role: %s | Aksi: %s | IP: %s | Referrer: %s | URL: %s | Agent: %s | Deskripsi: %s%s",
        $waktu,
        $username,
        $idLabel,
        $role,
        $aksiUpper,
        $ipAddress,
        $cleanRef,
        $cleanUrl,
        $cleanAgent,
        $cleanDesc,
        PHP_EOL
    );

    $fileSuccess = (@file_put_contents($logFile, $barisLog, FILE_APPEND | LOCK_EX) !== false);

    return ($dbSuccess || $fileSuccess);
}

/**
 * Mengambil daftar activity log dari database untuk ditampilkan di halaman Admin & Owner.
 * Mendukung filter kategori aksi dan batas jumlah baris.
 *
 * @param mysqli $conn
 * @param string $filter_aksi Opsional: LOGIN, LOGOUT, LOCK, CRUD, TRANSAKSI, SECURITY
 * @param int    $limit       Maksimal baris (1 - 500)
 * @return array
 */
function ambil_activity_logs(mysqli $conn, string $filter_aksi = '', int $limit = 100): array
{
    $limit = max(1, min(500, $limit));
    $allowedAksi = ['LOGIN', 'LOGOUT', 'LOCK', 'CRUD', 'TRANSAKSI', 'SECURITY'];
    $filterUpper = strtoupper(trim($filter_aksi));

    $logs = [];

    if ($filterUpper !== '' && in_array($filterUpper, $allowedAksi, true)) {
        $sql = 'SELECT id, id_user, username, role, aksi, deskripsi, ip_address, created_at
                FROM activity_logs
                WHERE aksi = ?
                ORDER BY created_at DESC, id DESC
                LIMIT ?';
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('si', $filterUpper, $limit);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $logs[] = $row;
            }
            $stmt->close();
        }
    } else {
        $sql = 'SELECT id, id_user, username, role, aksi, deskripsi, ip_address, created_at
                FROM activity_logs
                ORDER BY created_at DESC, id DESC
                LIMIT ?';
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $logs[] = $row;
            }
            $stmt->close();
        }
    }

    return $logs;
}
