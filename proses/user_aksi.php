<?php
/**
 * Endpoint Backend CRUD User (Tambah, Edit, Ubah Status / Revoking Access, Hapus)
 * Khusus Role: Admin | Menggunakan MySQLi Prepared Statements + Dual Logging
 * Bagian Backend (Novri) - Wish Wash Wosh
 */

define('APP_ACCESS', true);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/access_control.php';
require_once __DIR__ . '/../includes/logger.php';

// Hanya Admin aktif yang boleh menjalankan aksi manajemen user
wajib_role(['admin'], $conn, '../error/403.php', '../index.php');
terapkan_access_control($conn, '../lockscreen.php', '../error/jam_kerja.php');

$redirectUrl = '../admin/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $redirectUrl);
    exit;
}

$aksi = trim($_POST['aksi'] ?? '');
$allowedRoles  = ['admin', 'kasir', 'owner'];
$allowedStatus = ['aktif', 'nonaktif'];

switch ($aksi) {
    // ========================================================================
    // 1. TAMBAH USER BARU
    // ========================================================================
    case 'tambah':
        $username    = strtolower(trim($_POST['username'] ?? ''));
        $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
        $passwordRaw = $_POST['password'] ?? '';
        $roleBaru    = strtolower(trim($_POST['role'] ?? 'kasir'));
        $statusBaru  = strtolower(trim($_POST['status'] ?? 'aktif'));

        if ($username === '' || $namaLengkap === '' || strlen($passwordRaw) < 6) {
            $_SESSION['flash_error'] = 'Username, nama lengkap, dan password (minimal 6 karakter) wajib diisi.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        if (!preg_match('/^[a-z0-9_]{3,50}$/', $username)) {
            $_SESSION['flash_error'] = 'Username hanya boleh berisi huruf kecil, angka, dan garis bawah (3-50 karakter).';
            header('Location: ' . $redirectUrl);
            exit;
        }

        if (!in_array($roleBaru, $allowedRoles, true) || !in_array($statusBaru, $allowedStatus, true)) {
            $_SESSION['flash_error'] = 'Pilihan role atau status akun tidak valid.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Cek apakah username sudah dipakai
        $stmtCek = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmtCek->bind_param('s', $username);
        $stmtCek->execute();
        $stmtCek->store_result();
        if ($stmtCek->num_rows > 0) {
            $stmtCek->close();
            $_SESSION['flash_error'] = 'Username "' . $username . '" sudah terdaftar. Gunakan username lain.';
            header('Location: ' . $redirectUrl);
            exit;
        }
        $stmtCek->close();

        // Hash password menggunakan BCRYPT (PASSWORD_DEFAULT)
        $passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);

        $stmtIns = $conn->prepare(
            'INSERT INTO users (username, nama_lengkap, password, role, status) VALUES (?, ?, ?, ?, ?)'
        );
        $stmtIns->bind_param('sssss', $username, $namaLengkap, $passwordHash, $roleBaru, $statusBaru);

        if ($stmtIns->execute()) {
            catat_log(
                $conn,
                'CRUD',
                'Menambahkan user baru @' . $username . ' (' . $namaLengkap . ') dengan role ' . $roleBaru . ' [' . $statusBaru . '].'
            );
            $_SESSION['flash_success'] = 'User baru @' . $username . ' berhasil ditambahkan.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan user baru ke database.';
        }
        $stmtIns->close();
        break;

    // ========================================================================
    // 2. EDIT DATA / ROLE / STATUS / PASSWORD USER
    // ========================================================================
    case 'edit':
        $id          = (int)($_POST['id'] ?? 0);
        $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
        $roleBaru    = strtolower(trim($_POST['role'] ?? ''));
        $statusBaru  = strtolower(trim($_POST['status'] ?? ''));
        $passwordRaw = $_POST['password'] ?? '';

        if ($id <= 0 || $namaLengkap === '' || !in_array($roleBaru, $allowedRoles, true) || !in_array($statusBaru, $allowedStatus, true)) {
            $_SESSION['flash_error'] = 'Data perubahan user tidak valid.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Cegah Admin menonaktifkan akun dirinya sendiri yang sedang dipakai login
        if ($id === (int)$_SESSION['user_id'] && $statusBaru === 'nonaktif') {
            $_SESSION['flash_error'] = 'Anda tidak dapat menonaktifkan akun Anda sendiri saat sedang login.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Ambil data lama untuk catatan log
        $stmtOld = $conn->prepare('SELECT username, role, status FROM users WHERE id = ? LIMIT 1');
        $stmtOld->bind_param('i', $id);
        $stmtOld->execute();
        $oldUser = $stmtOld->get_result()->fetch_assoc();
        $stmtOld->close();

        if (!$oldUser) {
            $_SESSION['flash_error'] = 'Data user tidak ditemukan.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        if ($passwordRaw !== '') {
            if (strlen($passwordRaw) < 6) {
                $_SESSION['flash_error'] = 'Password baru minimal 6 karakter.';
                header('Location: ' . $redirectUrl);
                exit;
            }
            $passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);
            $stmtUpd = $conn->prepare(
                'UPDATE users SET nama_lengkap = ?, password = ?, role = ?, status = ? WHERE id = ?'
            );
            $stmtUpd->bind_param('ssssi', $namaLengkap, $passwordHash, $roleBaru, $statusBaru, $id);
        } else {
            $stmtUpd = $conn->prepare(
                'UPDATE users SET nama_lengkap = ?, role = ?, status = ? WHERE id = ?'
            );
            $stmtUpd->bind_param('sssi', $namaLengkap, $roleBaru, $statusBaru, $id);
        }

        if ($stmtUpd->execute()) {
            $infoRevoke = ($oldUser['status'] !== $statusBaru && $statusBaru === 'nonaktif') ? ' [REVOKING ACCESS]' : '';
            catat_log(
                $conn,
                'CRUD',
                'Mengubah user @' . $oldUser['username'] . ' -> Role: ' . $roleBaru . ', Status: ' . $statusBaru . $infoRevoke
            );
            $_SESSION['flash_success'] = 'Data user @' . $oldUser['username'] . ' berhasil diperbarui.';
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui data user.';
        }
        $stmtUpd->close();
        break;

    // ========================================================================
    // 3. TOGGLE STATUS CEPAT (AKTIF <-> NONAKTIF / REVOKING ACCESS)
    // ========================================================================
    case 'toggle_status':
        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID user tidak valid.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        if ($id === (int)$_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'Anda tidak dapat menonaktifkan akun sendiri.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        $stmtGet = $conn->prepare('SELECT username, status FROM users WHERE id = ? LIMIT 1');
        $stmtGet->bind_param('i', $id);
        $stmtGet->execute();
        $target = $stmtGet->get_result()->fetch_assoc();
        $stmtGet->close();

        if (!$target) {
            $_SESSION['flash_error'] = 'User tidak ditemukan.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        $statusBaru = ($target['status'] === 'aktif') ? 'nonaktif' : 'aktif';
        $stmtTog = $conn->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmtTog->bind_param('si', $statusBaru, $id);

        if ($stmtTog->execute()) {
            $ket = ($statusBaru === 'nonaktif')
                ? 'Revoking Access: Menonaktifkan akun @' . $target['username'] . '.'
                : 'Allowing Access: Mengaktifkan kembali akun @' . $target['username'] . '.';
            catat_log($conn, 'CRUD', $ket);
            $_SESSION['flash_success'] = $ket;
        } else {
            $_SESSION['flash_error'] = 'Gagal mengubah status user.';
        }
        $stmtTog->close();
        break;

    // ========================================================================
    // 4. HAPUS USER
    // ========================================================================
    case 'hapus':
        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0 || $id === (int)$_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'ID user tidak valid atau tidak boleh menghapus akun sendiri.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        $stmtGet = $conn->prepare('SELECT username, role FROM users WHERE id = ? LIMIT 1');
        $stmtGet->bind_param('i', $id);
        $stmtGet->execute();
        $target = $stmtGet->get_result()->fetch_assoc();
        $stmtGet->close();

        if (!$target) {
            $_SESSION['flash_error'] = 'User tidak ditemukan.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Cek relasi ke transaksi agar tidak melanggar FK constraint
        $stmtRel = $conn->prepare('SELECT COUNT(*) AS jml FROM transaksi WHERE id_kasir = ?');
        $stmtRel->bind_param('i', $id);
        $stmtRel->execute();
        $jmlTrx = (int)($stmtRel->get_result()->fetch_assoc()['jml'] ?? 0);
        $stmtRel->close();

        if ($jmlTrx > 0) {
            $_SESSION['flash_error'] = 'User @' . $target['username'] . ' memiliki riwayat ' . $jmlTrx . ' transaksi. Nonaktifkan akun saja alih-alih menghapus.';
            header('Location: ' . $redirectUrl);
            exit;
        }

        $stmtDel = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmtDel->bind_param('i', $id);
        if ($stmtDel->execute()) {
            catat_log($conn, 'CRUD', 'Menghapus akun user @' . $target['username'] . ' (' . $target['role'] . ').');
            $_SESSION['flash_success'] = 'User @' . $target['username'] . ' berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus user.';
        }
        $stmtDel->close();
        break;

    default:
        $_SESSION['flash_error'] = 'Aksi manajemen user tidak dikenali.';
        break;
}

header('Location: ' . $redirectUrl);
exit;
