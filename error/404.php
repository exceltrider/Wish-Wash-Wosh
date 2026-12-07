<?php
// Halaman Custom Error 404 Not Found - Wish Wash Wosh
$pageTitle = '404 Not Found';
include __DIR__ . '/../includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg bento-card p-8 sm:p-10 bg-white text-center">

        <!-- Emblem Minimalis -->
        <div class="w-16 h-16 rounded-3xl bg-[#F4F6F8] border border-gray-200 flex items-center justify-center mx-auto">
            <svg class="w-7 h-7 text-[#111111]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                <line x1="8" y1="11" x2="14" y2="11"/>
            </svg>
        </div>

        <p class="mt-5 font-mono-data text-6xl sm:text-7xl font-extrabold tracking-tighter text-[#111111]">404</p>
        <h1 class="mt-2 text-xl sm:text-2xl font-bold tracking-tight text-[#111111]">
            404 Not Found — Halaman yang Anda cari tidak ditemukan
        </h1>
        <p class="mt-3 text-sm text-gray-500 leading-relaxed max-w-md mx-auto">
            Tautan mungkin sudah dipindahkan, salah ketik, atau tidak tersedia dalam sistem <span class="font-semibold text-[#111111]">Wish Wash Wosh</span>.
        </p>

        <!-- Tombol Kembali ke Beranda -->
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="../index.php"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors">
                <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            <button type="button" onclick="history.back()"
                    class="w-full sm:w-auto px-5 py-3.5 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-200 transition-colors">
                Halaman Sebelumnya
            </button>
        </div>
    </div>

    <p class="mt-6 text-xs text-gray-400">
        <span class="font-semibold text-gray-600">Wish Wash Wosh</span> &middot; Custom Error Page 404
    </p>
</main>
</body>
</html>
