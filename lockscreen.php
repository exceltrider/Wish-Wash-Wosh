<?php
/**
 * Lock Screen & Unlock Verification Flow (Access Control)
 * Bagian Security (Maul) - Wish Wash Wosh
 *
 * Alur Keamanan:
 * 1. Saat dibuka oleh user yang sedang login, sesi langsung dikunci ($_SESSION['is_locked'] = true)
 *    dan halaman terakhir disimpan di $_SESSION['redirect_after_lock'] lalu dicatat ke log (aksi: LOCK).
 * 2. Untuk membuka kunci, user wajib memasukkan ulang password -> diverifikasi langsung ke database
 *    menggunakan MySQLi Prepared Statement + password_verify().
 * 3. Juga memastikan akun masih berstatus 'aktif' sebelum membuka kunci kembali.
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

// Daftar path internal yang diizinkan sebagai tujuan setelah unlock (anti Open Redirect)
$allowedReturnPaths = [
    'admin/dashboard.php', 'admin/users.php', 'admin/layanan.php', 'admin/logs.php',
    'kasir/dashboard.php', 'kasir/transaksi_baru.php', 'kasir/daftar_transaksi.php',
    'owner/dashboard.php', 'owner/laporan.php', 'owner/logs.php',
];

$roleDefaultHome = [
    'admin' => 'admin/dashboard.php',
    'kasir' => 'kasir/dashboard.php',
    'owner' => 'owner/dashboard.php',
];

/**
 * Validasi aman agar return path hanya menuju halaman lokal proyek.
 */
function sanitasi_return_path(string $rawPath, array $allowedPaths, string $fallback): string
{
    $clean = ltrim(strtok($rawPath, '?') ?: '', '/');
    foreach ($allowedPaths as $allowed) {
        if ($clean === $allowed || str_ends_with($clean, '/' . $allowed)) {
            return $allowed;
        }
    }
    return $fallback;
}

$isLoggedIn = !empty($_SESSION['user_id']) && !empty($_SESSION['username']) && !empty($_SESSION['role']);

// Jika belum login sama sekali dan bukan preview, arahkan ke halaman login
if (!$isLoggedIn) {
    header('Location: index.php?error=belum_login');
    exit;
}

$userId   = (int)$_SESSION['user_id'];
$username = (string)$_SESSION['username'];
$nama     = (string)($_SESSION['nama_lengkap'] ?? $username);
$role     = strtolower((string)$_SESSION['role']);
$fallback = $roleDefaultHome[$role] ?? 'index.php';

// Tangkap tujuan redirect setelah unlock (mendukung parameter ?return, redirect_after_lock, & locked_return_url milik Novri)
$candidateReturn = '';
if (!empty($_GET['return'])) {
    $candidateReturn = (string)$_GET['return'];
} elseif (!empty($_SESSION['redirect_after_lock'])) {
    $candidateReturn = (string)$_SESSION['redirect_after_lock'];
} elseif (!empty($_SESSION['locked_return_url'])) {
    $candidateReturn = (string)$_SESSION['locked_return_url'];
}

$safeReturnUrl = sanitasi_return_path($candidateReturn, $allowedReturnPaths, $fallback);
$_SESSION['redirect_after_lock'] = $safeReturnUrl;

// Jika baru saja mengunci layar (GET request dan belum ditandai is_locked), catat event LOCK
if ($_SERVER['REQUEST_METHOD'] === 'GET' && empty($_SESSION['is_locked'])) {
    $_SESSION['is_locked'] = true;
    if (function_exists('catat_log')) {
        $reason = (($_GET['reason'] ?? '') === 'idle') ? 'Auto-Lock (idle 30 menit)' : 'Manual Lock oleh pengguna';
        catat_log($conn, 'LOCK', $reason . ' pada halaman ' . $safeReturnUrl . '.');
    }
} else {
    $_SESSION['is_locked'] = true;
}

$unlockError = '';

