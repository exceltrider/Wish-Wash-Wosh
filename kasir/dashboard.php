<?php
// Kasir Dashboard - Wish Wash Wosh (Frontend Only)
$pageTitle  = 'Dashboard Kasir';
$role       = 'kasir';
$activeMenu = 'dashboard';
$basePath   = '../';

$dummyOrders = [
    ['nota' => 'WWW-20261207-001', 'pelanggan' => 'Nadia Kusuma',   'hp' => '0812-3409-1120', 'paket' => 'Cuci Komplit Reguler', 'qty' => '4.5 Kg', 'total' => 31500, 'cucian' => 'Diambil', 'bayar' => 'Lunas'],
    ['nota' => 'WWW-20261207-002', 'pelanggan' => 'Reza Mahendra',  'hp' => '0856-9122-4401', 'paket' => 'Cuci Express 6 Jam',   'qty' => '3.0 Kg', 'total' => 42000, 'cucian' => 'Selesai', 'bayar' => 'Lunas'],
    ['nota' => 'WWW-20261207-003', 'pelanggan' => 'Salsa Putri',    'hp' => '0813-7780-9034', 'paket' => 'Bed Cover Besar',      'qty' => '2 Pcs',  'total' => 56000, 'cucian' => 'Selesai', 'bayar' => 'Belum Lunas'],
    ['nota' => 'WWW-20261207-004', 'pelanggan' => 'Bagas Pratama',  'hp' => '0821-5501-8821', 'paket' => 'Cuci Komplit Reguler', 'qty' => '6.0 Kg', 'total' => 42000, 'cucian' => 'Dicuci',  'bayar' => 'Belum Lunas'],
    ['nota' => 'WWW-20261207-005', 'pelanggan' => 'Clara Wijaya',   'hp' => '0878-2219-6700', 'paket' => 'Dry Clean Jas / Kebaya','qty' => '1 Pcs', 'total' => 35000, 'cucian' => 'Antrian', 'bayar' => 'Lunas'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212] text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#65A30D]"></span>
                    Shift Kasir Aktif &middot; <span class="font-mono-data">07:00–21:00 WIB</span>
                </span>
                <a href="../error/jam_kerja.php" class="text-xs font-medium text-gray-400 hover:text-[#111111] underline underline-offset-2">
                    Preview Luar Jam Kerja
                </a>
            </div>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">
                Meja Operasional Kasir
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Catat cucian masuk, perbarui progres pencucian, dan cetak struk nota pelanggan dengan cepat.
            </p>
        </div>

        <a href="transaksi_baru.php"
           class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Transaksi Baru</span>
        </a>
    </section>

    <!-- Bento KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="rounded-3xl bg-[#9EF05B] border border-[#8CE046] p-6">
            <span class="text-xs font-bold uppercase tracking-wider text-[#111111]/75">Cucian Hari Ini</span>
            <p class="mt-4 font-mono-data text-4xl font-extrabold text-[#111111]">14</p>
            <p class="mt-1 text-xs font-medium text-[#111111]/75">Total berat <span class="font-mono-data font-bold">52.5 Kg</span></p>
        </div>

        <div class="bento-card p-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Sedang Diproses</span>
            <p class="mt-4 font-mono-data text-4xl font-extrabold text-[#111111]">6</p>
            <p class="mt-1 text-xs text-gray-500">2 Antrian &middot; 4 Dicuci</p>
        </div>

        <div class="rounded-3xl bg-[#FEF08A] border border-[#FDE047] p-6">
            <span class="text-xs font-bold uppercase tracking-wider text-[#854D0E]">Siap Diambil</span>
            <p class="mt-4 font-mono-data text-4xl font-extrabold text-[#111111]">5</p>
            <p class="mt-1 text-xs font-medium text-[#854D0E]">2 nota masih Belum Lunas</p>
        </div>

        <div class="bento-card p-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kas Masuk Hari Ini</span>
            <p class="mt-4 font-mono-data text-3xl font-extrabold text-[#111111]">Rp 485rb</p>
            <p class="mt-1 text-xs text-gray-500">Dari 11 nota berstatus Lunas</p>
        </div>
    </section>

    <!-- Alert Validasi Bisnis (Access Control - Denying Access) -->
    <div id="kasirAlert" class="hidden flex items-start justify-between gap-3 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold" id="kasirAlertTitle">Validasi Access Control (Denying Access)</p>
                <p class="text-xs text-red-700 mt-0.5" id="kasirAlertMsg"></p>
            </div>
        </div>
        <button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-xs font-bold text-red-700 underline shrink-0">Tutup</button>
    </div>

    <!-- Tabel Daftar Transaksi Aktif -->
    <section class="bento-card p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-[#111111]">Antrian &amp; Transaksi Terbaru</h2>
                <p class="text-xs text-gray-500 mt-0.5">Ubah status langsung atau cetak struk nota. Nota <span class="font-semibold text-[#111111]">Belum Lunas</span> tidak boleh diubah menjadi <span class="font-semibold text-[#111111]">Diambil</span>.</p>
            </div>
            <a href="daftar_transaksi.php" class="text-xs font-semibold text-[#111111] px-4 py-2 rounded-full bg-[#F4F6F8] hover:bg-[#ECFCCB] transition-colors self-start sm:self-auto">
                Lihat Semua Cucian
            </a>
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">No. Nota</th>
                        <th class="pb-3 pr-4">Pelanggan</th>
                        <th class="pb-3 pr-4">Paket &amp; Berat</th>
                        <th class="pb-3 pr-4">Total</th>
                        <th class="pb-3 pr-4">Status Cucian</th>
                        <th class="pb-3 pr-4">Pembayaran</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($dummyOrders as $o):
                        $statusBadge = [
                            'Antrian' => 'bg-gray-100 text-gray-700',
                            'Dicuci'  => 'bg-[#FEF08A] text-[#854D0E]',
                            'Selesai' => 'bg-[#ECFCCB] text-[#3F6212]',
                            'Diambil' => 'bg-[#111111] text-white',
                        ][$o['cucian']];
                        $isLunas = ($o['bayar'] === 'Lunas');
                        $notaQuery = http_build_query([
                            'nota'      => $o['nota'],
                            'pelanggan' => $o['pelanggan'],
                            'hp'        => $o['hp'],
                            'paket'     => $o['paket'],
                            'qty'       => $o['qty'],
                            'total'     => $o['total'],
                            'bayar'     => $o['bayar'],
                            'cucian'    => $o['cucian'],
                        ]);
                    ?>
                        <tr class="hover:bg-[#F4F6F8]/60 transition-colors" data-bayar="<?= htmlspecialchars($o['bayar']) ?>" data-nota="<?= htmlspecialchars($o['nota']) ?>">
                            <td class="py-4 pr-4 font-mono-data text-xs font-semibold text-[#111111] whitespace-nowrap">
                                <?= htmlspecialchars($o['nota']) ?>
                            </td>
                            <td class="py-4 pr-4">
                                <p class="font-semibold text-[#111111]"><?= htmlspecialchars($o['pelanggan']) ?></p>
                                <p class="font-mono-data text-[11px] text-gray-400"><?= htmlspecialchars($o['hp']) ?></p>
                            </td>
                            <td class="py-4 pr-4">
                                <p class="text-xs font-medium text-[#111111]"><?= htmlspecialchars($o['paket']) ?></p>
                                <p class="font-mono-data text-[11px] text-gray-500"><?= htmlspecialchars($o['qty']) ?></p>
                            </td>
                            <td class="py-4 pr-4 font-mono-data text-xs font-bold text-[#111111] whitespace-nowrap">
                                Rp <?= number_format($o['total'], 0, ',', '.') ?>
                            </td>
                            <td class="py-4 pr-4">
                                <select onchange="handleStatusChange(this)" data-prev="<?= htmlspecialchars($o['cucian']) ?>"
                                        class="text-xs font-semibold px-3 py-1.5 rounded-full border-0 cursor-pointer focus:outline-none <?= $statusBadge ?>">
                                    <?php foreach (['Antrian', 'Dicuci', 'Selesai', 'Diambil'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $o['cucian'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="py-4 pr-4 whitespace-nowrap">
                                <button type="button" onclick="togglePayment(this)"
                                        class="pay-pill text-xs font-semibold px-3 py-1 rounded-full transition-colors <?= $isLunas ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-red-50 text-red-700 hover:bg-red-100' ?>">
                                    <?= htmlspecialchars($o['bayar']) ?>
                                </button>
                            </td>
                            <td class="py-4 text-right whitespace-nowrap">
                                <a href="cetak_nota.php?<?= htmlspecialchars($notaQuery) ?>"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#F4F6F8] text-xs font-semibold text-[#111111] hover:bg-[#9EF05B] transition-colors">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 6 2 18 2 18 9"/>
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                        <rect x="6" y="14" width="12" height="8"/>
                                    </svg>
                                    <span>Cetak Nota</span>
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
    const statusStyles = {
        'Antrian': 'bg-gray-100 text-gray-700',
        'Dicuci':  'bg-[#FEF08A] text-[#854D0E]',
        'Selesai': 'bg-[#ECFCCB] text-[#3F6212]',
        'Diambil': 'bg-[#111111] text-white'
    };

    function showKasirAlert(msg) {
        const box = document.getElementById('kasirAlert');
        document.getElementById('kasirAlertMsg').textContent = msg;
        box.classList.remove('hidden');
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function handleStatusChange(selectEl) {
        const row = selectEl.closest('tr');
        const bayar = row.dataset.bayar;
        const nota = row.dataset.nota;
        const nextVal = selectEl.value;

        // Validasi Bisnis Access Control: Tolak 'Diambil' jika 'Belum Lunas'
        if (nextVal === 'Diambil' && bayar !== 'Lunas') {
            selectEl.value = selectEl.dataset.prev;
            showKasirAlert(`Transaksi ${nota} masih berstatus "Belum Lunas". Pelanggan wajib melunasi pembayaran terlebih dahulu sebelum status diubah menjadi "Diambil".`);
            return;
        }

        document.getElementById('kasirAlert').classList.add('hidden');
        selectEl.dataset.prev = nextVal;
        selectEl.className = `text-xs font-semibold px-3 py-1.5 rounded-full border-0 cursor-pointer focus:outline-none ${statusStyles[nextVal]}`;
    }

    function togglePayment(btn) {
        const row = btn.closest('tr');
        const current = row.dataset.bayar;
        if (current === 'Belum Lunas') {
            row.dataset.bayar = 'Lunas';
            btn.textContent = 'Lunas';
            btn.className = 'pay-pill text-xs font-semibold px-3 py-1 rounded-full transition-colors bg-[#ECFCCB] text-[#3F6212]';
            document.getElementById('kasirAlert').classList.add('hidden');
        } else {
            row.dataset.bayar = 'Belum Lunas';
            btn.textContent = 'Belum Lunas';
            btn.className = 'pay-pill text-xs font-semibold px-3 py-1 rounded-full transition-colors bg-red-50 text-red-700 hover:bg-red-100';
        }
    }
</script>
</body>
</html>
