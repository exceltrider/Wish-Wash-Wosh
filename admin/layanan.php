<?php
// Admin - Kelola Paket Layanan Laundry - Wish Wash Wosh (Frontend Only)
$pageTitle  = 'Paket Layanan';
$role       = 'admin';
$activeMenu = 'layanan';
$basePath   = '../';

$dummyLayanan = [
    ['kode' => 'LYN-01', 'nama' => 'Cuci Komplit Reguler', 'satuan' => 'Kg',  'harga' => 7000,  'estimasi' => '2 Hari', 'highlight' => false],
    ['kode' => 'LYN-02', 'nama' => 'Cuci Express 6 Jam',   'satuan' => 'Kg',  'harga' => 14000, 'estimasi' => '6 Jam',  'highlight' => true],
    ['kode' => 'LYN-03', 'nama' => 'Cuci Kering Lipat',    'satuan' => 'Kg',  'harga' => 5500,  'estimasi' => '2 Hari', 'highlight' => false],
    ['kode' => 'LYN-04', 'nama' => 'Setrika Uap Saja',     'satuan' => 'Kg',  'harga' => 4500,  'estimasi' => '1 Hari', 'highlight' => false],
    ['kode' => 'LYN-05', 'nama' => 'Bed Cover Besar',      'satuan' => 'Pcs', 'harga' => 28000, 'estimasi' => '3 Hari', 'highlight' => false],
    ['kode' => 'LYN-06', 'nama' => 'Dry Clean Jas / Kebaya','satuan' => 'Pcs', 'harga' => 35000, 'estimasi' => '3 Hari', 'highlight' => false],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Katalog Tarif &amp; Estimasi</span>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Paket Layanan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Atur daftar layanan cuci kiloan dan satuan beserta tarif standar Wish Wash Wosh.
            </p>
        </div>
        <button type="button" onclick="openLayananModal()"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Tambah Layanan</span>
        </button>
    </section>

    <!-- Toast Feedback -->
    <div id="layananToast" class="hidden flex items-center justify-between gap-3 px-5 py-3.5 rounded-2xl bg-[#ECFCCB] border border-[#BEF264] text-[#365314] text-sm font-medium">
        <span id="layananToastMsg">Paket layanan berhasil ditambahkan.</span>
        <button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-xs font-bold underline">Tutup</button>
    </div>

    <!-- Bento Grid Paket Layanan -->
    <section id="layananGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($dummyLayanan as $item): ?>
            <article class="bento-card p-6 flex flex-col justify-between hover:shadow-bento-hover transition-shadow <?= $item['highlight'] ? 'ring-2 ring-[#9EF05B] ring-offset-2 ring-offset-[#F4F6F8]' : '' ?>">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono-data text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F4F6F8] text-gray-600">
                            <?= htmlspecialchars($item['kode']) ?>
                        </span>
                        <div class="flex items-center gap-1.5">
                            <?php if ($item['highlight']): ?>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-[#9EF05B] text-[#111111]">
                                    Populer
                                </span>
                            <?php endif; ?>
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full <?= $item['satuan'] === 'Kg' ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-[#FEF08A] text-[#854D0E]' ?>">
                                Per <?= htmlspecialchars($item['satuan']) ?>
                            </span>
                        </div>
                    </div>

                    <h2 class="mt-4 text-lg font-bold text-[#111111]"><?= htmlspecialchars($item['nama']) ?></h2>
                    <p class="mt-1 text-xs text-gray-500">Estimasi selesai: <span class="font-semibold text-[#111111]"><?= htmlspecialchars($item['estimasi']) ?></span></p>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 flex items-end justify-between">
                    <div>
                        <span class="block text-[11px] text-gray-400">Tarif Dasar</span>
                        <span class="font-mono-data text-2xl font-extrabold text-[#111111]">
                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                        </span>
                        <span class="text-xs text-gray-400">/ <?= htmlspecialchars($item['satuan']) ?></span>
                    </div>
                    <button type="button" onclick="showLayananToast('Preview Edit: <?= htmlspecialchars($item['nama']) ?>')"
                            class="px-3.5 py-2 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-700 hover:bg-[#111111] hover:text-white transition-colors">
                        Ubah
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<!-- Modal Tambah Paket Layanan -->
<div id="layananModal" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md bento-card p-7 bg-white shadow-xl">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-[#111111]">Tambah Paket Layanan</h2>
                <p class="text-xs text-gray-500">Tambahkan layanan baru ke katalog Wish Wash Wosh.</p>
            </div>
            <button type="button" onclick="closeLayananModal()" class="w-8 h-8 rounded-full bg-[#F4F6F8] text-gray-500 hover:text-[#111111] flex items-center justify-center">&times;</button>
        </div>

        <form id="addLayananForm" class="space-y-4">
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode</label>
                    <input id="kodeLayanan" type="text" required value="LYN-07"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-mono-data focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Paket</label>
                    <input id="namaLayanan" type="text" required placeholder="Contoh: Cuci Sepatu Canvas"
                           class="w-full px-4 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Satuan</label>
                    <select id="satuanLayanan" class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none">
                        <option value="Kg">Kg</option>
                        <option value="Pcs">Pcs</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga (Rp)</label>
                    <input id="hargaLayanan" type="number" min="1000" step="500" required placeholder="25000"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-mono-data focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Estimasi</label>
                    <input id="estimasiLayanan" type="text" required placeholder="2 Hari"
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeLayananModal()" class="px-4 py-2.5 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-600 hover:bg-gray-200">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800">
                    Simpan Layanan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openLayananModal() { document.getElementById('layananModal').classList.remove('hidden'); }
    function closeLayananModal() { document.getElementById('layananModal').classList.add('hidden'); }

    function showLayananToast(msg) {
        const box = document.getElementById('layananToast');
        document.getElementById('layananToastMsg').textContent = msg;
        box.classList.remove('hidden');
    }

    document.getElementById('addLayananForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const kode = document.getElementById('kodeLayanan').value.trim();
        const nama = document.getElementById('namaLayanan').value.trim();
        const satuan = document.getElementById('satuanLayanan').value;
        const harga = Number(document.getElementById('hargaLayanan').value);
        const estimasi = document.getElementById('estimasiLayanan').value.trim();
        const badgeCls = satuan === 'Kg' ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-[#FEF08A] text-[#854D0E]';

        const card = document.createElement('article');
        card.className = 'bento-card p-6 flex flex-col justify-between hover:shadow-bento-hover transition-shadow';
        card.innerHTML = `
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono-data text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F4F6F8] text-gray-600">${kode}</span>
                    <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full ${badgeCls}">Per ${satuan}</span>
                </div>
                <h2 class="mt-4 text-lg font-bold text-[#111111]">${nama}</h2>
                <p class="mt-1 text-xs text-gray-500">Estimasi selesai: <span class="font-semibold text-[#111111]">${estimasi}</span></p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-end justify-between">
                <div>
                    <span class="block text-[11px] text-gray-400">Tarif Dasar</span>
                    <span class="font-mono-data text-2xl font-extrabold text-[#111111]">Rp ${harga.toLocaleString('id-ID')}</span>
                    <span class="text-xs text-gray-400">/ ${satuan}</span>
                </div>
                <button type="button" onclick="showLayananToast('Preview Edit: ${nama}')"
                        class="px-3.5 py-2 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-700 hover:bg-[#111111] hover:text-white transition-colors">
                    Ubah
                </button>
            </div>
        `;
        document.getElementById('layananGrid').prepend(card);
        this.reset();
        closeLayananModal();
        showLayananToast(`Paket "${nama}" (${kode}) ditambahkan ke katalog.`);
    });
</script>
</body>
</html>
