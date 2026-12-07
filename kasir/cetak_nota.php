<?php
// Kasir - Tampilan Cetak Struk Nota Minimalis Siap Print - Wish Wash Wosh
$pageTitle = 'Cetak Struk Nota';

// Ambil data dari query string atau gunakan dummy default agar bisa langsung dibuka & di-screenshot
$nota      = isset($_GET['nota'])      ? $_GET['nota']      : 'WWW-20261207-001';
$pelanggan = isset($_GET['pelanggan']) ? $_GET['pelanggan'] : 'Nadia Kusuma';
$hp        = isset($_GET['hp'])        ? $_GET['hp']        : '0812-3409-1120';
$paket     = isset($_GET['paket'])     ? $_GET['paket']     : 'Cuci Komplit Reguler';
$qty       = isset($_GET['qty'])       ? $_GET['qty']       : '4.5 Kg';
$total     = isset($_GET['total'])     ? (int)$_GET['total']: 31500;
$bayar     = isset($_GET['bayar'])     ? $_GET['bayar']     : 'Lunas';
$cucian    = isset($_GET['cucian'])    ? $_GET['cucian']    : 'Selesai';

include __DIR__ . '/../includes/header.php';
?>

<main class="flex-1 flex flex-col items-center justify-center px-4 py-10">

    <!-- Action Bar (Otomatis tersembunyi saat dicetak) -->
    <div class="no-print w-full max-w-md mb-5 flex items-center justify-between gap-3">
        <a href="dashboard.php"
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:border-[#111111] transition-colors">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            <span>Kembali ke Kasir</span>
        </a>

        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors">
            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            <span>Cetak Struk</span>
        </button>
    </div>

    <!-- Kertas Struk Minimalis Siap Print -->
    <article class="w-full max-w-md bg-white border border-gray-200 rounded-3xl p-7 sm:p-8 shadow-bento print:shadow-none print:border-0 print:rounded-none print:p-2">

        <!-- Header Brand Struk -->
        <div class="text-center pb-5 border-b border-dashed border-gray-300">
            <div class="w-11 h-11 rounded-2xl bg-[#111111] text-[#9EF05B] flex items-center justify-center mx-auto mb-3 print:border print:border-black">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M7.5 13.5c1.5-2 3-2 4.5 0s3 2 4.5 0"/>
                    <circle cx="15" cy="8.5" r="1" fill="currentColor" stroke="none"/>
                </svg>
            </div>
            <h1 class="text-lg font-extrabold tracking-tight text-[#111111]">Wish Wash Wosh</h1>
            <p class="text-[11px] text-gray-500 mt-0.5">Jl. Merdeka Bersih No. 28, Jakarta &middot; 0811-2233-4455</p>
            <p class="text-[11px] text-gray-400">Jam Operasional: 07:00 – 21:00 WIB</p>
        </div>

        <!-- Metadata Nota -->
        <div class="py-4 border-b border-dashed border-gray-300 space-y-2 text-xs">
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Nomor Nota</span>
                <span class="font-mono-data font-bold text-[#111111]"><?= htmlspecialchars($nota) ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Tanggal Masuk</span>
                <span class="font-mono-data text-gray-700">07 Des 2026, 20:45 WIB</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Kasir Bertugas</span>
                <span class="font-medium text-[#111111]">Rani Kusuma</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Pelanggan</span>
                <span class="font-semibold text-[#111111]"><?= htmlspecialchars($pelanggan) ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Kontak HP</span>
                <span class="font-mono-data text-gray-700"><?= htmlspecialchars($hp) ?></span>
            </div>
        </div>

        <!-- Rincian Layanan -->
        <div class="py-5 border-b border-dashed border-gray-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-bold text-[#111111]"><?= htmlspecialchars($paket) ?></p>
                    <p class="font-mono-data text-xs text-gray-500 mt-0.5">Volume / Jumlah: <?= htmlspecialchars($qty) ?></p>
                </div>
                <p class="font-mono-data text-sm font-bold text-[#111111] whitespace-nowrap">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </p>
            </div>
        </div>

        <!-- Total & Status Pembayaran -->
        <div class="py-5 border-b border-dashed border-gray-300 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Total Pembayaran</span>
                <span class="font-mono-data text-2xl font-extrabold text-[#111111]">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </span>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <span class="text-gray-500">Status Pembayaran</span>
                <span class="px-3 py-1 rounded-full font-bold <?= $bayar === 'Lunas' ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-[#FEF08A] text-[#854D0E]' ?>">
                    <?= htmlspecialchars(strtoupper($bayar)) ?>
                </span>
            </div>

            <div class="flex items-center justify-between text-xs">
                <span class="text-gray-500">Progres Cucian</span>
                <span class="font-semibold text-[#111111]"><?= htmlspecialchars($cucian) ?></span>
            </div>
        </div>

        <!-- Footer Struk -->
        <div class="pt-5 text-center space-y-2">
            <p class="text-xs font-semibold text-[#111111]">Terima kasih telah mempercayakan cucian Anda!</p>
            <p class="text-[11px] text-gray-400 leading-relaxed">
                Harap tunjukkan nota ini saat pengambilan cucian. Pengambilan hanya dilayani untuk transaksi berstatus <span class="font-semibold text-gray-600">LUNAS</span>.
            </p>
            <p class="pt-2 font-mono-data text-[10px] tracking-widest text-gray-400 uppercase">
                *** <?= htmlspecialchars($nota) ?> ***
            </p>
        </div>
    </article>
</main>
</body>
</html>
