<?php
// Halaman Custom Error 403 Forbidden (Authorization UI) - Wish Wash Wosh
$pageTitle = '403 Forbidden';

$roleParam   = isset($_GET['role']) ? strtolower($_GET['role']) : 'kasir';
$targetParam = isset($_GET['target']) ? $_GET['target'] : '/admin/users.php';

$dashboardMap = [
    'admin' => '../admin/dashboard.php',
    'kasir' => '../kasir/dashboard.php',
    'owner' => '../owner/dashboard.php',
];
$redirectUrl = isset($dashboardMap[$roleParam]) ? $dashboardMap[$roleParam] : '../kasir/dashboard.php';
$roleLabel   = ucfirst(isset($dashboardMap[$roleParam]) ? $roleParam : 'kasir');

include __DIR__ . '/../includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg bento-card p-8 sm:p-10 bg-white text-center">

        <!-- Badge Konsep A5 -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-red-500"></span>
            Authorization &middot; Role Guard
        </div>

        <!-- Kode Error Besar -->
        <div class="mt-6">
            <p class="font-mono-data text-6xl sm:text-7xl font-extrabold tracking-tighter text-[#111111]">403</p>
            <h1 class="mt-2 text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">
                403 Forbidden — Anda tidak memiliki hak akses ke halaman ini
            </h1>
            <p class="mt-3 text-sm text-gray-500 leading-relaxed">
                Akun Anda saat ini masuk sebagai <span class="font-semibold text-[#111111]"><?= htmlspecialchars($roleLabel) ?></span> dan tidak diizinkan mengakses rute khusus role lain. Kejadian ini dicatat dalam log keamanan.
            </p>
        </div>

        <!-- Info Rute yang Ditolak -->
        <div class="mt-6 p-4 rounded-2xl bg-[#F4F6F8] border border-gray-200/80 text-left space-y-2 text-xs">
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Role Aktif</span>
                <span class="font-semibold px-2.5 py-0.5 rounded-full bg-[#FEF08A] text-[#854D0E]"><?= htmlspecialchars($roleLabel) ?></span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-gray-500">Halaman Tujuan</span>
                <span class="font-mono-data font-semibold text-red-600 truncate"><?= htmlspecialchars($targetParam) ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Pengalihan Otomatis</span>
                <span class="font-mono-data font-bold text-[#111111]"><span id="redirectTimer">4</span> detik</span>
            </div>
        </div>

        <!-- Progress Bar Redirect 4 Detik -->
        <div class="mt-4 w-full h-1.5 rounded-full bg-gray-100 overflow-hidden">
            <div id="redirectBar" class="h-full bg-[#111111] transition-all duration-1000 ease-linear" style="width: 100%;"></div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="<?= htmlspecialchars($redirectUrl) ?>"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors">
                <span>Kembali ke Dashboard <?= htmlspecialchars($roleLabel) ?></span>
            </a>
            <button type="button" id="pauseBtn" onclick="togglePause()"
                    class="w-full sm:w-auto px-5 py-3 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-200 transition-colors">
                Jeda Redirect (Screenshot)
            </button>
        </div>
    </div>

    <p class="mt-6 text-xs text-gray-400">
        <span class="font-semibold text-gray-600">Wish Wash Wosh</span> &middot; HTTP 403 Access Denied
    </p>
</main>

<script>
    const redirectUrl = <?= json_encode($redirectUrl) ?>;
    let secondsLeft = 4;
    let paused = false;

    const timerEl = document.getElementById('redirectTimer');
    const barEl   = document.getElementById('redirectBar');
    const pauseBtn = document.getElementById('pauseBtn');

    function tick() {
        if (paused) return;
        secondsLeft -= 1;
        if (secondsLeft < 0) secondsLeft = 0;

        timerEl.textContent = secondsLeft;
        barEl.style.width = `${(secondsLeft / 4) * 100}%`;

        if (secondsLeft <= 0) {
            window.location.href = redirectUrl;
        }
    }

    const interval = setInterval(tick, 1000);

    function togglePause() {
        paused = !paused;
        pauseBtn.textContent = paused ? 'Lanjutkan Redirect' : 'Jeda Redirect (Screenshot)';
    }
</script>
</body>
</html>
