<?php
/**
 * Modul Access Control (Idle Timeout, Jam Kerja Kasir, dan Validasi Bisnis)
 * Bagian Backend (Novri) - Wish Wash Wosh
 */

if (!defined('APP_ACCESS')) {
    die('Akses langsung ke file sistem tidak diizinkan!');
}

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/logger.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

/**
 * Memeriksa apakah sesi pengguna sudah terkunci (manual) atau melewati batas idle 30 menit.
 * Jika ya, sesi dikunci dan diarahkan ke lockscreen.php tanpa menghapus halaman terakhir.
 */
function cek_idle_timeout(mysqli $conn, string $redirect_lock = '../lockscreen.php'): void
{
    $timeout = defined('IDLE_TIMEOUT_SECONDS') ? IDLE_TIMEOUT_SECONDS : 1800;
    $now     = time();

    // Jika sesi sudah dalam status terkunci manual
    if (!empty($_SESSION['is_locked']) && $_SESSION['is_locked'] === true) {
        header('Location: ' . $redirect_lock);
        exit;
    }

    // Jika aktivitas terakhir melewati batas idle (30 menit)
    if (isset($_SESSION['last_activity']) && ($now - (int)$_SESSION['last_activity']) > $timeout) {
        $_SESSION['is_locked']         = true;
        $_SESSION['locked_return_url'] = $_SERVER['REQUEST_URI'] ?? '';

        catat_log(
            $conn,
            'LOCK',
            'Sesi dikunci otomatis (Auto-Lock) karena tidak ada aktivitas selama lebih dari ' . ($timeout / 60) . ' menit.'
        );

        header('Location: ' . $redirect_lock . '?reason=idle');
        exit;
    }

    // Perbarui timestamp aktivitas terakhir
    $_SESSION['last_activity'] = $now;
}

/**
 * Pembatasan Jam Kerja khusus role 'kasir' (07:00 - 21:00 WIB).
 * Dapat dilewati saat pengujian jika $DEV_BYPASS_HOURS = true di config/app.php.
 */
function cek_jam_kerja_kasir(mysqli $conn, string $redirect_jam = '../error/jam_kerja.php'): void
{
    global $DEV_BYPASS_HOURS;

    $role = strtolower($_SESSION['role'] ?? '');
    if ($role !== 'kasir') {
        return;
    }

    if (!empty($DEV_BYPASS_HOURS) && $DEV_BYPASS_HOURS === true) {
        return;
    }

    $openHour  = defined('KASIR_OPEN_HOUR') ? KASIR_OPEN_HOUR : 7;
    $closeHour = defined('KASIR_CLOSE_HOUR') ? KASIR_CLOSE_HOUR : 21;

    $jamSekarang   = (int)date('G');
    $menitSekarang = (int)date('i');
    $totalMenit    = ($jamSekarang * 60) + $menitSekarang;
    $batasBuka     = $openHour * 60;      // 07:00 -> 420
    $batasTutup    = $closeHour * 60;     // 21:00 -> 1260

    if ($totalMenit < $batasBuka || $totalMenit > $batasTutup) {
        catat_log(
            $conn,
            'SECURITY',
            'Akses Kasir ditolak karena di luar jam operasional (07:00-21:00 WIB). Waktu server: ' . date('H:i:s') . ' WIB.'
        );

        header('Location: ' . $redirect_jam);
        exit;
    }
}

/**
 * Helper gabungan yang dapat dipanggil sekali di awal halaman terlindungi
 * setelah wajib_role().
 */
function terapkan_access_control(
    mysqli $conn,
    string $redirect_lock = '../lockscreen.php',
    string $redirect_jam = '../error/jam_kerja.php'
): void {
    cek_idle_timeout($conn, $redirect_lock);
    cek_jam_kerja_kasir($conn, $redirect_jam);
}

/**
 * Validasi Bisnis (Denying Access):
 * Menolak transaksi baru apabila berat/qty <= 0 atau harga satuan tidak valid.
 *
 * @param mixed $berat_qty
 * @param mixed $harga
 * @return array{valid: bool, pesan: string}
 */
function validasi_transaksi_baru($berat_qty, $harga): array
{
    if (!is_numeric($berat_qty) || (float)$berat_qty <= 0) {
        return [
            'valid' => false,
            'pesan' => 'Transaksi ditolak: Berat/Qty cucian harus lebih besar dari 0.',
        ];
    }

    if (!is_numeric($harga) || (float)$harga <= 0) {
        return [
            'valid' => false,
            'pesan' => 'Transaksi ditolak: Harga paket layanan tidak valid.',
        ];
    }

    return [
        'valid' => true,
        'pesan' => 'Validasi transaksi berhasil.',
    ];
}

/**
 * Validasi Bisnis (Denying Access):
 * Menolak perubahan status cucian menjadi 'Diambil' jika status_bayar belum 'Lunas'.
 *
 * @param string $status_baru
 * @param string $status_bayar
 * @return array{valid: bool, pesan: string}
 */
function validasi_ubah_status_cucian(string $status_baru, string $status_bayar): array
{
    $allowedCucian = ['Antrian', 'Dicuci', 'Selesai', 'Diambil'];
    $allowedBayar  = ['Belum Lunas', 'Lunas'];

    if (!in_array($status_baru, $allowedCucian, true)) {
        return [
            'valid' => false,
            'pesan' => 'Status cucian tidak valid.',
        ];
    }

    if (!in_array($status_bayar, $allowedBayar, true)) {
        return [
            'valid' => false,
            'pesan' => 'Status pembayaran tidak valid.',
        ];
    }

    if ($status_baru === 'Diambil' && $status_bayar !== 'Lunas') {
        return [
            'valid' => false,
            'pesan' => 'Akses ditolak: Cucian tidak dapat diubah ke status "Diambil" karena pembayaran masih "Belum Lunas".',
        ];
    }

    return [
        'valid' => true,
        'pesan' => 'Validasi perubahan status berhasil.',
    ];
}
