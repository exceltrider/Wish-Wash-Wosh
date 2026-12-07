<?php
// Komponen Top Navigation Bar Dinamis per Role - Wish Wash Wosh (Frontend Only)
// Variabel yang diharapkan: $role ('admin'|'kasir'|'owner'), $activeMenu, $basePath ('../' atau '')
$role       = isset($role) ? strtolower($role) : 'admin';
$activeMenu = isset($activeMenu) ? $activeMenu : 'dashboard';
$basePath   = isset($basePath) ? $basePath : '../';

// Konfigurasi profil dummy & menu per role (Authorization UI)
$roleProfiles = [
    'admin' => [
        'label'    => 'Admin',
        'name'     => 'Excel Pratama',
        'initials' => 'EP',
        'badgeBg'  => 'bg-[#ECFCCB] text-[#3F6212] border-[#D9F99D]',
        'home'     => $basePath . 'admin/dashboard.php',
        'menus'    => [
            ['id' => 'dashboard', 'label' => 'Dashboard',     'href' => $basePath . 'admin/dashboard.php'],
            ['id' => 'users',     'label' => 'Data User',     'href' => $basePath . 'admin/users.php'],
            ['id' => 'layanan',   'label' => 'Paket Layanan', 'href' => $basePath . 'admin/layanan.php'],
            ['id' => 'logs',      'label' => 'Activity Log',  'href' => $basePath . 'admin/logs.php'],
        ],
    ],
    'kasir' => [
        'label'    => 'Kasir',
        'name'     => 'Rani Kusuma',
        'initials' => 'RK',
        'badgeBg'  => 'bg-[#FEF08A] text-[#854D0E] border-[#FDE047]',
        'home'     => $basePath . 'kasir/dashboard.php',
        'menus'    => [
            ['id' => 'dashboard',  'label' => 'Dashboard',      'href' => $basePath . 'kasir/dashboard.php'],
            ['id' => 'transaksi',  'label' => 'Transaksi Baru', 'href' => $basePath . 'kasir/transaksi_baru.php'],
            ['id' => 'daftar',     'label' => 'Daftar Cucian',  'href' => $basePath . 'kasir/daftar_transaksi.php'],
        ],
    ],
    'owner' => [
        'label'    => 'Owner',
        'name'     => 'Budi Santoso',
        'initials' => 'BS',
        'badgeBg'  => 'bg-[#111111] text-white border-[#111111]',
        'home'     => $basePath . 'owner/dashboard.php',
        'menus'    => [
            ['id' => 'dashboard', 'label' => 'Overview Omzet',    'href' => $basePath . 'owner/dashboard.php'],
            ['id' => 'laporan',   'label' => 'Laporan Transaksi', 'href' => $basePath . 'owner/laporan.php'],
            ['id' => 'logs',      'label' => 'Activity Log',      'href' => $basePath . 'owner/logs.php'],
        ],
    ],
];

$currentProfile = isset($roleProfiles[$role]) ? $roleProfiles[$role] : $roleProfiles['admin'];
$currentScript  = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
$returnTarget   = $role . '/' . $currentScript;
?>

<header class="sticky top-0 z-40 no-print bg-[#F4F6F8]/85 backdrop-blur-md border-b border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-20 flex items-center justify-between gap-4">

            <!-- Kiri: Brand Identity -->
            <a href="<?= htmlspecialchars($currentProfile['home']) ?>" class="flex items-center gap-3 group shrink-0">
                <div class="w-10 h-10 rounded-2xl bg-[#111111] flex items-center justify-center shadow-sm group-hover:scale-[1.03] transition-transform">
                    <!-- Minimalist Laundry Ripple / Bubble Mark -->
                    <svg class="w-5 h-5 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M7.5 13.5c1.5-2 3-2 4.5 0s3 2 4.5 0"/>
                        <circle cx="15" cy="8.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-[15px] font-bold tracking-tight text-[#111111]">Wish Wash Wosh</span>
                    <span class="block text-[11px] font-medium text-gray-500">Laundry Management</span>
                </div>
            </a>

            <!-- Tengah: Minimalist Pill Navigation (Desktop) -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center bg-white border border-gray-200/90 rounded-full p-1.5 shadow-bento">
                <?php foreach ($currentProfile['menus'] as $item): ?>
                    <?php $isActive = ($activeMenu === $item['id']); ?>
                    <a href="<?= htmlspecialchars($item['href']) ?>"
                       class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-150 <?= $isActive
                           ? 'bg-[#9EF05B] text-[#111111] font-semibold shadow-xs'
                           : 'text-gray-600 hover:text-[#111111] hover:bg-gray-100/80' ?>">
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Kanan: Info Role Aktif, Lock & Logout -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <!-- Info User & Role Pill -->
                <div class="hidden sm:flex items-center gap-2.5 bg-white border border-gray-200/90 rounded-full pl-1.5 pr-3.5 py-1.5">
                    <div class="w-7 h-7 rounded-full bg-[#111111] text-white text-xs font-semibold flex items-center justify-center">
                        <?= htmlspecialchars($currentProfile['initials']) ?>
                    </div>
                    <div class="leading-none">
                        <p class="text-xs font-semibold text-[#111111]"><?= htmlspecialchars($currentProfile['name']) ?></p>
                        <span class="inline-block mt-0.5 text-[10px] font-semibold uppercase tracking-wider px-1.5 py-0.5 rounded-full border <?= $currentProfile['badgeBg'] ?>">
                            <?= htmlspecialchars($currentProfile['label']) ?>
                        </span>
                    </div>
                </div>

                <!-- Tombol Lock (Access Control) -->
                <a href="<?= htmlspecialchars($basePath . 'lockscreen.php?role=' . urlencode($role) . '&return=' . urlencode($returnTarget)) ?>"
                   title="Kunci Layar (Lock Screen)"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold text-[#111111] hover:bg-[#FEF08A] hover:border-[#FACC15] transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span>Lock</span>
                </a>

                <!-- Tombol Logout -->
                <a href="<?= htmlspecialchars($basePath . 'index.php?status=logout') ?>"
                   title="Keluar dari Sesi"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#111111] text-xs font-semibold text-white hover:bg-gray-800 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span class="hidden sm:inline">Logout</span>
                </a>

                <!-- Tombol Menu Mobile -->
                <button type="button" id="mobileNavBtn" aria-label="Buka Menu"
                        class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-white border border-gray-200 text-[#111111]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="4" y1="7" x2="20" y2="7"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="17" x2="20" y2="17"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Pill Menu Dropdown -->
        <div id="mobileNavMenu" class="hidden md:hidden pb-4">
            <div class="bg-white border border-gray-200 rounded-2xl p-2 flex flex-wrap gap-1.5">
                <?php foreach ($currentProfile['menus'] as $item): ?>
                    <?php $isActive = ($activeMenu === $item['id']); ?>
                    <a href="<?= htmlspecialchars($item['href']) ?>"
                       class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors <?= $isActive
                           ? 'bg-[#9EF05B] text-[#111111]'
                           : 'text-gray-600 hover:bg-gray-100' ?>">
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const btn = document.getElementById('mobileNavBtn');
        const menu = document.getElementById('mobileNavMenu');
        if (btn && menu) {
            btn.addEventListener('click', () => menu.classList.toggle('hidden'));
        }
    })();
</script>
