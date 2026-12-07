<?php
// Owner - Laporan Transaksi & Filter Tanggal (Read-Only UI) - Wish Wash Wosh
$pageTitle  = 'Laporan Transaksi';
$role       = 'owner';
$activeMenu = 'laporan';
$basePath   = '../';

$reportRows = [
    ['tgl' => '2026-12-07', 'nota' => 'WWW-20261207-006', 'pelanggan' => 'Aulia Rahman',   'paket' => 'Cuci Express 6 Jam',    'qty' => '3.5 Kg', 'total' => 49000, 'cucian' => 'Dicuci',  'bayar' => 'Lunas',       'kasir' => 'Rani Kusuma'],
    ['tgl' => '2026-12-07', 'nota' => 'WWW-20261207-005', 'pelanggan' => 'Clara Wijaya',   'paket' => 'Dry Clean Jas / Kebaya','qty' => '1 Pcs',  'total' => 35000, 'cucian' => 'Antrian', 'bayar' => 'Lunas',       'kasir' => 'Rani Kusuma'],
    ['tgl' => '2026-12-07', 'nota' => 'WWW-20261207-003', 'pelanggan' => 'Salsa Putri',    'paket' => 'Bed Cover Besar',       'qty' => '2 Pcs',  'total' => 56000, 'cucian' => 'Selesai', 'bayar' => 'Belum Lunas', 'kasir' => 'Rani Kusuma'],
    ['tgl' => '2026-12-06', 'nota' => 'WWW-20261206-019', 'pelanggan' => 'Hendra Gunawan', 'paket' => 'Cuci Komplit Reguler',  'qty' => '7.0 Kg', 'total' => 49000, 'cucian' => 'Diambil', 'bayar' => 'Lunas',       'kasir' => 'Dimas Saputra'],
    ['tgl' => '2026-12-06', 'nota' => 'WWW-20261206-018', 'pelanggan' => 'Maya Sari',      'paket' => 'Cuci Express 6 Jam',    'qty' => '4.0 Kg', 'total' => 56000, 'cucian' => 'Diambil', 'bayar' => 'Lunas',       'kasir' => 'Dimas Saputra'],
    ['tgl' => '2026-12-05', 'nota' => 'WWW-20261205-014', 'pelanggan' => 'Doni Prasetyo',  'paket' => 'Bed Cover Besar',       'qty' => '3 Pcs',  'total' => 84000, 'cucian' => 'Diambil', 'bayar' => 'Lunas',       'kasir' => 'Rani Kusuma'],
    ['tgl' => '2026-12-04', 'nota' => 'WWW-20261204-009', 'pelanggan' => 'Intan Permata',  'paket' => 'Cuci Komplit Reguler',  'qty' => '5.5 Kg', 'total' => 38500, 'cucian' => 'Diambil', 'bayar' => 'Lunas',       'kasir' => 'Dimas Saputra'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#111111] text-white text-[11px] font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-[#9EF05B]"></span>
                Laporan Read-Only
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Laporan Transaksi</h1>
            <p class="mt-1 text-sm text-gray-500">Filter riwayat transaksi berdasarkan rentang tanggal dan status pembayaran.</p>
        </div>

        <button type="button" onclick="window.print()"
                class="no-print inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            <span>Cetak Laporan</span>
        </button>
    </section>

    <!-- Bento Filter Tanggal & Ringkasan Dinamis -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 bento-card p-6 no-print">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="tglMulai" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Dari Tanggal</label>
                    <input id="tglMulai" type="date" value="2026-12-04" onchange="filterLaporan()"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 font-mono-data text-xs font-semibold focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
                <div>
                    <label for="tglSelesai" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Sampai Tanggal</label>
                    <input id="tglSelesai" type="date" value="2026-12-07" onchange="filterLaporan()"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 font-mono-data text-xs font-semibold focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
                <div>
                    <label for="filterBayar" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Status Bayar</label>
                    <select id="filterBayar" onchange="filterLaporan()"
                            class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-xs font-semibold focus:bg-white focus:border-[#111111] focus:outline-none">
                        <option value="all">Semua Status</option>
                        <option value="Lunas">Lunas</option>
                        <option value="Belum Lunas">Belum Lunas</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 rounded-3xl bg-[#ECFCCB] border border-[#BEF264] p-6 flex flex-col justify-center">
            <span class="text-xs font-bold uppercase tracking-wider text-[#3F6212]">Total Terfilter</span>
            <p id="sumTotal" class="mt-1 font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]">Rp 367.500</p>
            <p id="sumCount" class="mt-1 text-xs font-medium text-[#3F6212]">Menampilkan 7 transaksi (Read-Only)</p>
        </div>
    </section>

    <!-- Tabel Laporan Read-Only (Tanpa Tombol Edit/Hapus) -->
    <section class="bento-card p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">Tanggal</th>
                        <th class="pb-3 pr-4">No. Nota</th>
                        <th class="pb-3 pr-4">Pelanggan</th>
                        <th class="pb-3 pr-4">Paket &amp; Qty</th>
                        <th class="pb-3 pr-4">Kasir</th>
                        <th class="pb-3 pr-4">Status</th>
                        <th class="pb-3 pr-4">Bayar</th>
                        <th class="pb-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($reportRows as $r):
                        $bayarCls = $r['bayar'] === 'Lunas' ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-[#FEF08A] text-[#854D0E]';
                    ?>
                        <tr class="laporan-row hover:bg-[#F4F6F8]/60 transition-colors"
                            data-tgl="<?= htmlspecialchars($r['tgl']) ?>"
                            data-bayar="<?= htmlspecialchars($r['bayar']) ?>"
                            data-total="<?= $r['total'] ?>">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap"><?= htmlspecialchars($r['tgl']) ?></td>
                            <td class="py-3.5 pr-4 font-mono-data text-xs font-semibold text-[#111111] whitespace-nowrap"><?= htmlspecialchars($r['nota']) ?></td>
                            <td class="py-3.5 pr-4 font-semibold text-[#111111]"><?= htmlspecialchars($r['pelanggan']) ?></td>
                            <td class="py-3.5 pr-4 text-xs text-gray-600"><?= htmlspecialchars($r['paket']) ?> <span class="font-mono-data text-gray-400">(<?= htmlspecialchars($r['qty']) ?>)</span></td>
                            <td class="py-3.5 pr-4 text-xs text-gray-600"><?= htmlspecialchars($r['kasir']) ?></td>
                            <td class="py-3.5 pr-4">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-[#F4F6F8] text-gray-700"><?= htmlspecialchars($r['cucian']) ?></span>
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full <?= $bayarCls ?>"><?= htmlspecialchars($r['bayar']) ?></span>
                            </td>
                            <td class="py-3.5 text-right font-mono-data text-xs font-bold text-[#111111] whitespace-nowrap">
                                Rp <?= number_format($r['total'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
    function filterLaporan() {
        const start = document.getElementById('tglMulai').value;
        const end   = document.getElementById('tglSelesai').value;
        const bayar = document.getElementById('filterBayar').value;

        let total = 0;
        let count = 0;

        document.querySelectorAll('.laporan-row').forEach(row => {
            const tgl = row.dataset.tgl;
            const b   = row.dataset.bayar;
            const okDate  = (!start || tgl >= start) && (!end || tgl <= end);
            const okBayar = (bayar === 'all' || b === bayar);

            if (okDate && okBayar) {
                row.style.display = '';
                total += Number(row.dataset.total);
                count += 1;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('sumTotal').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('sumCount').textContent = `Menampilkan ${count} transaksi (Read-Only)`;
    }

    filterLaporan();
</script>
</body>
</html>
