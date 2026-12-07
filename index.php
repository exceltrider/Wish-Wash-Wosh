<?php
// Halaman Login Utama (UI State Authentication) - Wish Wash Wosh
$pageTitle = 'Masuk ke Sistem';
$attemptParam = isset($_GET['attempt']) ? (int)$_GET['attempt'] : 0;
$statusParam  = isset($_GET['status']) ? $_GET['status'] : '';
include __DIR__ . '/includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-10">
    <div class="w-full max-w-[980px] grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        <!-- Kolom Kiri: Bento Editorial Brand & Ringkasan Akses -->
        <section class="lg:col-span-5 flex flex-col gap-5">
            <!-- Brand Hero Card -->
            <div class="bento-card p-7 flex-1 flex flex-col justify-between bg-white relative overflow-hidden">
                <div>
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-11 h-11 rounded-2xl bg-[#111111] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M7.5 13.5c1.5-2 3-2 4.5 0s3 2 4.5 0"/>
                                <circle cx="15" cy="8.5" r="1" fill="currentColor" stroke="none"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-base font-bold tracking-tight text-[#111111]">Wish Wash Wosh</h1>
                            <p class="text-xs text-gray-500">Sistem Manajemen Laundry</p>
                        </div>
                    </div>

                    <h2 class="text-3xl font-extrabold tracking-tight text-[#111111] leading-[1.15]">
                        Kelola cucian bersih,<br>cepat, dan aman.
                    </h2>
                    <p class="mt-3.5 text-sm text-gray-500 leading-relaxed">
                        Portal operasional terpadu untuk <span class="text-[#111111] font-medium">Admin</span>, <span class="text-[#111111] font-medium">Kasir</span>, dan <span class="text-[#111111] font-medium">Owner</span> dengan kontrol akses berlapis berbasis Konsep Keamanan A5.
                    </p>
                </div>

                <!-- Highlight Status Keamanan -->
                <div class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-[#ECFCCB] p-3.5">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#3F6212]">Proteksi Login</p>
                        <p class="mt-1 font-mono-data text-lg font-bold text-[#111111]">Maks 3x</p>
                        <p class="text-[11px] text-[#3F6212]/80 mt-0.5">Blokir otomatis 30 dtk</p>
                    </div>
                    <div class="rounded-2xl bg-[#FEF08A]/75 p-3.5">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#854D0E]">Jam Kasir</p>
                        <p class="mt-1 font-mono-data text-lg font-bold text-[#111111]">07–21</p>
                        <p class="text-[11px] text-[#854D0E]/80 mt-0.5">Operasional WIB</p>
                    </div>
                </div>
            </div>

            <!-- Bento Mini: Quick Demo Role Picker -->
            <div class="bento-card p-5 bg-white">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pilih Akun Demo Cepat</span>
                    <span class="font-mono-data text-[11px] text-gray-400">3 Role</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('admin', 'admin123')"
                            class="demo-pill group flex flex-col items-start p-3 rounded-2xl border border-gray-200 hover:border-[#111111] hover:bg-[#ECFCCB]/60 transition-all text-left">
                        <span class="text-xs font-bold text-[#111111]">Admin</span>
                        <span class="font-mono-data text-[10px] text-gray-500 mt-0.5">admin</span>
                    </button>
                    <button type="button" onclick="fillDemo('kasir', 'kasir123')"
                            class="demo-pill group flex flex-col items-start p-3 rounded-2xl border border-gray-200 hover:border-[#111111] hover:bg-[#FEF08A]/60 transition-all text-left">
                        <span class="text-xs font-bold text-[#111111]">Kasir</span>
                        <span class="font-mono-data text-[10px] text-gray-500 mt-0.5">kasir</span>
                    </button>
                    <button type="button" onclick="fillDemo('owner', 'owner123')"
                            class="demo-pill group flex flex-col items-start p-3 rounded-2xl border border-gray-200 hover:border-[#111111] hover:bg-gray-100 transition-all text-left">
                        <span class="text-xs font-bold text-[#111111]">Owner</span>
                        <span class="font-mono-data text-[10px] text-gray-500 mt-0.5">owner</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Kolom Kanan: Form Login Minimalis -->
        <section class="lg:col-span-7 bento-card p-7 sm:p-9 bg-white flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#9EF05B]"></span>
                            Authentication Portal
                        </span>
                        <h3 class="mt-3 text-2xl font-bold tracking-tight text-[#111111]">Masuk ke Akun</h3>
                        <p class="mt-1 text-sm text-gray-500">Masukkan kredensial Anda sesuai peran yang terdaftar.</p>
                    </div>
                </div>

                <!-- Alert Status Logout / Unlocked -->
                <?php if ($statusParam === 'logout'): ?>
                    <div id="infoAlert" class="mt-6 flex items-start gap-3 p-4 rounded-2xl bg-[#ECFCCB] border border-[#BEF264] text-[#365314]">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <div class="text-sm">
                            <p class="font-semibold">Anda telah berhasil keluar</p>
                            <p class="text-xs text-[#3F6212] mt-0.5">Sesi ditutup dengan aman. Silakan login kembali untuk melanjutkan.</p>
                        </div>
                    </div>
                <?php elseif ($statusParam === 'unblocked'): ?>
                    <div id="infoAlert" class="mt-6 flex items-start gap-3 p-4 rounded-2xl bg-[#ECFCCB] border border-[#BEF264] text-[#365314]">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                        </svg>
                        <div class="text-sm">
                            <p class="font-semibold">Masa tunggu selesai</p>
                            <p class="text-xs text-[#3F6212] mt-0.5">Akses login telah dibuka kembali. Pastikan username dan password benar.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Alert Error Salah Password (UI State Percobaan 1/3 atau 2/3) -->
                <div id="errorAlert"
                     class="<?= ($attemptParam > 0 && $attemptParam < 3) ? '' : 'hidden' ?> mt-6 flex items-start gap-3 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900">
                    <div class="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p id="errorTitle" class="text-sm font-bold text-red-900">
                            Password salah (Percobaan <?= $attemptParam > 0 ? $attemptParam : 2 ?>/3)
                        </p>
                        <p id="errorDesc" class="text-xs text-red-700 mt-0.5">
                            Periksa kembali username atau kata sandi Anda. Akun akan diblokir sementara selama 30 detik jika gagal 3 kali berturut-turut.
                        </p>
                    </div>
                    <span id="attemptBadge" class="font-mono-data text-xs font-bold px-2.5 py-1 rounded-full bg-red-100 text-red-700 shrink-0">
                        <?= $attemptParam > 0 ? $attemptParam : 2 ?>/3
                    </span>
                </div>

                <!-- Form Login -->
                <form id="loginForm" class="mt-7 space-y-5" novalidate>
                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                            Username
                        </label>
                        <input id="username" name="username" type="text" autocomplete="username" required
                               placeholder="Contoh: admin, kasir, atau owner"
                               value="<?= $attemptParam > 0 ? 'kasir' : '' ?>"
                               class="w-full px-4 py-3.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-medium text-[#111111] placeholder:text-gray-400 focus:bg-white focus:border-[#111111] focus:outline-none transition-colors">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Password
                            </label>
                            <button type="button" onclick="togglePassword()" class="text-xs font-semibold text-gray-500 hover:text-[#111111] transition-colors">
                                <span id="togglePassText">Tampilkan</span>
                            </button>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               placeholder="Masukkan kata sandi"
                               class="w-full px-4 py-3.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-medium text-[#111111] placeholder:text-gray-400 focus:bg-white focus:border-[#111111] focus:outline-none transition-colors">
                    </div>

                    <div class="pt-1 flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-[#111111] text-white text-sm font-semibold hover:bg-gray-800 active:scale-[0.99] transition-all">
                            <span>Masuk Sekarang</span>
                            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </button>
                        <button type="button" onclick="simulateWrongPassword()"
                                class="px-4 py-3.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-red-50 hover:border-red-200 hover:text-red-700 transition-colors">
                            Simulasi Salah Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Demo Preview Links (Memudahkan Excel screenshot semua state UI A5) -->
            <div class="mt-8 pt-5 border-t border-gray-100">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-2.5">
                    Preview Cepat Halaman Keamanan UI (Mode Presentasi)
                </p>
                <div class="flex flex-wrap gap-2">
                    <a href="preview.php" class="px-3 py-1.5 rounded-full text-xs font-bold bg-[#9EF05B] text-[#111111] hover:bg-[#8CE046] transition-colors">
                        Buka Semua Halaman (UI Hub)
                    </a>
                    <a href="index.php?attempt=2" class="px-3 py-1.5 rounded-full text-xs font-medium bg-[#F4F6F8] text-gray-700 hover:bg-red-50 hover:text-red-700 transition-colors">
                        Alert Error 2/3
                    </a>
                    <a href="blokir.php" class="px-3 py-1.5 rounded-full text-xs font-medium bg-[#F4F6F8] text-gray-700 hover:bg-[#FEF08A] hover:text-[#111111] transition-colors">
                        Blokir 30s
                    </a>
                    <a href="lockscreen.php?role=admin&return=admin/dashboard.php" class="px-3 py-1.5 rounded-full text-xs font-medium bg-[#F4F6F8] text-gray-700 hover:bg-[#FEF08A] hover:text-[#111111] transition-colors">
                        Lockscreen
                    </a>
                    <a href="error/403.php?role=kasir&target=/admin/users.php" class="px-3 py-1.5 rounded-full text-xs font-medium bg-[#F4F6F8] text-gray-700 hover:bg-gray-200 transition-colors">
                        Error 403
                    </a>
                    <a href="error/404.php" class="px-3 py-1.5 rounded-full text-xs font-medium bg-[#F4F6F8] text-gray-700 hover:bg-gray-200 transition-colors">
                        Error 404
                    </a>
                    <a href="error/jam_kerja.php" class="px-3 py-1.5 rounded-full text-xs font-medium bg-[#F4F6F8] text-gray-700 hover:bg-[#ECFCCB] hover:text-[#111111] transition-colors">
                        Jam Kerja Kasir
                    </a>
                </div>
            </div>
        </section>
    </div>

    <p class="mt-6 text-xs text-gray-400">
        &copy; 2026 <span class="font-semibold text-gray-600">Wish Wash Wosh</span> &middot; Frontend UI Prototype Konsep Keamanan A5
    </p>
</main>

<script>
    // Simulasi state frontend login & proteksi brute-force 3x (tanpa backend)
    let attempts = <?= ($attemptParam > 0 && $attemptParam < 3) ? $attemptParam : 0 ?>;

    const demoAccounts = {
        admin: { pass: 'admin123', redirect: 'admin/dashboard.php' },
        kasir: { pass: 'kasir123', redirect: 'kasir/dashboard.php' },
        owner: { pass: 'owner123', redirect: 'owner/dashboard.php' }
    };

    function fillDemo(user, pass) {
        document.getElementById('username').value = user;
        document.getElementById('password').value = pass;
        document.getElementById('errorAlert').classList.add('hidden');
    }

    function togglePassword() {
        const input = document.getElementById('password');
        const label = document.getElementById('togglePassText');
        if (input.type === 'password') {
            input.type = 'text';
            label.textContent = 'Sembunyikan';
        } else {
            input.type = 'password';
            label.textContent = 'Tampilkan';
        }
    }

    function triggerFailedAttempt() {
        attempts += 1;
        if (attempts >= 3) {
            window.location.href = 'blokir.php';
            return;
        }
        const alertBox = document.getElementById('errorAlert');
        const title    = document.getElementById('errorTitle');
        const badge    = document.getElementById('attemptBadge');

        title.textContent = `Password salah (Percobaan ${attempts}/3)`;
        badge.textContent = `${attempts}/3`;
        alertBox.classList.remove('hidden');
    }

    function simulateWrongPassword() {
        if (!document.getElementById('username').value.trim()) {
            document.getElementById('username').value = 'kasir';
        }
        document.getElementById('password').value = 'salah123';
        triggerFailedAttempt();
    }

    document.getElementById('loginForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const user = document.getElementById('username').value.trim().toLowerCase();
        const pass = document.getElementById('password').value;

        if (demoAccounts[user] && demoAccounts[user].pass === pass) {
            window.location.href = demoAccounts[user].redirect;
        } else {
            triggerFailedAttempt();
        }
    });
</script>
</body>
</html>
