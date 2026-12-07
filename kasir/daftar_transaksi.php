<?php
// Kasir - Daftar Seluruh Cucian & Filter Status - Wish Wash Wosh (Frontend Only)
$pageTitle  = 'Daftar Cucian';
$role       = 'kasir';
$activeMenu = 'daftar';
$basePath   = '../';

$allOrders = [
    ['nota' => 'WWW-20261207-001', 'pelanggan' => 'Nadia Kusuma',   'hp' => '0812-3409-1120', 'paket' => 'Cuci Komplit Reguler',  'qty' => '4.5 Kg', 'total' => 31500, 'cucian' => 'Diambil', 'bayar' => 'Lunas',       'tgl' => '07 Des 2026, 08:15'],
    ['nota' => 'WWW-20261207-002', 'pelanggan' => 'Reza Mahendra',  'hp' => '0856-9122-4401', 'paket' => 'Cuci Express 6 Jam',    'qty' => '3.0 Kg', 'total' => 42000, 'cucian' => 'Selesai', 'bayar' => 'Lunas',       'tgl' => '07 Des 2026, 09:40'],
    ['nota' => 'WWW-20261207-003', 'pelanggan' => 'Salsa Putri',    'hp' => '0813-7780-9034', 'paket' => 'Bed Cover Besar',       'qty' => '2 Pcs',  'total' => 56000, 'cucian' => 'Selesai', 'bayar' => 'Belum Lunas', 'tgl' => '07 Des 2026, 11:05'],
    ['nota' => 'WWW-20261207-004', 'pelanggan' => 'Bagas Pratama',  'hp' => '0821-5501-8821', 'paket' => 'Cuci Komplit Reguler',  'qty' => '6.0 Kg', 'total' => 42000, 'cucian' => 'Dicuci',  'bayar' => 'Belum Lunas', 'tgl' => '07 Des 2026, 13:22'],
    ['nota' => 'WWW-20261207-005', 'pelanggan' => 'Clara Wijaya',   'hp' => '0878-2219-6700', 'paket' => 'Dry Clean Jas / Kebaya','qty' => '1 Pcs',  'total' => 35000, 'cucian' => 'Antrian', 'bayar' => 'Lunas',       'tgl' => '07 Des 2026, 15:10'],
    ['nota' => 'WWW-20261207-006', 'pelanggan' => 'Aulia Rahman',   'hp' => '0819-4002-5511', 'paket' => 'Cuci Express 6 Jam',    'qty' => '3.5 Kg', 'total' => 49000, 'cucian' => 'Dicuci',  'bayar' => 'Lunas',       'tgl' => '07 Des 2026, 17:45'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kasir &middot; Pelacakan Status</span>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Daftar Cucian</h1>
            <p class="mt-1 text-sm text-gray-500">Filter antrian berdasarkan progres cucian atau cari nomor nota pelanggan.</p>
        </div>
        <a href="transaksi_baru.php"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors self-start sm:self-auto">
            <span>+ Input Transaksi</span>
        </a>
    </section>

    <section class="bento-card p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-gray-100">
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="filterCucian('all', this)" class="cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#111111] text-white">Semua</button>
                <button type="button" onclick="filterCucian('Antrian', this)" class="cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">Antrian</button>
                <button type="button" onclick="filterCucian('Dicuci', this)" class="cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">Dicuci</button>
                <button type="button" onclick="filterCucian('Selesai', this)" class="cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">Selesai</button>
                <button type="button" onclick="filterCucian('Diambil', this)" class="cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">Diambil</button>
            </div>
            <input id="searchOrder" type="text" oninput="applyOrderFilter()" placeholder="Cari nota atau nama..."
                   class="w-full sm:w-64 px-4 py-2 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-medium focus:bg-white focus:border-[#111111] focus:outline-none">
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">No. Nota</th>
                        <th class="pb-3 pr-4">Waktu Masuk</th>
                        <th class="pb-3 pr-4">Pelanggan</th>
                        <th class="pb-3 pr-4">Layanan</th>
                        <th class="pb-3 pr-4">Total</th>
                        <th class="pb-3 pr-4">Status</th>
                        <th class="pb-3 pr-4">Bayar</th>
                        <th class="pb-3 text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($allOrders as $o):
                        $stClass = [
                            'Antrian' => 'bg-gray-100 text-gray-700',
                            'Dicuci'  => 'bg-[#FEF08A] text-[#854D0E]',
                            'Selesai' => 'bg-[#ECFCCB] text-[#3F6212]',
                            'Diambil' => 'bg-[#111111] text-white',
                        ][$o['cucian']];
                        $bayarClass = $o['bayar'] === 'Lunas' ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-red-50 text-red-700';
                        $q = http_build_query([
                            'nota' => $o['nota'], 'pelanggan' => $o['pelanggan'], 'hp' => $o['hp'],
                            'paket' => $o['paket'], 'qty' => $o['qty'], 'total' => $o['total'],
                            'bayar' => $o['bayar'], 'cucian' => $o['cucian'],
                        ]);
                    ?>
                        <tr class="order-row hover:bg-[#F4F6F8]/60 transition-colors"
                            data-status="<?= htmlspecialchars($o['cucian']) ?>"
                            data-search="<?= htmlspecialchars(strtolower($o['nota'] . ' ' . $o['pelanggan'] . ' ' . $o['paket'])) ?>">
                            <td class="py-4 pr-4 font-mono-data text-xs font-semibold text-[#111111] whitespace-nowrap"><?= htmlspecialchars($o['nota']) ?></td>
                            <td class="py-4 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap"><?= htmlspecialchars($o['tgl']) ?></td>
                            <td class="py-4 pr-4 font-semibold text-[#111111]"><?= htmlspecialchars($o['pelanggan']) ?></td>
                            <td class="py-4 pr-4 text-xs text-gray-600"><?= htmlspecialchars($o['paket']) ?> <span class="font-mono-data text-gray-400">(<?= htmlspecialchars($o['qty']) ?>)</span></td>
                            <td class="py-4 pr-4 font-mono-data text-xs font-bold text-[#111111] whitespace-nowrap">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                            <td class="py-4 pr-4"><span class="text-xs font-semibold px-3 py-1 rounded-full <?= $stClass ?>"><?= htmlspecialchars($o['cucian']) ?></span></td>
                            <td class="py-4 pr-4"><span class="text-xs font-semibold px-3 py-1 rounded-full <?= $bayarClass ?>"><?= htmlspecialchars($o['bayar']) ?></span></td>
                            <td class="py-4 text-right">
                                <a href="cetak_nota.php?<?= htmlspecialchars($q) ?>" class="px-3 py-1.5 rounded-full bg-[#F4F6F8] text-xs font-semibold text-[#111111] hover:bg-[#9EF05B] transition-colors">
                                    Nota
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
    let currentOrderStatus = 'all';

    function filterCucian(status, btnEl) {
        currentOrderStatus = status;
        document.querySelectorAll('.cucian-tab').forEach(b => {
            b.className = 'cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200';
        });
        btnEl.className = 'cucian-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#111111] text-white';
        applyOrderFilter();
    }

    function applyOrderFilter() {
        const q = document.getElementById('searchOrder').value.trim().toLowerCase();
        document.querySelectorAll('.order-row').forEach(row => {
            const okStatus = (currentOrderStatus === 'all' || row.dataset.status === currentOrderStatus);
            const okText = row.dataset.search.includes(q);
            row.style.display = (okStatus && okText) ? '' : 'none';
        });
    }
</script>
</body>
</html>
