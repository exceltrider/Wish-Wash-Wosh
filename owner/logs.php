<?php
// Owner - Activity Log (Read-Only Audit Trail) - Wish Wash Wosh
$pageTitle  = 'Activity Log';
$role       = 'owner';
$activeMenu = 'logs';
$basePath   = '../';

$ownerLogs = [
    ['waktu' => '2026-12-07 20:48:11', 'user' => 'kasir',   'role' => 'Kasir', 'aksi' => 'SECURITY', 'ip' => '127.0.0.1', 'desc' => 'Percobaan akses ilegal ke /admin/users.php ditolak otomatis (403 Forbidden).'],
    ['waktu' => '2026-12-07 20:32:04', 'user' => 'admin',   'role' => 'Admin', 'aksi' => 'CRUD',     'ip' => '127.0.0.1', 'desc' => 'Menonaktifkan akun @kasir_lama untuk pencabutan hak akses.'],
    ['waktu' => '2026-12-07 19:55:29', 'user' => 'kasir',   'role' => 'Kasir', 'aksi' => 'CRUD',     'ip' => '127.0.0.1', 'desc' => 'Input transaksi WWW-20261207-006 senilai Rp 49.000 (Lunas).'],
    ['waktu' => '2026-12-07 18:40:15', 'user' => 'owner',   'role' => 'Owner', 'aksi' => 'LOGIN',    'ip' => '127.0.0.1', 'desc' => 'Owner masuk ke portal monitoring dalam mode Read-Only.'],
    ['waktu' => '2026-12-07 17:10:03', 'user' => 'kasir',   'role' => 'Kasir', 'aksi' => 'SECURITY', 'ip' => '127.0.0.1', 'desc' => 'Validasi menolak perubahan status "Diambil" pada nota Belum Lunas (WWW-20261207-003).'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#111111] text-white text-[11px] font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-[#9EF05B]"></span>
                Audit Log &middot; Read-Only
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Activity Log Sistem</h1>
            <p class="mt-1 text-sm text-gray-500">Pemantauan akuntabilitas operasional dan peringatan keamanan secara transparan.</p>
        </div>
    </section>

    <section class="bento-card p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">Timestamp</th>
                        <th class="pb-3 pr-4">Pengguna</th>
                        <th class="pb-3 pr-4">Kategori</th>
                        <th class="pb-3 pr-4">IP</th>
                        <th class="pb-3">Deskripsi Kejadian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($ownerLogs as $log):
                        $cls = [
                            'SECURITY' => 'bg-red-50 text-red-700',
                            'CRUD'     => 'bg-[#ECFCCB] text-[#3F6212]',
                            'LOGIN'    => 'bg-[#FEF08A] text-[#854D0E]',
                        ][$log['aksi']];
                    ?>
                        <tr class="hover:bg-[#F4F6F8]/60 transition-colors">
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-500 whitespace-nowrap"><?= htmlspecialchars($log['waktu']) ?></td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <span class="font-semibold text-[#111111]">@<?= htmlspecialchars($log['user']) ?></span>
                                <span class="text-xs text-gray-400 ml-1">(<?= htmlspecialchars($log['role']) ?>)</span>
                            </td>
                            <td class="py-3.5 pr-4"><span class="font-mono-data text-[11px] font-semibold px-2.5 py-1 rounded-full <?= $cls ?>"><?= htmlspecialchars($log['aksi']) ?></span></td>
                            <td class="py-3.5 pr-4 font-mono-data text-xs text-gray-600"><?= htmlspecialchars($log['ip']) ?></td>
                            <td class="py-3.5 text-xs text-gray-600"><?= htmlspecialchars($log['desc']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
