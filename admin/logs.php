<?php
// Admin - Activity Log (Accountability UI) - Wish Wash Wosh (Frontend Only)
$pageTitle  = 'Activity Log';
$role       = 'admin';
$activeMenu = 'logs';
$basePath   = '../';

$dummyLogs = [
    ['waktu' => '2026-12-07 20:48:11', 'user' => 'kasir',      'role' => 'Kasir', 'aksi' => 'SECURITY', 'ip' => '127.0.0.1', 'desc' => 'Percobaan akses ilegal ke /admin/users.php ditolak (HTTP 403 Forbidden).'],
    ['waktu' => '2026-12-07 20:32:04', 'user' => 'admin',      'role' => 'Admin', 'aksi' => 'CRUD',     'ip' => '127.0.0.1', 'desc' => 'Mengubah status user @kasir_lama menjadi Nonaktif (Revoking Access).'],
    ['waktu' => '2026-12-07 20:10:42', 'user' => 'unknown',    'role' => 'Guest', 'aksi' => 'SECURITY', 'ip' => '127.0.0.1', 'desc' => 'Gagal login 3/3 berturut-turut untuk akun kasir — diarahkan ke blokir.php (30 dtk).'],
    ['waktu' => '2026-12-07 19:55:29', 'user' => 'kasir',      'role' => 'Kasir', 'aksi' => 'CRUD',     'ip' => '127.0.0.1', 'desc' => 'Membuat transaksi baru WWW-20261207-006 atas nama Aulia Rahman (Rp 49.000).'],
    ['waktu' => '2026-12-07 19:12:08', 'user' => 'admin',      'role' => 'Admin', 'aksi' => 'LOGIN',    'ip' => '127.0.0.1', 'desc' => 'Login berhasil & membuka sesi layar dari lockscreen.'],
    ['waktu' => '2026-12-07 18:40:15', 'user' => 'owner',      'role' => 'Owner', 'aksi' => 'LOGIN',    'ip' => '127.0.0.1', 'desc' => 'Login berhasil ke dashboard monitoring omzet (Read-Only).'],
    ['waktu' => '2026-12-07 17:22:50', 'user' => 'kasir',      'role' => 'Kasir', 'aksi' => 'CRUD',     'ip' => '127.0.0.1', 'desc' => 'Memperbarui status cucian WWW-20261207-003 menjadi Selesai & Lunas.'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Accountability &amp; Audit Trail</span>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Activity Log</h1>
            <p class="mt-1 text-sm text-gray-500">
                Tampilan jejak aktivitas pengguna (Login, CRUD, dan Event Keamanan) secara kronologis.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3.5 py-2 rounded-full bg-white border border-gray-200 font-mono-data text-xs font-semibold text-gray-600">
                Total: <?= count($dummyLogs) ?> entri
            </span>
        </div>
    </section>

    <section class="bento-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-gray-100">
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="filterLog('all', this)" class="log-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#111111] text-white">Semua</button>
                <button type="button" onclick="filterLog('SECURITY', this)" class="log-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">SECURITY</button>
                <button type="button" onclick="filterLog('CRUD', this)" class="log-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">CRUD</button>
                <button type="button" onclick="filterLog('LOGIN', this)" class="log-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200">LOGIN</button>
            </div>
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">Timestamp</th>
                        <th class="pb-3 pr-4">User</th>
                        <th class="pb-3 pr-4">Kategori</th>
                        <th class="pb-3 pr-4">IP Address</th>
                        <th class="pb-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($dummyLogs as $log):
                        $aksiClass = [
                            'SECURITY' => 'bg-red-50 text-red-700',
                            'CRUD'     => 'bg-[#ECFCCB] text-[#3F6212]',
                            'LOGIN'    => 'bg-[#FEF08A] text-[#854D0E]',
                        ][$log['aksi']];
                    ?>
                        <tr class="log-row hover:bg-[#F4F6F8]/60 transition-colors" data-aksi="<?= htmlspecialchars($log['aksi']) ?>">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap"><?= htmlspecialchars($log['waktu']) ?></td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <span class="font-semibold text-[#111111]">@<?= htmlspecialchars($log['user']) ?></span>
                                <span class="ml-1 text-[11px] text-gray-400">(<?= htmlspecialchars($log['role']) ?>)</span>
                            </td>
                            <td class="py-3.5 pr-4">
                                <span class="font-mono-data text-[11px] font-semibold px-2.5 py-1 rounded-full <?= $aksiClass ?>">
                                    <?= htmlspecialchars($log['aksi']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-600"><?= htmlspecialchars($log['ip']) ?></td>
                            <td class="py-3.5 text-xs text-gray-600"><?= htmlspecialchars($log['desc']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
    function filterLog(aksi, btnEl) {
        document.querySelectorAll('.log-tab').forEach(b => {
            b.className = 'log-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200';
        });
        btnEl.className = 'log-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#111111] text-white';

        document.querySelectorAll('.log-row').forEach(row => {
            row.style.display = (aksi === 'all' || row.dataset.aksi === aksi) ? '' : 'none';
        });
    }
</script>
</body>
</html>
