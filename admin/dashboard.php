<?php
// Admin Dashboard - Wish Wash Wosh (Frontend Only)
$pageTitle  = 'Dashboard Admin';
$role       = 'admin';
$activeMenu = 'dashboard';
$basePath   = '../';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                <span class="w-2 h-2 rounded-full bg-[#9EF05B]"></span>
                Panel Administrasi &amp; Keamanan
            </span>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">
                Selamat datang, Excel Pratama
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola akun pengguna, daftar paket layanan, dan pantau aktivitas keamanan sistem Wish Wash Wosh.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="../error/403.php?role=kasir&target=/admin/dashboard.php"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:border-[#111111] transition-colors">
                Simulasi 403 Forbidden
            </a>
            <a href="users.php"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors">
                <span>Kelola User</span>
                <svg class="w-3.5 h-3.5 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- Bento KPI Cards (4 Kolom) -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Kartu Highlight Lime -->
        <div class="rounded-3xl bg-[#9EF05B] border border-[#8CE046] p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[#111111]/75">User Aktif</span>
                <span class="w-9 h-9 rounded-2xl bg-[#111111]/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#111111]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-4xl font-extrabold text-[#111111]">5</p>
                <p class="mt-1 text-xs font-medium text-[#111111]/75">1 akun nonaktif (revoked)</p>
            </div>
        </div>

        <!-- Kartu Putih: Paket Layanan -->
        <div class="bento-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Paket Layanan</span>
                <span class="w-9 h-9 rounded-2xl bg-[#F4F6F8] flex items-center justify-center text-[#111111]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                        <line x1="7" y1="7" x2="7.01" y2="7"/>
                    </svg>
                </span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-4xl font-extrabold text-[#111111]">6</p>
                <p class="mt-1 text-xs text-gray-500">4 berbasis Kg &middot; 2 berbasis Pcs</p>
            </div>
        </div>

        <!-- Kartu Warm Yellow: Event Keamanan -->
        <div class="rounded-3xl bg-[#FEF08A] border border-[#FDE047] p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[#854D0E]">Event Keamanan</span>
                <span class="w-9 h-9 rounded-2xl bg-[#FACC15]/50 flex items-center justify-center text-[#854D0E]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-4xl font-extrabold text-[#111111]">3</p>
                <p class="mt-1 text-xs font-medium text-[#854D0E]">2 gagal login &middot; 1 blokir 403</p>
            </div>
        </div>

        <!-- Kartu Putih: Total Log Hari Ini -->
        <div class="bento-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Log Aktivitas</span>
                <span class="w-9 h-9 rounded-2xl bg-[#F4F6F8] flex items-center justify-center text-[#111111]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                </span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-4xl font-extrabold text-[#111111]">48</p>
                <p class="mt-1 text-xs text-gray-500">Tercatat hari ini (07 Des 2026)</p>
            </div>
        </div>
    </section>

    <!-- Bento Main Grid (8 + 4 Kolom) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Kiri: Aktivitas Keamanan & Sistem Terbaru -->
        <div class="lg:col-span-8 bento-card p-6">
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base font-bold text-[#111111]">Aktivitas Sistem Terbaru</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Ringkasan audit log terbaru lintas peran (Admin, Kasir, Owner).</p>
                </div>
                <a href="logs.php" class="text-xs font-semibold text-[#111111] px-3.5 py-2 rounded-full bg-[#F4F6F8] hover:bg-[#ECFCCB] transition-colors">
                    Lihat Semua Log
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="pb-3 pr-4">Waktu</th>
                            <th class="pb-3 pr-4">User / Role</th>
                            <th class="pb-3 pr-4">Kategori</th>
                            <th class="pb-3">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr class="hover:bg-[#F4F6F8]/60 transition-colors">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap">20:48:11</td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <span class="font-semibold text-[#111111]">kasir</span>
                                <span class="ml-1.5 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FEF08A] text-[#854D0E]">Kasir</span>
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="font-mono-data text-[11px] font-semibold px-2.5 py-1 rounded-full bg-red-50 text-red-700">SECURITY</span>
                            </td>
                            <td class="py-3.5 text-xs text-gray-600">Percobaan akses ilegal ke <span class="font-mono-data text-[#111111]">/admin/users.php</span> ditolak (403).</td>
                        </tr>
                        <tr class="hover:bg-[#F4F6F8]/60 transition-colors">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap">20:32:04</td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <span class="font-semibold text-[#111111]">admin</span>
                                <span class="ml-1.5 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#ECFCCB] text-[#3F6212]">Admin</span>
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="font-mono-data text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212]">CRUD</span>
                            </td>
                            <td class="py-3.5 text-xs text-gray-600">Menonaktifkan akun <span class="font-mono-data text-[#111111]">kasir_lama</span> (Revoking Access).</td>
                        </tr>
                        <tr class="hover:bg-[#F4F6F8]/60 transition-colors">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap">19:55:29</td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <span class="font-semibold text-[#111111]">kasir</span>
                                <span class="ml-1.5 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FEF08A] text-[#854D0E]">Kasir</span>
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="font-mono-data text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212]">CRUD</span>
                            </td>
                            <td class="py-3.5 text-xs text-gray-600">Input transaksi baru <span class="font-mono-data text-[#111111]">WWW-20261207-006</span> (Cuci Express 3.5 Kg).</td>
                        </tr>
                        <tr class="hover:bg-[#F4F6F8]/60 transition-colors">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap">18:40:15</td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <span class="font-semibold text-[#111111]">owner</span>
                                <span class="ml-1.5 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#111111] text-white">Owner</span>
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="font-mono-data text-[11px] font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">LOGIN</span>
                            </td>
                            <td class="py-3.5 text-xs text-gray-600">Login berhasil dari IP <span class="font-mono-data text-[#111111]">127.0.0.1</span> (Mode Read-Only).</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kanan: Status Kontrol A5 & Aksi Cepat -->
        <div class="lg:col-span-4 flex flex-col gap-5">
            <div class="bento-card p-6">
                <h2 class="text-base font-bold text-[#111111]">Ringkasan Hak Akses</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pembagian tampilan menu per role (Authorization).</p>

                <div class="mt-4 space-y-2.5">
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F4F6F8]">
                        <div>
                            <p class="text-xs font-bold text-[#111111]">Admin</p>
                            <p class="text-[11px] text-gray-500">User, Layanan, Activity Log</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212] text-[11px] font-semibold">Aktif</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F4F6F8]">
                        <div>
                            <p class="text-xs font-bold text-[#111111]">Kasir</p>
                            <p class="text-[11px] text-gray-500">Transaksi, Status, Cetak Nota</p>
                        </div>
                        <a href="../kasir/dashboard.php" class="px-2.5 py-1 rounded-full bg-white border border-gray-200 text-[11px] font-semibold text-gray-700 hover:border-[#111111]">
                            Preview
                        </a>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F4F6F8]">
                        <div>
                            <p class="text-xs font-bold text-[#111111]">Owner</p>
                            <p class="text-[11px] text-gray-500">Omzet &amp; Laporan (Read-Only)</p>
                        </div>
                        <a href="../owner/dashboard.php" class="px-2.5 py-1 rounded-full bg-white border border-gray-200 text-[11px] font-semibold text-gray-700 hover:border-[#111111]">
                            Preview
                        </a>
                    </div>
                </div>
            </div>

            <div class="bento-card p-6 bg-[#111111] text-white border-[#111111]">
                <span class="inline-block px-2.5 py-1 rounded-full bg-white/10 text-[#9EF05B] text-[11px] font-semibold">
                    Quick Action
                </span>
                <h3 class="mt-3 text-lg font-bold tracking-tight">Tambah Paket Layanan Baru</h3>
                <p class="mt-1 text-xs text-gray-400 leading-relaxed">
                    Perbarui tarif cuci kiloan atau satuan agar langsung tersedia pada form kasir.
                </p>
                <a href="layanan.php" class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#9EF05B] text-[#111111] text-xs font-bold hover:bg-[#8CE046] transition-colors">
                    <span>Buka Paket Layanan</span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</main>
</body>
</html>
