<?php
// Halaman Pembatasan Jam Kerja Kasir (Access Control UI) - Wish Wash Wosh
$pageTitle = 'Akses Dibatasi - Di Luar Jam Kerja';
include __DIR__ . '/../includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg bento-card p-8 sm:p-10 bg-white text-center">

        <!-- Badge Konsep A5 -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FEF08A] border border-[#FACC15] text-[#854D0E] text-xs font-semibold">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            Access Control &middot; Pembatasan Jam Kerja Kasir
        </div>

        <!-- Ikon Jam Minimalis -->
        <div class="w-20 h-20 rounded-3xl bg-[#111111] text-[#9EF05B] flex items-center justify-center mx-auto mt-6 shadow-sm">
            <svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <polyline points="12 7 12 12 15.5 14"/>
            </svg>
        </div>

        <h1 class="mt-6 text-2xl font-extrabold tracking-tight text-[#111111]">
            Akses Dibatasi
        </h1>
        <p class="mt-2.5 text-sm text-gray-600 leading-relaxed">
            Sistem kasir hanya dapat diakses pada jam operasional <span class="font-mono-data font-bold text-[#111111]">07:00 – 21:00 WIB</span>.
        </p>

        <!-- Bento Info Waktu Server & Jadwal Operasional -->
        <div class="mt-6 grid grid-cols-2 gap-3 text-left">
            <div class="p-4 rounded-2xl bg-[#F4F6F8] border border-gray-200/80">
                <span class="block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Waktu Saat Ini</span>
                <p id="wibClock" class="mt-1 font-mono-data text-xl font-bold text-[#111111]">21:15:00</p>
                <span class="text-[11px] text-gray-500">Asia/Jakarta (WIB)</span>
            </div>
            <div class="p-4 rounded-2xl bg-[#ECFCCB] border border-[#BEF264]">
                <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#3F6212]">Jam Operasional</span>
                <p class="mt-1 font-mono-data text-xl font-bold text-[#111111]">07:00–21:00</p>
                <span class="text-[11px] text-[#3F6212]">Khusus Role Kasir</span>
            </div>
        </div>

        <!-- Visual Bar 24 Jam -->
        <div class="mt-5 p-4 rounded-2xl bg-[#F4F6F8] text-left">
            <div class="flex items-center justify-between text-[11px] font-mono-data text-gray-500 mb-2">
                <span>00:00</span>
                <span class="font-semibold text-[#3F6212]">07:00 — Aktif — 21:00</span>
                <span>24:00</span>
            </div>
            <div class="w-full h-3 rounded-full bg-gray-200 overflow-hidden flex">
                <div class="bg-gray-300 h-full" style="width: 29.16%;"></div>
                <div class="bg-[#9EF05B] h-full" style="width: 58.33%;"></div>
                <div class="bg-red-300 h-full" style="width: 12.51%;"></div>
            </div>
            <p class="mt-2 text-[11px] text-gray-500">
                Untuk keperluan operasional di luar jam tersebut, silakan hubungi <span class="font-semibold text-[#111111]">Admin</span> atau <span class="font-semibold text-[#111111]">Owner</span>.
            </p>
        </div>

        <!-- Tombol Kembali -->
        <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="../index.php"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors">
                <span>Kembali ke Halaman Login</span>
            </a>
            <a href="../kasir/dashboard.php"
               class="w-full sm:w-auto px-5 py-3.5 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-200 transition-colors">
                Preview Dashboard Kasir
            </a>
        </div>
    </div>

    <p class="mt-6 text-xs text-gray-400">
        <span class="font-semibold text-gray-600">Wish Wash Wosh</span> &middot; Time-Based Access Control
    </p>
</main>

<script>
    function updateWibClock() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        document.getElementById('wibClock').textContent =
            `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    }
    updateWibClock();
    setInterval(updateWibClock, 1000);
</script>
</body>
</html>