// Proses POST Verifikasi Ulang Password untuk Unlock
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputPassword = (string)($_POST['password'] ?? '');

    if ($inputPassword === '') {
        $unlockError = 'Password wajib diisi untuk membuka kunci layar.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password, role, status FROM users WHERE id = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $userDb = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // Pastikan akun belum dinonaktifkan oleh Admin saat layar sedang terkunci
            if (!$userDb || strtolower((string)$userDb['status']) !== 'aktif') {
                if (function_exists('catat_log')) {
                    catat_log($conn, 'SECURITY', 'Unlock ditolak (Revoking Access): Akun @' . $username . ' sudah dinonaktifkan.');
                }
                $_SESSION = [];
                session_destroy();
                header('Location: index.php?error=akun_nonaktif');
                exit;
            }

            if (password_verify($inputPassword, $userDb['password'])) {
                $_SESSION['is_locked']     = false;
                $_SESSION['last_activity'] = time();

                $tujuan = sanitasi_return_path(
                    (string)($_SESSION['redirect_after_lock'] ?? ''),
                    $allowedReturnPaths,
                    $fallback
                );
                unset($_SESSION['redirect_after_lock'], $_SESSION['locked_return_url']);

                if (function_exists('catat_log')) {
                    catat_log($conn, 'LOCK', 'Layar berhasil dibuka kembali (Unlock) oleh @' . $username . ' menuju ' . $tujuan . '.');
                }

                header('Location: ' . $tujuan);
                exit;
            }

            if (function_exists('catat_log')) {
                catat_log($conn, 'SECURITY', 'Gagal membuka kunci layar (password salah) untuk akun @' . $username . '.');
            }
            $unlockError = 'Password yang Anda masukkan salah. Silakan coba lagi.';
        } else {
            $unlockError = 'Terjadi kesalahan verifikasi ke database.';
        }
    }
}

$badgeStyles = [
    'admin' => 'bg-[#ECFCCB] text-[#3F6212] border-[#D9F99D]',
    'kasir' => 'bg-[#FEF08A] text-[#854D0E] border-[#FDE047]',
    'owner' => 'bg-[#111111] text-white border-[#111111]',
];
$badgeClass = $badgeStyles[$role] ?? $badgeStyles['admin'];
$initials   = strtoupper(substr(preg_replace('/\s+/', '', $nama), 0, 2));

$pageTitle = 'Layar Terkunci';
include __DIR__ . '/includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-12">
    <div class="mb-7 flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-2xl bg-[#111111] flex items-center justify-center">
            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M7.5 13.5c1.5-2 3-2 4.5 0s3 2 4.5 0"/>
                <circle cx="15" cy="8.5" r="1" fill="currentColor" stroke="none"/>
            </svg>
        </div>
        <span class="text-sm font-bold tracking-tight text-[#111111]">Wish Wash Wosh</span>
    </div>

    <div class="w-full max-w-md bento-card p-8 sm:p-9 bg-white">
        <div class="flex items-center justify-between mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF08A]/80 text-[#854D0E] text-xs font-semibold">
                Sesi Terkunci
            </span>
            <span class="font-mono-data text-xs font-semibold text-gray-500"><?= htmlspecialchars(date('H:i'), ENT_QUOTES, 'UTF-8') ?> WIB</span>
        </div>

        <div class="flex flex-col items-center text-center">
            <div class="w-20 h-20 rounded-3xl bg-[#111111] text-white text-2xl font-bold flex items-center justify-center shadow-sm">
                <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <h1 class="mt-4 text-xl font-bold tracking-tight text-[#111111]"><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="mt-1.5 flex items-center gap-2">
                <span class="font-mono-data text-xs text-gray-500">@<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border <?= $badgeClass ?>">
                    <?= htmlspecialchars(ucfirst($role), ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
            <p class="mt-3 text-xs text-gray-500 max-w-xs leading-relaxed">
                Masukkan ulang kata sandi Anda untuk membuka kunci sesi tanpa kehilangan halaman terakhir.
            </p>
        </div>

        <?php if ($unlockError !== ''): ?>
            <div class="mt-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs font-medium text-red-700 text-center">
                <?= htmlspecialchars($unlockError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="lockscreen.php" class="mt-6 space-y-4">
            <div>
                <label for="unlockPassword" class="sr-only">Password</label>
                <input id="unlockPassword" name="password" type="password" required autofocus
                       placeholder="Masukkan password untuk membuka kunci..."
                       class="w-full px-4 py-3.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-medium text-[#111111] placeholder:text-gray-400 focus:bg-white focus:border-[#111111] focus:outline-none text-center">
            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-[#111111] text-white text-sm font-semibold hover:bg-gray-800 transition-colors">
                <span>Buka Kunci &amp; Lanjutkan</span>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-between text-xs">
            <span class="text-gray-400 truncate max-w-[210px]">Tujuan: <span class="font-mono-data text-gray-600"><?= htmlspecialchars($safeReturnUrl, ENT_QUOTES, 'UTF-8') ?></span></span>
            <a href="logout.php" class="font-semibold text-[#111111] hover:underline underline-offset-2 shrink-0">
                Ganti Akun
            </a>
        </div>
    </div>
</main>
</body>
</html>
