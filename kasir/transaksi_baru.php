<?php
// Kasir - Input Transaksi Laundry Baru (Auto-Hitung Total JS) - Wish Wash Wosh
$pageTitle  = 'Transaksi Baru';
$role       = 'kasir';
$activeMenu = 'transaksi';
$basePath   = '../';

$paketList = [
    ['kode' => 'LYN-01', 'nama' => 'Cuci Komplit Reguler',  'satuan' => 'Kg',  'harga' => 7000,  'estimasi' => '2 Hari'],
    ['kode' => 'LYN-02', 'nama' => 'Cuci Express 6 Jam',    'satuan' => 'Kg',  'harga' => 14000, 'estimasi' => '6 Jam'],
    ['kode' => 'LYN-03', 'nama' => 'Cuci Kering Lipat',     'satuan' => 'Kg',  'harga' => 5500,  'estimasi' => '2 Hari'],
    ['kode' => 'LYN-04', 'nama' => 'Setrika Uap Saja',      'satuan' => 'Kg',  'harga' => 4500,  'estimasi' => '1 Hari'],
    ['kode' => 'LYN-05', 'nama' => 'Bed Cover Besar',       'satuan' => 'Pcs', 'harga' => 28000, 'estimasi' => '3 Hari'],
    ['kode' => 'LYN-06', 'nama' => 'Dry Clean Jas / Kebaya','satuan' => 'Pcs', 'harga' => 35000, 'estimasi' => '3 Hari'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kasir &middot; Penerimaan Order</span>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Input Transaksi Baru</h1>
            <p class="mt-1 text-sm text-gray-500">
                Total biaya dihitung otomatis berdasarkan paket layanan dan berat/jumlah cucian.
            </p>
        </div>
        <span class="font-mono-data text-xs font-semibold px-4 py-2 rounded-full bg-white border border-gray-200 text-[#111111] self-start sm:self-auto">
            Nota: WWW-20261207-007
        </span>
    </section>

    <!-- Bento Grid: Form (7 Kolom) + Live Preview Struk (5 Kolom) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Form Input Transaksi -->
        <div class="lg:col-span-7 bento-card p-6 sm:p-7">
            <!-- Alert Validasi Berat <= 0 (Access Control - Denying Access) -->
            <div id="qtyAlert" class="hidden mb-5 flex items-start gap-3 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div class="text-xs">
                    <p class="font-bold text-sm">Input Ditolak (Denying Access)</p>
                    <p class="mt-0.5 text-red-700">Berat atau jumlah cucian harus lebih besar dari <span class="font-mono-data font-bold">0</span> untuk memproses transaksi.</p>
                </div>
            </div>

            <form id="transaksiForm" class="space-y-5" novalidate>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="namaPelanggan" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                            Nama Pelanggan
                        </label>
                        <input id="namaPelanggan" type="text" required placeholder="Contoh: Raka Aditya"
                               oninput="recalculate()"
                               class="w-full px-4 py-3 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-medium focus:bg-white focus:border-[#111111] focus:outline-none">
                    </div>
                    <div>
                        <label for="noHp" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                            Nomor WhatsApp / HP
                        </label>
                        <input id="noHp" type="tel" required placeholder="0812-xxxx-xxxx"
                               oninput="recalculate()"
                               class="w-full px-4 py-3 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-mono-data focus:bg-white focus:border-[#111111] focus:outline-none">
                    </div>
                </div>

                <!-- Pilihan Paket Layanan -->
                <div>
                    <label for="paketSelect" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                        Pilih Paket Layanan
                    </label>
                    <select id="paketSelect" onchange="recalculate()"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-medium focus:bg-white focus:border-[#111111] focus:outline-none">
                        <?php foreach ($paketList as $idx => $p): ?>
                            <option value="<?= $idx ?>"
                                    data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                    data-harga="<?= $p['harga'] ?>"
                                    data-satuan="<?= htmlspecialchars($p['satuan']) ?>"
                                    data-estimasi="<?= htmlspecialchars($p['estimasi']) ?>">
                                <?= htmlspecialchars($p['nama']) ?> — Rp <?= number_format($p['harga'], 0, ',', '.') ?> / <?= htmlspecialchars($p['satuan']) ?> (<?= htmlspecialchars($p['estimasi']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Berat/Qty & Status Bayar -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="beratQty" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                            Berat / Jumlah (<span id="satuanLabel">Kg</span>)
                        </label>
                        <div class="relative">
                            <input id="beratQty" type="number" step="0.5" value="3.5"
                                   oninput="recalculate()"
                                   class="w-full px-4 py-3 pr-14 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-mono-data font-bold focus:bg-white focus:border-[#111111] focus:outline-none">
                            <span id="satuanAddon" class="absolute right-4 top-3 font-mono-data text-xs font-semibold text-gray-400">Kg</span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-gray-400">Coba isi <span class="font-mono-data">0</span> untuk demo penolakan validasi.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                            Status Pembayaran
                        </label>
                        <div class="grid grid-cols-2 gap-2 p-1 rounded-2xl bg-[#F4F6F8] border border-gray-200">
                            <label class="cursor-pointer">
                                <input type="radio" name="statusBayar" value="Lunas" checked onchange="recalculate()" class="peer sr-only">
                                <span class="block text-center py-2 rounded-xl text-xs font-semibold text-gray-500 peer-checked:bg-[#9EF05B] peer-checked:text-[#111111] transition-colors">
                                    Lunas
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="statusBayar" value="Belum Lunas" onchange="recalculate()" class="peer sr-only">
                                <span class="block text-center py-2 rounded-xl text-xs font-semibold text-gray-500 peer-checked:bg-[#FEF08A] peer-checked:text-[#854D0E] transition-colors">
                                    Belum Lunas
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="catatan" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">
                        Catatan Khusus (Opsional)
                    </label>
                    <textarea id="catatan" rows="2" placeholder="Contoh: Pisahkan pakaian putih, pewangi lavender..."
                              class="w-full px-4 py-3 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none"></textarea>
                </div>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <button type="submit"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-[#111111] text-white text-sm font-semibold hover:bg-gray-800 transition-colors">
                        <span>Simpan &amp; Cetak Struk Nota</span>
                        <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <rect x="6" y="14" width="12" height="8"/>
                        </svg>
                    </button>
                    <a href="dashboard.php" class="px-5 py-3.5 rounded-2xl bg-[#F4F6F8] text-xs font-semibold text-gray-600 hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Live Ringkasan Kalkulasi Bento Card -->
        <aside class="lg:col-span-5 space-y-5">
            <div class="bento-card p-6 bg-white">
                <div class="flex items-center justify-between pb-4 border-b border-dashed border-gray-200">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Preview Ringkasan</p>
                        <p class="font-mono-data text-sm font-bold text-[#111111] mt-0.5">WWW-20261207-007</p>
                    </div>
                    <span id="prevBayarBadge" class="px-3 py-1 rounded-full text-xs font-semibold bg-[#ECFCCB] text-[#3F6212]">
                        Lunas
                    </span>
                </div>

                <dl class="mt-4 space-y-3 text-xs">
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Pelanggan</dt>
                        <dd id="prevNama" class="font-semibold text-[#111111] text-right">Pelanggan Baru</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">No. HP</dt>
                        <dd id="prevHp" class="font-mono-data text-gray-700 text-right">-</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Paket Dipilih</dt>
                        <dd id="prevPaket" class="font-semibold text-[#111111] text-right">Cuci Komplit Reguler</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Tarif Satuan</dt>
                        <dd id="prevTarif" class="font-mono-data text-gray-700 text-right">Rp 7.000 / Kg</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Berat / Jumlah</dt>
                        <dd id="prevQty" class="font-mono-data font-semibold text-[#111111] text-right">3.5 Kg</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Estimasi Selesai</dt>
                        <dd id="prevEstimasi" class="font-semibold text-[#111111] text-right">2 Hari</dd>
                    </div>
                </dl>

                <!-- Total Highlight Box -->
                <div class="mt-6 p-5 rounded-2xl bg-[#9EF05B] flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#111111]/70">Total Tagihan</span>
                        <span class="text-[11px] text-[#111111]/75">Hitung otomatis real-time</span>
                    </div>
                    <span id="prevTotal" class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]">
                        Rp 24.500
                    </span>
                </div>
            </div>

            <div class="rounded-3xl bg-[#FEF08A]/75 border border-[#FDE047] p-5 text-xs text-[#854D0E] leading-relaxed">
                <p class="font-bold text-[#111111] mb-1">Catatan Validasi A5 (Access Control)</p>
                Sistem secara otomatis menolak penyimpanan jika nilai <span class="font-mono-data font-semibold">berat_qty &le; 0</span> untuk mencegah manipulasi transaksi bernilai nol atau negatif.
            </div>
        </aside>
    </section>
</main>

<script>
    function recalculate() {
        const select = document.getElementById('paketSelect');
        const opt = select.options[select.selectedIndex];

        const namaPaket = opt.dataset.nama;
        const harga     = Number(opt.dataset.harga);
        const satuan    = opt.dataset.satuan;
        const estimasi  = opt.dataset.estimasi;

        const qtyRaw = parseFloat(document.getElementById('beratQty').value);
        const qty    = isNaN(qtyRaw) ? 0 : qtyRaw;
        const total  = qty > 0 ? Math.round(harga * qty) : 0;

        const namaPelanggan = document.getElementById('namaPelanggan').value.trim() || 'Pelanggan Baru';
        const noHp          = document.getElementById('noHp').value.trim() || '-';
        const statusBayar   = document.querySelector('input[name="statusBayar"]:checked').value;

        document.getElementById('satuanLabel').textContent = satuan;
        document.getElementById('satuanAddon').textContent = satuan;

        document.getElementById('prevNama').textContent     = namaPelanggan;
        document.getElementById('prevHp').textContent       = noHp;
        document.getElementById('prevPaket').textContent    = namaPaket;
        document.getElementById('prevTarif').textContent    = `Rp ${harga.toLocaleString('id-ID')} / ${satuan}`;
        document.getElementById('prevQty').textContent      = `${qty} ${satuan}`;
        document.getElementById('prevEstimasi').textContent = estimasi;
        document.getElementById('prevTotal').textContent    = `Rp ${total.toLocaleString('id-ID')}`;

        const badge = document.getElementById('prevBayarBadge');
        badge.textContent = statusBayar;
        badge.className = statusBayar === 'Lunas'
            ? 'px-3 py-1 rounded-full text-xs font-semibold bg-[#ECFCCB] text-[#3F6212]'
            : 'px-3 py-1 rounded-full text-xs font-semibold bg-[#FEF08A] text-[#854D0E]';

        if (qty > 0) {
            document.getElementById('qtyAlert').classList.add('hidden');
        }
    }

    document.getElementById('transaksiForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const qtyRaw = parseFloat(document.getElementById('beratQty').value);
        if (isNaN(qtyRaw) || qtyRaw <= 0) {
            document.getElementById('qtyAlert').classList.remove('hidden');
            return;
        }

        const select = document.getElementById('paketSelect');
        const opt = select.options[select.selectedIndex];
        const total = Math.round(Number(opt.dataset.harga) * qtyRaw);
        const statusBayar = document.querySelector('input[name="statusBayar"]:checked').value;

        const params = new URLSearchParams({
            nota: 'WWW-20261207-007',
            pelanggan: document.getElementById('namaPelanggan').value.trim() || 'Raka Aditya',
            hp: document.getElementById('noHp').value.trim() || '0812-8890-1234',
            paket: opt.dataset.nama,
            qty: `${qtyRaw} ${opt.dataset.satuan}`,
            total: String(total),
            bayar: statusBayar,
            cucian: 'Antrian'
        });

        window.location.href = `cetak_nota.php?${params.toString()}`;
    });

    recalculate();
</script>
</body>
</html>
