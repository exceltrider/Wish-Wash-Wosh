<?php
/**
 * Endpoint Backend Transaksi Laundry (Input Order, Update Status, Hapus)
 * Role: Kasir (Operasional) & Admin | Prepared Statements + Access Control + Dual Logging
 * Bagian Backend (Novri) - Wish Wash Wosh
 *
 * Prinsip Keamanan:
 * - Total harga SELALU dihitung di sisi server berdasarkan harga resmi di tabel `layanan`,
 *   bukan mempercayai nilai total_harga dari form/browser.
 * - Nomor nota di-generate otomatis oleh server dengan format unik WWW-YYYYMMDD-XXX.
 * - Validasi bisnis (Denying Access): menolak berat_qty <= 0 dan menolak status 'Diambil'
 *   apabila status_bayar masih 'Belum Lunas'.
 */

define('APP_ACCESS', true);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/access_control.php';
require_once __DIR__ . '/../includes/logger.php';

// Hanya Kasir (dalam jam kerja 07:00-21:00) atau Admin yang boleh memproses transaksi
wajib_role(['kasir', 'admin'], $conn, '../error/403.php', '../index.php');
terapkan_access_control($conn, '../lockscreen.php', '../error/jam_kerja.php');

$redirectDefault = ($_SESSION['role'] === 'kasir') ? '../kasir/dashboard.php' : '../admin/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $redirectDefault);
    exit;
}

/**
 * Membuat nomor nota unik harian dengan format: WWW-YYYYMMDD-XXX
 */
function generate_nomor_nota(mysqli $conn): string
{
    $prefix = 'WWW-' . date('Ymd') . '-';
    $like   = $prefix . '%';

    $stmt = $conn->prepare('SELECT no_nota FROM transaksi WHERE no_nota LIKE ? ORDER BY no_nota DESC LIMIT 1');
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $nextSeq = 1;
    if ($row && !empty($row['no_nota'])) {
        $lastNum = (int)substr($row['no_nota'], -3);
        $nextSeq = $lastNum + 1;
    }

    return $prefix . str_pad((string)$nextSeq, 3, '0', STR_PAD_LEFT);
}

$aksi = trim($_POST['aksi'] ?? '');

