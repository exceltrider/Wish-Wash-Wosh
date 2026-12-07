<?php
// Pusat Preview Semua Halaman UI (All-in-One Launcher untuk Excel) - Wish Wash Wosh
$pageTitle = 'UI Preview Hub — Semua Halaman';

$groups = [
    [
        'title' => '1. Autentikasi & Keamanan',
        'tag'   => 'Authentication & Access Control',
        'items' => [
            ['label' => 'Login (Normal)',          'url' => 'index.php',                                    'badge' => 'Auth'],
            ['label' => 'Login (Error 2/3)',       'url' => 'index.php?attempt=2',                          'badge' => 'Auth'],
            ['label' => 'Blokir Salah 3x (30s)',   'url' => 'blokir.php',                                   'badge' => 'Brute Force'],
            ['label' => 'Lockscreen (Admin)',      'url' => 'lockscreen.php?role=admin&return=admin/dashboard.php', 'badge' => 'Lock'],
            ['label' => 'Lockscreen (Kasir)',      'url' => 'lockscreen.php?role=kasir&return=kasir/dashboard.php', 'badge' => 'Lock'],
        ],
    ],
    [
        'title' => '2. Role Admin',
        'tag'   => 'Authorization — Admin',
        'items' => [
            ['label' => 'Admin Dashboard',         'url' => 'admin/dashboard.php', 'badge' => 'Admin'],
            ['label' => 'Data User (Aktif/Revoke)','url' => 'admin/users.php',     'badge' => 'Access Control'],
            ['label' => 'Paket Layanan',           'url' => 'admin/layanan.php',   'badge' => 'Admin'],
            ['label' => 'Activity Log (Admin)',    'url' => 'admin/logs.php',      'badge' => 'Accountability'],
        ],
    ],
    [
        'title' => '3. Role Kasir',
        'tag'   => 'Authorization — Kasir',
        'items' => [
            ['label' => 'Kasir Dashboard',         'url' => 'kasir/dashboard.php',        'badge' => 'Kasir'],
            ['label' => 'Transaksi Baru (Auto-JS)','url' => 'kasir/transaksi_baru.php',   'badge' => 'Validasi'],
            ['label' => 'Daftar Cucian',           'url' => 'kasir/daftar_transaksi.php', 'badge' => 'Kasir'],
            ['label' => 'Cetak Struk Nota',        'url' => 'kasir/cetak_nota.php',       'badge' => 'Print'],
        ],
    ],
    [
        'title' => '4. Role Owner (Read-Only)',
        'tag'   => 'Authorization & Auditing',
        'items' => [
            ['label' => 'Overview Omzet',          'url' => 'owner/dashboard.php', 'badge' => 'Read-Only'],
            ['label' => 'Laporan & Filter Tanggal','url' => 'owner/laporan.php',   'badge' => 'Auditing'],
            ['label' => 'Activity Log (Owner)',    'url' => 'owner/logs.php',      'badge' => 'Read-Only'],
        ],
    ],
    [
        'title' => '5. Error & Pembatasan Akses',
        'tag'   => 'Custom Error & Time Control',
        'items' => [
            ['label' => 'Error 403 Forbidden',     'url' => 'error/403.php?role=kasir&target=/admin/users.php', 'badge' => '403'],
            ['label' => 'Error 404 Not Found',     'url' => 'error/404.php',                                    'badge' => '404'],
            ['label' => 'Pembatasan Jam Kerja',    'url' => 'error/jam_kerja.php',                              'badge' => '07–21 WIB'],
        ],
    ],
];

