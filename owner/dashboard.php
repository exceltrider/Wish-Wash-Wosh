<?php
// Owner Dashboard - Overview Omzet (Read-Only UI) - Wish Wash Wosh
$pageTitle  = 'Overview Omzet';
$role       = 'owner';
$activeMenu = 'dashboard';
$basePath   = '../';

$dailyRevenue = [
    ['hari' => 'Sen', 'tgl' => '01 Des', 'nilai' => 620000, 'pct' => 58],
    ['hari' => 'Sel', 'tgl' => '02 Des', 'nilai' => 780000, 'pct' => 73],
    ['hari' => 'Rab', 'tgl' => '03 Des', 'nilai' => 540000, 'pct' => 50],
    ['hari' => 'Kam', 'tgl' => '04 Des', 'nilai' => 890000, 'pct' => 83],
    ['hari' => 'Jum', 'tgl' => '05 Des', 'nilai' => 1070000,'pct' => 100],
    ['hari' => 'Sab', 'tgl' => '06 Des', 'nilai' => 960000, 'pct' => 90],
    ['hari' => 'Min', 'tgl' => '07 Des', 'nilai' => 845000, 'pct' => 79],
];

$paketMix = [
    ['nama' => 'Cuci Komplit Reguler',  'porsi' => 46, 'omzet' => 'Rp 8.464.000'],
    ['nama' => 'Cuci Express 6 Jam',    'porsi' => 28, 'omzet' => 'Rp 5.152.000'],
    ['nama' => 'Bed Cover Besar',       'porsi' => 15, 'omzet' => 'Rp 2.760.000'],
    ['nama' => 'Dry Clean Jas / Kebaya','porsi' => 11, 'omzet' => 'Rp 2.024.000'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#111111] text-white text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#9EF05B]"></span>
                    Mode Read-Only &middot; Owner
                </span>
                <span class="font-mono-data text-xs text-gray-400">Periode: Desember 2026</span>
            </div>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">
                Overview Omzet &amp; Performa
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Pemantauan pendapatan dan volume cucian secara transparan tanpa izin ubah/hapus data operasional.
            </p>
        </div>

        <a href="laporan.php"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors self-start sm:self-auto">
            <span>Buka Laporan Detail</span>
            <svg class="w-3.5 h-3.5 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"/>
                <polyline points="12 5 19 12 12 19"/>
            </svg>
        </a>
    </section>

    <!-- Bento KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- Omzet Bulan Ini (Fresh Lime) -->
        <div class="rounded-3xl bg-[#9EF05B] border border-[#8CE046] p-6 sm:p-7 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[#111111]/75">Omzet Bulan Ini</span>
                <span class="font-mono-data text-xs font-bold px-2.5 py-1 rounded-full bg-[#111111] text-[#9EF05B]">+14.2%</span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111111]">Rp 18.400.000</p>
                <p class="mt-1.5 text-xs font-medium text-[#111111]/75">Target bulanan tercapai <span class="font-mono-data font-bold">92%</span></p>
            </div>
        </div>

        <!-- Cucian Selesai (White Card) -->
        <div class="bento-card p-6 sm:p-7 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Cucian Selesai</span>
                <span class="px-2.5 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212] text-xs font-semibold">96% Tepat Waktu</span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111111]">412 <span class="text-lg font-semibold text-gray-400">Nota</span></p>
                <p class="mt-1.5 text-xs text-gray-500">Total volume <span class="font-mono-data font-semibold text-[#111111]">1.648 Kg</span> &amp; <span class="font-mono-data font-semibold text-[#111111]">94 Pcs</span></p>
            </div>
        </div>

        <!-- Rata-rata Harian (Warm Yellow) -->
        <div class="rounded-3xl bg-[#FEF08A] border border-[#FDE047] p-6 sm:p-7 flex flex-col justify-between sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[#854D0E]">Rata-rata Harian</span>
                <span class="font-mono-data text-xs font-semibold text-[#854D0E]">7 Hari Terakhir</span>
            </div>
            <div class="mt-6">
                <p class="font-mono-data text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111111]">Rp 815.000</p>
                <p class="mt-1.5 text-xs font-medium text-[#854D0E]">Puncak omzet hari Jumat (<span class="font-mono-data font-bold">Rp 1,07 jt</span>)</p>
            </div>
        </div>
    </section>

    <!-- Bento Visual Grid: Grafik 7 Hari (7 Kolom) + Kontribusi Layanan (5 Kolom) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Grafik Bar Minimalis 7 Hari -->
        <div class="lg:col-span-7 bento-card p-6 sm:p-7 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-base font-bold text-[#111111]">Tren Omzet 7 Hari Terakhir</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Rekapitulasi transaksi berstatus Lunas (01 – 07 Des 2026).</p>
                </div>
                <span class="font-mono-data text-xs font-bold px-3 py-1.5 rounded-full bg-[#F4F6F8] text-[#111111]">
                    Total: Rp 5.705.000
                </span>
            </div>

            <div class="grid grid-cols-7 gap-2.5 sm:gap-4 items-end h-56 pt-4">
                <?php foreach ($dailyRevenue as $d):
                    $isPeak = ($d['pct'] === 100);
                ?>
                    <div class="flex flex-col items-center h-full justify-end group">
                        <span class="font-mono-data text-[10px] font-semibold text-gray-400 group-hover:text-[#111111] mb-2 transition-colors">
                            <?= number_format($d['nilai'] / 1000, 0) ?>k
                        </span>
                        <div class="w-full max-w-[44px] rounded-2xl transition-all duration-200 <?= $isPeak ? 'bg-[#9EF05B] border border-[#8CE046]' : 'bg-[#111111] group-hover:bg-[#9EF05B]' ?>"
                             style="height: <?= $d['pct'] ?>%;"></div>
                        <span class="mt-3 text-xs font-bold text-[#111111]"><?= htmlspecialchars($d['hari']) ?></span>
                        <span class="font-mono-data text-[10px] text-gray-400"><?= htmlspecialchars($d['tgl']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Kontribusi Paket Layanan -->
        <div class="lg:col-span-5 bento-card p-6 sm:p-7 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-[#111111]">Kontribusi Paket Layanan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Distribusi pendapatan berdasarkan jenis layanan.</p>

                <div class="mt-6 space-y-4">
                    <?php foreach ($paketMix as $idx => $pm): ?>
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-[#111111]"><?= htmlspecialchars($pm['nama']) ?></span>
                                <span class="font-mono-data font-bold text-[#111111]"><?= htmlspecialchars($pm['omzet']) ?></span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-[#F4F6F8] overflow-hidden">
                                <div class="h-full rounded-full <?= $idx === 0 ? 'bg-[#9EF05B]' : ($idx === 1 ? 'bg-[#FACC15]' : 'bg-[#111111]') ?>"
                                     style="width: <?= $pm['porsi'] ?>%;"></div>
                            </div>
                            <p class="mt-1 font-mono-data text-[10px] text-gray-400 text-right"><?= $pm['porsi'] ?>% dari total omzet</p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Hak akses akun Owner</span>
                <span class="font-semibold text-[#111111]">Read-Only (Tanpa Edit/Hapus)</span>
            </div>
        </div>
    </section>
</main>
</body>
</html>