switch ($aksi) {
    // ========================================================================
    // 1. SIMPAN TRANSAKSI BARU (HITUNG TOTAL DI SERVER + AUTO NO NOTA)
    // ========================================================================
    case 'tambah':
        $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
        $noHp          = trim($_POST['no_hp'] ?? '');
        $idLayanan     = (int)($_POST['id_layanan'] ?? 0);
        $beratQty      = $_POST['berat_qty'] ?? 0;
        $statusBayar   = trim($_POST['status_bayar'] ?? 'Belum Lunas');
        $idKasir       = (int)$_SESSION['user_id'];

        $allowedBayar = ['Belum Lunas', 'Lunas'];
        if (!in_array($statusBayar, $allowedBayar, true)) {
            $statusBayar = 'Belum Lunas';
        }

        if ($namaPelanggan === '' || $noHp === '' || $idLayanan <= 0) {
            $_SESSION['flash_error'] = 'Nama pelanggan, nomor HP, dan paket layanan wajib diisi.';
            header('Location: ../kasir/transaksi_baru.php');
            exit;
        }

        // Ambil harga resmi langsung dari tabel `layanan` (anti manipulasi harga client)
        $stmtLyn = $conn->prepare('SELECT id, nama_paket, satuan, harga FROM layanan WHERE id = ? LIMIT 1');
        $stmtLyn->bind_param('i', $idLayanan);
        $stmtLyn->execute();
        $layanan = $stmtLyn->get_result()->fetch_assoc();
        $stmtLyn->close();

        if (!$layanan) {
            $_SESSION['flash_error'] = 'Paket layanan yang dipilih tidak ditemukan di database.';
            header('Location: ../kasir/transaksi_baru.php');
            exit;
        }

        // Validasi Bisnis (Access Control - Denying Access): tolak berat_qty <= 0
        $cekValid = validasi_transaksi_baru($beratQty, $layanan['harga']);
        if (!$cekValid['valid']) {
            catat_log(
                $conn,
                'SECURITY',
                'Denying Access: Percobaan input transaksi tidak valid (berat_qty=' . $beratQty . ') untuk pelanggan ' . $namaPelanggan . '.'
            );
            $_SESSION['flash_error'] = $cekValid['pesan'];
            header('Location: ../kasir/transaksi_baru.php');
            exit;
        }

        $beratFloat   = round((float)$beratQty, 2);
        $hargaSatuan  = (float)$layanan['harga'];
        $totalHarga   = round($beratFloat * $hargaSatuan, 2);
        $statusCucian = 'Antrian';
        $noNota       = generate_nomor_nota($conn);

        $stmtIns = $conn->prepare(
            'INSERT INTO transaksi
                (no_nota, nama_pelanggan, no_hp, id_layanan, berat_qty, total_harga, status_cucian, status_bayar, id_kasir)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmtIns->bind_param(
            'sssiddssi',
            $noNota,
            $namaPelanggan,
            $noHp,
            $idLayanan,
            $beratFloat,
            $totalHarga,
            $statusCucian,
            $statusBayar,
            $idKasir
        );

        if ($stmtIns->execute()) {
            catat_log(
                $conn,
                'TRANSAKSI',
                'Input transaksi baru ' . $noNota . ' | Pelanggan: ' . $namaPelanggan . ' | Paket: ' . $layanan['nama_paket'] . ' (' . $beratFloat . ' ' . $layanan['satuan'] . ') | Total: Rp ' . number_format($totalHarga, 0, ',', '.') . ' | Bayar: ' . $statusBayar
            );
            $_SESSION['flash_success'] = 'Transaksi ' . $noNota . ' berhasil disimpan (Total: Rp ' . number_format($totalHarga, 0, ',', '.') . ').';
            $stmtIns->close();
            header('Location: ../kasir/cetak_nota.php?nota=' . urlencode($noNota));
            exit;
        }

        $stmtIns->close();
        $_SESSION['flash_error'] = 'Gagal menyimpan transaksi baru ke database.';
        header('Location: ../kasir/transaksi_baru.php');
        exit;

    // ========================================================================
    // 2. UPDATE STATUS CUCIAN & STATUS PEMBAYARAN
    // ========================================================================
    case 'update_status':
        $id           = (int)($_POST['id'] ?? 0);
        $statusCucian = trim($_POST['status_cucian'] ?? '');
        $statusBayar  = trim($_POST['status_bayar'] ?? '');
        $returnTo     = trim($_POST['return_to'] ?? '../kasir/dashboard.php');

        // Amankan redirect internal agar tidak terjadi open redirect
        $allowedReturns = ['../kasir/dashboard.php', '../kasir/daftar_transaksi.php'];
        $targetRedirect = in_array($returnTo, $allowedReturns, true) ? $returnTo : '../kasir/dashboard.php';

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID transaksi tidak valid.';
            header('Location: ' . $targetRedirect);
            exit;
        }

        $stmtGet = $conn->prepare('SELECT no_nota, status_cucian, status_bayar FROM transaksi WHERE id = ? LIMIT 1');
        $stmtGet->bind_param('i', $id);
        $stmtGet->execute();
        $trx = $stmtGet->get_result()->fetch_assoc();
        $stmtGet->close();

        if (!$trx) {
            $_SESSION['flash_error'] = 'Data transaksi tidak ditemukan.';
            header('Location: ' . $targetRedirect);
            exit;
        }

        // Jika salah satu tidak dikirim di form, pertahankan nilai eksisting dari DB
        $finalCucian = ($statusCucian !== '') ? $statusCucian : $trx['status_cucian'];
        $finalBayar  = ($statusBayar  !== '') ? $statusBayar  : $trx['status_bayar'];

        // Validasi Bisnis (Denying Access): Tolak 'Diambil' jika masih 'Belum Lunas'
        $cekStatus = validasi_ubah_status_cucian($finalCucian, $finalBayar);
        if (!$cekStatus['valid']) {
            catat_log(
                $conn,
                'SECURITY',
                'Denying Access: Gagal ubah status ' . $trx['no_nota'] . ' menjadi "' . $finalCucian . '" saat status bayar "' . $finalBayar . '".'
            );
            $_SESSION['flash_error'] = $cekStatus['pesan'];
            header('Location: ' . $targetRedirect);
            exit;
        }

        $stmtUpd = $conn->prepare('UPDATE transaksi SET status_cucian = ?, status_bayar = ? WHERE id = ?');
        $stmtUpd->bind_param('ssi', $finalCucian, $finalBayar, $id);

        if ($stmtUpd->execute()) {
            catat_log(
                $conn,
                'TRANSAKSI',
                'Update transaksi ' . $trx['no_nota'] . ' | Cucian: ' . $trx['status_cucian'] . ' -> ' . $finalCucian . ' | Bayar: ' . $trx['status_bayar'] . ' -> ' . $finalBayar
            );
            $_SESSION['flash_success'] = 'Status transaksi ' . $trx['no_nota'] . ' berhasil diperbarui.';
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui status transaksi.';
        }
        $stmtUpd->close();

        header('Location: ' . $targetRedirect);
        exit;

    // ========================================================================
    // 3. HAPUS TRANSAKSI
    // ========================================================================
    case 'hapus':
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID transaksi tidak valid.';
            header('Location: ' . $redirectDefault);
            exit;
        }

        $stmtGet = $conn->prepare('SELECT no_nota, nama_pelanggan, total_harga FROM transaksi WHERE id = ? LIMIT 1');
        $stmtGet->bind_param('i', $id);
        $stmtGet->execute();
        $trx = $stmtGet->get_result()->fetch_assoc();
        $stmtGet->close();

        if (!$trx) {
            $_SESSION['flash_error'] = 'Transaksi tidak ditemukan.';
            header('Location: ' . $redirectDefault);
            exit;
        }

        $stmtDel = $conn->prepare('DELETE FROM transaksi WHERE id = ?');
        $stmtDel->bind_param('i', $id);
        if ($stmtDel->execute()) {
            catat_log(
                $conn,
                'CRUD',
                'Menghapus transaksi ' . $trx['no_nota'] . ' atas nama ' . $trx['nama_pelanggan'] . ' (Rp ' . number_format((float)$trx['total_harga'], 0, ',', '.') . ').'
            );
            $_SESSION['flash_success'] = 'Transaksi ' . $trx['no_nota'] . ' berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus transaksi.';
        }
        $stmtDel->close();

        header('Location: ' . $redirectDefault);
        exit;

    default:
        $_SESSION['flash_error'] = 'Aksi transaksi tidak dikenali.';
        header('Location: ' . $redirectDefault);
        exit;
}
