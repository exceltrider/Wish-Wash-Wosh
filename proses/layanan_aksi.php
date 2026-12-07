<?php
/**
 * Endpoint Backend CRUD Paket Layanan Laundry (Tambah, Edit, Hapus)
 * Khusus Role: Admin | Menggunakan MySQLi Prepared Statements + Dual Logging
 * Bagian Backend (Novri) - Wish Wash Wosh
 */

define('APP_ACCESS', true);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/access_control.php';
require_once __DIR__ . '/../includes/logger.php';

// Hanya Admin aktif yang berwenang mengelola katalog paket layanan
wajib_role(['admin'], $conn, '../error/403.php', '../index.php');
terapkan_access_control($conn, '../lockscreen.php', '../error/jam_kerja.php');

$redirectUrl   = '../admin/layanan.php';
$allowedSatuan = ['Kg', 'Pcs'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $redirectUrl);
    exit;
}

$aksi = trim($_POST['aksi'] ?? '');

switch ($aksi) {
    // ========================================================================
    // 1. TAMBAH PAKET LAYANAN
    // ========================================================================
    case 'tambah':
        $kodeLayanan  = strtoupper(trim($_POST['kode_layanan'] ?? ''));
        $namaPaket    = trim($_POST['nama_paket'] ?? '');
        $satuan       = trim($_POST['satuan'] ?? 'Kg');
        $harga        = (float)($_POST['harga'] ?? 0);
        $estimasiHari = (int)($_POST['estimasi_hari'] ?? 2);

        if ($kodeLayanan === '' || $namaPaket === '' || !in_array($satuan, $allowedSatuan, true) || $harga <= 0 || $estimasiHari < 1) {
            $_SESSION['flash_error'] = 'Pastikan kode layanan, nama paket, satuan (Kg/Pcs), harga (> 0), dan estimasi hari (>= 1) terisi benar.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Cek kode layanan unik
        $stmtCek = $conn->prepare('SELECT id FROM layanan WHERE kode_layanan = ? LIMIT 1');
        $stmtCek->bind_param('s', $kodeLayanan);
        $stmtCek->execute();
        $stmtCek->store_result();
        if ($stmtCek->num_rows > 0) {
            $stmtCek->close();
            $_SESSION['flash_error'] = 'Kode layanan "' . $kodeLayanan . '" sudah digunakan.';
            header('Location: ' . $redirectUrl);
            exit;
        }
        $stmtCek->close();

        $stmtIns = $conn->prepare(
            'INSERT INTO layanan (kode_layanan, nama_paket, satuan, harga, estimasi_hari) VALUES (?, ?, ?, ?, ?)'
        );
        $stmtIns->bind_param('sssdi', $kodeLayanan, $namaPaket, $satuan, $harga, $estimasiHari);

        if ($stmtIns->execute()) {
            catat_log(
                $conn,
                'CRUD',
                'Menambahkan paket layanan ' . $kodeLayanan . ' - ' . $namaPaket . ' (Rp ' . number_format($harga, 0, ',', '.') . '/' . $satuan . ', ' . $estimasiHari . ' hari).'
            );
            $_SESSION['flash_success'] = 'Paket layanan "' . $namaPaket . '" berhasil ditambahkan.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menambahkan paket layanan.';
        }
        $stmtIns->close();
        break;

    // ========================================================================
    // 2. EDIT PAKET LAYANAN
    // ========================================================================
    case 'edit':
        $id           = (int)($_POST['id'] ?? 0);
        $kodeLayanan  = strtoupper(trim($_POST['kode_layanan'] ?? ''));
        $namaPaket    = trim($_POST['nama_paket'] ?? '');
        $satuan       = trim($_POST['satuan'] ?? 'Kg');
        $harga        = (float)($_POST['harga'] ?? 0);
        $estimasiHari = (int)($_POST['estimasi_hari'] ?? 2);

        if ($id <= 0 || $kodeLayanan === '' || $namaPaket === '' || !in_array($satuan, $allowedSatuan, true) || $harga <= 0 || $estimasiHari < 1) {
            $_SESSION['flash_error'] = 'Data perubahan paket layanan tidak valid.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Cek duplikat kode_layanan pada baris lain
        $stmtCek = $conn->prepare('SELECT id FROM layanan WHERE kode_layanan = ? AND id <> ? LIMIT 1');
        $stmtCek->bind_param('si', $kodeLayanan, $id);
        $stmtCek->execute();
        $stmtCek->store_result();
        if ($stmtCek->num_rows > 0) {
            $stmtCek->close();
            $_SESSION['flash_error'] = 'Kode layanan "' . $kodeLayanan . '" sudah digunakan paket lain.';
            header('Location: ' . $redirectUrl);
            exit;
        }
        $stmtCek->close();

        $stmtUpd = $conn->prepare(
            'UPDATE layanan SET kode_layanan = ?, nama_paket = ?, satuan = ?, harga = ?, estimasi_hari = ? WHERE id = ?'
        );
        $stmtUpd->bind_param('sssdii', $kodeLayanan, $namaPaket, $satuan, $harga, $estimasiHari, $id);

        if ($stmtUpd->execute()) {
            catat_log(
                $conn,
                'CRUD',
                'Memperbarui paket layanan ID #' . $id . ' (' . $kodeLayanan . ' - ' . $namaPaket . ', Rp ' . number_format($harga, 0, ',', '.') . '/' . $satuan . ').'
            );
            $_SESSION['flash_success'] = 'Paket layanan "' . $namaPaket . '" berhasil diperbarui.';
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui paket layanan.';
        }
        $stmtUpd->close();
        break;

    // ========================================================================
    // 3. HAPUS PAKET LAYANAN
    // ========================================================================
    case 'hapus':
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID layanan tidak valid.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        $stmtGet = $conn->prepare('SELECT kode_layanan, nama_paket FROM layanan WHERE id = ? LIMIT 1');
        $stmtGet->bind_param('i', $id);
        $stmtGet->execute();
        $item = $stmtGet->get_result()->fetch_assoc();
        $stmtGet->close();

        if (!$item) {
            $_SESSION['flash_error'] = 'Paket layanan tidak ditemukan.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Cek apakah layanan sudah dipakai pada transaksi
        $stmtRel = $conn->prepare('SELECT COUNT(*) AS jml FROM transaksi WHERE id_layanan = ?');
        $stmtRel->bind_param('i', $id);
        $stmtRel->execute();
        $jmlPakai = (int)($stmtRel->get_result()->fetch_assoc()['jml'] ?? 0);
        $stmtRel->close();

        if ($jmlPakai > 0) {
            $_SESSION['flash_error'] = 'Layanan "' . $item['nama_paket'] . '" tidak dapat dihapus karena sudah tercatat pada ' . $jmlPakai . ' transaksi.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        $stmtDel = $conn->prepare('DELETE FROM layanan WHERE id = ?');
        $stmtDel->bind_param('i', $id);
        if ($stmtDel->execute()) {
            catat_log($conn, 'CRUD', 'Menghapus paket layanan ' . $item['kode_layanan'] . ' - ' . $item['nama_paket'] . '.');
            $_SESSION['flash_success'] = 'Paket layanan "' . $item['nama_paket'] . '" berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus paket layanan.';
        }
        $stmtDel->close();
        break;

    default:
        $_SESSION['flash_error'] = 'Aksi manajemen layanan tidak dikenali.';
        break;
}

header('Location: ' . $redirectUrl);
exit;