// Flatten list untuk navigasi Prev / Next
$flatPages = [];
foreach ($groups as $g) {
    foreach ($g['items'] as $it) {
        $flatPages[] = $it;
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="h-screen flex flex-col overflow-hidden bg-[#F4F6F8]">

    <!-- Top Control Bar -->
    <header class="shrink-0 h-16 bg-white border-b border-gray-200 px-4 sm:px-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-[#111111] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M7.5 13.5c1.5-2 3-2 4.5 0s3 2 4.5 0"/>
                    <circle cx="15" cy="8.5" r="1" fill="currentColor" stroke="none"/>
                </svg>
            </div>
            <div class="truncate">
                <h1 class="text-sm font-bold text-[#111111] leading-tight truncate">Wish Wash Wosh — Semua Halaman UI</h1>
                <p class="text-[11px] text-gray-500 truncate">
                    Menampilkan: <span id="currentPageLabel" class="font-semibold text-[#111111]">Login (Normal)</span>
                    (<span id="currentPageUrl" class="font-mono-data text-gray-600">index.php</span>)
                </p>
            </div>
        </div>

        <!-- Viewport & Navigasi Cepat -->
        <div class="flex items-center gap-2 shrink-0">
            <!-- Switcher Desktop / Mobile -->
            <div class="hidden md:flex items-center bg-[#F4F6F8] border border-gray-200 rounded-full p-1">
                <button type="button" onclick="setViewport('full', this)" class="vp-btn px-3 py-1 rounded-full text-xs font-semibold bg-[#111111] text-white">Desktop</button>
                <button type="button" onclick="setViewport('tablet', this)" class="vp-btn px-3 py-1 rounded-full text-xs font-semibold text-gray-600 hover:text-[#111111]">Tablet</button>
                <button type="button" onclick="setViewport('mobile', this)" class="vp-btn px-3 py-1 rounded-full text-xs font-semibold text-gray-600 hover:text-[#111111]">Mobile</button>
            </div>

            <!-- Prev / Next -->
            <div class="flex items-center gap-1">
                <button type="button" onclick="stepPage(-1)" title="Halaman Sebelumnya"
                        class="px-3 py-1.5 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-semibold text-[#111111] hover:bg-gray-200">
                    &larr; Prev
                </button>
                <button type="button" onclick="stepPage(1)" title="Halaman Berikutnya"
                        class="px-3 py-1.5 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-semibold text-[#111111] hover:bg-gray-200">
                    Next &rarr;
                </button>
            </div>

            <!-- Buka Tab Baru (Full Screen untuk Screenshot Bersih) -->
            <a id="openTabLink" href="index.php" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#9EF05B] text-[#111111] text-xs font-bold hover:bg-[#8CE046] transition-colors">
                <span>Tab Baru</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                    <polyline points="15 3 21 3 21 9"/>
                    <line x1="10" y1="14" x2="21" y2="3"/>
                </svg>
            </a>
        </div>
    </header>

    <!-- Body: Panel Daftar Halaman + Live Preview Iframe -->
    <div class="flex-1 flex overflow-hidden">

        <!-- Daftar Semua Halaman -->
        <aside class="w-72 shrink-0 bg-white border-r border-gray-200 overflow-y-auto p-4 space-y-5">
            <?php
            $globalIndex = 0;
            foreach ($groups as $g):
            ?>
                <div>
                    <div class="px-2 mb-2">
                        <p class="text-xs font-extrabold text-[#111111]"><?= htmlspecialchars($g['title']) ?></p>
                        <p class="text-[10px] font-medium text-gray-400"><?= htmlspecialchars($g['tag']) ?></p>
                    </div>
                    <div class="space-y-1">
                        <?php foreach ($g['items'] as $item): ?>
                            <button type="button"
                                    data-index="<?= $globalIndex ?>"
                                    onclick="selectPage(<?= $globalIndex ?>)"
                                    class="page-item w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs font-medium transition-colors <?= $globalIndex === 0 ? 'bg-[#9EF05B] text-[#111111] font-bold' : 'text-gray-700 hover:bg-[#F4F6F8]' ?>">
                                <span class="truncate"><?= htmlspecialchars($item['label']) ?></span>
                                <span class="font-mono-data text-[10px] px-2 py-0.5 rounded-full bg-black/5 text-gray-700 shrink-0">
                                    <?= htmlspecialchars($item['badge']) ?>
                                </span>
                            </button>
                        <?php
                            $globalIndex++;
                        endforeach;
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </aside>

        <!-- Area Live Preview -->
        <main class="flex-1 overflow-auto p-4 flex justify-center items-stretch bg-[#E9EDF2]">
            <div id="frameWrapper" class="w-full h-full bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden transition-all duration-200">
                <iframe id="previewFrame" src="index.php" class="w-full h-full border-0" title="Live UI Preview"></iframe>
            </div>
        </main>
    </div>
</div>

<script>
    const pages = <?= json_encode($flatPages) ?>;
    let currentIndex = 0;

    function selectPage(idx) {
        currentIndex = idx;
        const p = pages[idx];

        document.getElementById('previewFrame').src = p.url;
        document.getElementById('currentPageLabel').textContent = p.label;
        document.getElementById('currentPageUrl').textContent = p.url;
        document.getElementById('openTabLink').href = p.url;

        document.querySelectorAll('.page-item').forEach((btn, i) => {
            if (i === idx) {
                btn.className = 'page-item w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs transition-colors bg-[#9EF05B] text-[#111111] font-bold';
            } else {
                btn.className = 'page-item w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs font-medium transition-colors text-gray-700 hover:bg-[#F4F6F8]';
            }
        });
    }

    function stepPage(delta) {
        let next = currentIndex + delta;
        if (next < 0) next = pages.length - 1;
        if (next >= pages.length) next = 0;
        selectPage(next);
    }

    function setViewport(mode, btnEl) {
        const wrapper = document.getElementById('frameWrapper');
        document.querySelectorAll('.vp-btn').forEach(b => {
            b.className = 'vp-btn px-3 py-1 rounded-full text-xs font-semibold text-gray-600 hover:text-[#111111]';
        });
        btnEl.className = 'vp-btn px-3 py-1 rounded-full text-xs font-semibold bg-[#111111] text-white';

        if (mode === 'full') {
            wrapper.style.maxWidth = '100%';
        } else if (mode === 'tablet') {
            wrapper.style.maxWidth = '820px';
        } else if (mode === 'mobile') {
            wrapper.style.maxWidth = '390px';
        }
    }
</script>
</body>
</html>
