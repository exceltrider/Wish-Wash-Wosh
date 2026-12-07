<?php
/**
 * Halaman Proteksi Brute Force (Salah Password 3x -> Blokir 30 Detik)
 * Validasi Waktu Server ($_SESSION['block_until']) + Countdown Real-Time
 * Integrasi Security (Maul) & Minimalist Bento UI (Excel) - Wish Wash Wosh
 */

define('APP_ACCESS', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/app.php';

$now        = time();
$blockUntil = (int)($_SESSION['block_until'] ?? 0);
$isDemoMode = isset($_GET['demo']) && $_GET['demo'] === '1';

// Validasi server-side:
// - Jika ada blokir aktif dan belum habis, hitung sisa detik dari timestamp server.
// - Jika blokir sudah habis, bersihkan session blokir dan izinkan kembali ke index.php.
// - Jika dibuka langsung saat tidak sedang diblokir, tetap dukung mode demo (?demo=1)
//   atau arahkan kembali ke login bila bukan demo.
if ($blockUntil > 0 && $now >= $blockUntil) {
    unset($_SESSION['block_until'], $_SESSION['blocked_user']);
    $_SESSION['login_attempts'] = 0;
    header('Location: index.php?status=unblocked');
    exit;
}

if ($blockUntil > $now) {
    $remainingSeconds = $blockUntil - $now;
    $blockedUsername  = (string)($_SESSION['blocked_user'] ?? 'Pengguna');
    $serverEnforced   = true;
} else {
    // Fallback agar tetap dapat dilihat langsung saat demo/presentasi
    $remainingSeconds = 30;
    $blockedUsername  = 'kasir (Mode Demo)';
    $serverEnforced   = false;
}

$pageTitle = 'Akses Login Ditangguhkan';
include __DIR__ . '/includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bento-card p-8 sm:p-9 bg-white text-center">

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#FEF08A]/75 border border-[#FACC15]/60 text-[#854D0E] text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
            Authentication &middot; Brute Force Guard
        </div>

        <!-- Circular Countdown Ring -->
        <div class="relative w-36 h-36 mx-auto my-2 flex items-center justify-center">
            <svg class="w-36 h-36 -rotate-90" viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="52" fill="none" stroke="#F3F4F6" stroke-width="8"/>
                <circle id="progressRing" cx="60" cy="60" r="52" fill="none" stroke="#111111" stroke-width="8"
                        stroke-linecap="round"
                        stroke-dasharray="326.73"
                        stroke-dashoffset="0"
                        class="transition-all duration-1000 ease-linear"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span id="countdownText" class="font-mono-data text-3xl font-bold tracking-tight text-[#111111]">
                    00:<?= str_pad((string)$remainingSeconds, 2, '0', STR_PAD_LEFT) ?>
                </span>
                <span class="text-[11px] font-medium text-gray-400 uppercase tracking-wider mt-0.5">Detik</span>
            </div>
        </div>

        <h1 class="mt-5 text-2xl font-bold tracking-tight text-[#111111]">Login Diblokir Sementara</h1>
        <p class="mt-2.5 text-sm text-gray-500 leading-relaxed">
            Terdeteksi <span class="font-mono-data font-semibold text-[#111111]">3/3</span> percobaan password salah berturut-turut. Sisa waktu diverifikasi langsung oleh server.
        </p>

        <!-- Detail Validasi Server -->
        <div class="mt-6 p-4 rounded-2xl bg-[#F4F6F8] border border-gray-200/80 text-left space-y-2 text-xs">
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Status Proteksi</span>
                <span id="statusPill" class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold">
                    Terkunci (<?= (int)$remainingSeconds ?> dtk)
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Akun Diuji</span>
                <span class="font-mono-data font-semibold text-[#111111]"><?= htmlspecialchars($blockedUsername, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Validasi Waktu</span>
                <span class="font-mono-data text-gray-700"><?= $serverEnforced ? 'Server Session Active' : 'Preview Mode' ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Waktu Server (WIB)</span>
                <span class="font-mono-data text-gray-700"><?= htmlspecialchars(date('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>

        <!-- Tombol Kembali ke Login -->
        <div class="mt-7 space-y-3">
            <button id="backToLoginBtn" type="button" disabled
                    onclick="verifyAndReturn()"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl text-sm font-semibold transition-all bg-gray-200 text-gray-400 cursor-not-allowed">
                <span id="btnLabel">Tunggu <?= (int)$remainingSeconds ?> detik untuk masuk kembali</span>
            </button>
        </div>
    </div>

    <p class="mt-6 text-xs text-gray-400">
        <span class="font-semibold text-gray-600">Wish Wash Wosh</span> &middot; Server-Side Brute-Force Protection
    </p>
</main>

<script>
    const totalSeconds   = 30;
    const serverEnforced = <?= $serverEnforced ? 'true' : 'false' ?>;
    const circumference  = 2 * Math.PI * 52;
    let remaining        = <?= (int)$remainingSeconds ?>;

    const countdownEl = document.getElementById('countdownText');
    const ringEl      = document.getElementById('progressRing');
    const btnEl       = document.getElementById('backToLoginBtn');
    const btnLabel    = document.getElementById('btnLabel');
    const statusPill  = document.getElementById('statusPill');

    const pad = (n) => String(Math.max(0, n)).padStart(2, '0');

    function renderTimer() {
        countdownEl.textContent = `00:${pad(remaining)}`;
        const progress = Math.min(1, Math.max(0, (totalSeconds - remaining) / totalSeconds));
        ringEl.style.strokeDashoffset = (circumference * progress).toFixed(2);

        if (remaining <= 0) {
            ringEl.setAttribute('stroke', '#9EF05B');
            statusPill.textContent = 'Akses Terbuka';
            statusPill.className = 'px-2.5 py-0.5 rounded-full bg-[#ECFCCB] text-[#3F6212] font-semibold';

            btnEl.disabled = false;
            btnEl.className = 'w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl text-sm font-semibold transition-all bg-[#111111] text-white hover:bg-gray-800 cursor-pointer';
            btnLabel.textContent = 'Kembali ke Halaman Login';
        } else {
            ringEl.setAttribute('stroke', '#111111');
            statusPill.textContent = `Terkunci (${remaining} dtk)`;
            btnEl.disabled = true;
            btnLabel.textContent = `Tunggu ${remaining} detik untuk masuk kembali`;
        }
    }

    // Verifikasi ulang ke server (cek_blokir_status.php) sebelum kembali ke login
    async function verifyAndReturn() {
        if (!serverEnforced) {
            window.location.href = 'index.php?status=unblocked';
            return;
        }
        try {
            const res = await fetch('cek_blokir_status.php', { cache: 'no-store' });
            const data = await res.json();
            if (!data.blocked) {
                window.location.href = 'index.php?status=unblocked';
            } else {
                remaining = data.remaining_seconds;
                renderTimer();
            }
        } catch (err) {
            window.location.href = 'index.php?status=unblocked';
        }
    }

    renderTimer();
    const timer = setInterval(() => {
        if (remaining > 0) {
            remaining -= 1;
            renderTimer();
            if (remaining <= 0) {
                clearInterval(timer);
                if (serverEnforced) {
                    // Sinkronisasi status blokir server begitu hitungan mencapai 0
                    fetch('cek_blokir_status.php', { cache: 'no-store' }).catch(() => {});
                }
            }
        }
    }, 1000);
</script>
</body>
</html>
