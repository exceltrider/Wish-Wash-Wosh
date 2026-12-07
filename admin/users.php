<?php
// Admin - Kelola Data User (Allowing, Limiting & Revoking Access UI) - Wish Wash Wosh
$pageTitle  = 'Data User';
$role       = 'admin';
$activeMenu = 'users';
$basePath   = '../';

$dummyUsers = [
    ['id' => 1, 'username' => 'admin',      'nama' => 'Excel Pratama',  'role' => 'admin', 'status' => 'Aktif',    'dibuat' => '2026-10-01'],
    ['id' => 2, 'username' => 'kasir',      'nama' => 'Rani Kusuma',    'role' => 'kasir', 'status' => 'Aktif',    'dibuat' => '2026-10-05'],
    ['id' => 3, 'username' => 'kasir_sore', 'nama' => 'Dimas Saputra',  'role' => 'kasir', 'status' => 'Aktif',    'dibuat' => '2026-11-12'],
    ['id' => 4, 'username' => 'owner',      'nama' => 'Budi Santoso',   'role' => 'owner', 'status' => 'Aktif',    'dibuat' => '2026-10-01'],
    ['id' => 5, 'username' => 'kasir_lama', 'nama' => 'Siti Nurhaliza', 'role' => 'kasir', 'status' => 'Nonaktif', 'dibuat' => '2026-09-14'],
    ['id' => 6, 'username' => 'admin_ops',  'nama' => 'Fajar Nugroho',  'role' => 'admin', 'status' => 'Aktif',    'dibuat' => '2026-11-28'],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header Halaman -->
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Access Control &middot; Manajemen Akun</span>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111111]">Data User</h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambah akun, atur role, atau nonaktifkan akun untuk mencabut akses seketika (<span class="font-medium text-[#111111]">Revoking Access</span>).
            </p>
        </div>
        <button type="button" onclick="openUserModal()"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800 transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#9EF05B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Tambah User Baru</span>
        </button>
    </section>

    <!-- Toast Feedback -->
    <div id="userToast" class="hidden flex items-center justify-between gap-3 px-5 py-3.5 rounded-2xl bg-[#ECFCCB] border border-[#BEF264] text-[#365314] text-sm font-medium">
        <span id="userToastMsg">Status pengguna berhasil diperbarui.</span>
        <button type="button" onclick="this.parentElement.classList.add('hidden')" class="text-xs font-bold underline">Tutup</button>
    </div>

    <!-- Bento Filter & Tabel User -->
    <section class="bento-card p-6">
        <!-- Toolbar Filter -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-gray-100">
            <div class="flex flex-wrap items-center gap-2" id="roleFilters">
                <button type="button" data-role="all" onclick="filterUsers('all', this)"
                        class="role-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#111111] text-white transition-colors">
                    Semua (6)
                </button>
                <button type="button" data-role="admin" onclick="filterUsers('admin', this)"
                        class="role-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200 transition-colors">
                    Admin
                </button>
                <button type="button" data-role="kasir" onclick="filterUsers('kasir', this)"
                        class="role-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200 transition-colors">
                    Kasir
                </button>
                <button type="button" data-role="owner" onclick="filterUsers('owner', this)"
                        class="role-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200 transition-colors">
                    Owner
                </button>
            </div>

            <div class="relative w-full sm:w-64">
                <input id="searchUser" type="text" oninput="applyUserSearch()"
                       placeholder="Cari nama atau username..."
                       class="w-full pl-9 pr-4 py-2 rounded-full bg-[#F4F6F8] border border-gray-200 text-xs font-medium text-[#111111] placeholder:text-gray-400 focus:bg-white focus:border-[#111111] focus:outline-none">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>
        </div>

        <!-- Tabel Data User -->
        <div class="overflow-x-auto mt-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">Pengguna</th>
                        <th class="pb-3 pr-4">Username</th>
                        <th class="pb-3 pr-4">Role</th>
                        <th class="pb-3 pr-4">Status Akses</th>
                        <th class="pb-3 pr-4">Terdaftar</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="userTableBody" class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($dummyUsers as $u):
                        $roleBadge = [
                            'admin' => 'bg-[#ECFCCB] text-[#3F6212]',
                            'kasir' => 'bg-[#FEF08A] text-[#854D0E]',
                            'owner' => 'bg-[#111111] text-white',
                        ][$u['role']];
                        $isAktif = ($u['status'] === 'Aktif');
                    ?>
                        <tr class="user-row hover:bg-[#F4F6F8]/60 transition-colors"
                            data-role="<?= htmlspecialchars($u['role']) ?>"
                            data-search="<?= htmlspecialchars(strtolower($u['nama'] . ' ' . $u['username'])) ?>">
                            <td class="py-4 pr-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-xs font-bold text-[#111111] flex items-center justify-center shrink-0">
                                        <?= htmlspecialchars(strtoupper(substr($u['nama'], 0, 2))) ?>
                                    </div>
                                    <span class="font-semibold text-[#111111]"><?= htmlspecialchars($u['nama']) ?></span>
                                </div>
                            </td>
                            <td class="py-4 pr-4 font-mono-data text-xs text-gray-600">@<?= htmlspecialchars($u['username']) ?></td>
                            <td class="py-4 pr-4">
                                <span class="text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full <?= $roleBadge ?>">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="status-badge inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full <?= $isAktif ? 'bg-[#ECFCCB] text-[#3F6212]' : 'bg-red-50 text-red-700' ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $isAktif ? 'bg-[#65A30D]' : 'bg-red-500' ?>"></span>
                                    <span class="status-text"><?= htmlspecialchars($u['status']) ?></span>
                                </span>
                            </td>
                            <td class="py-4 pr-4 font-mono-data text-xs text-gray-500"><?= htmlspecialchars($u['dibuat']) ?></td>
                            <td class="py-4 text-right whitespace-nowrap space-x-1.5">
                                <button type="button" onclick="openEditToast('<?= htmlspecialchars($u['nama']) ?>')"
                                        class="px-3 py-1.5 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-700 hover:bg-gray-200 transition-colors">
                                    Edit
                                </button>
                                <button type="button" onclick="toggleUserStatus(this, '<?= htmlspecialchars($u['username']) ?>')"
                                        class="toggle-btn px-3 py-1.5 rounded-full text-xs font-semibold transition-colors <?= $isAktif ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-[#ECFCCB] text-[#3F6212] hover:bg-[#D9F99D]' ?>">
                                    <?= $isAktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal Tambah User Baru -->
<div id="userModal" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md bento-card p-7 bg-white shadow-xl">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-[#111111]">Tambah User Baru</h2>
                <p class="text-xs text-gray-500">Buat kredensial akses untuk staf Wish Wash Wosh.</p>
            </div>
            <button type="button" onclick="closeUserModal()" class="w-8 h-8 rounded-full bg-[#F4F6F8] text-gray-500 hover:text-[#111111] flex items-center justify-center">&times;</button>
        </div>

        <form id="addUserForm" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap</label>
                <input id="newNama" type="text" required placeholder="Contoh: Nadia Putri"
                       class="w-full px-4 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Username</label>
                    <input id="newUsername" type="text" required placeholder="nadia_kasir"
                           class="w-full px-4 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm font-mono-data focus:bg-white focus:border-[#111111] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Role</label>
                    <select id="newRole" class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password Awal</label>
                <input id="newPass" type="password" required placeholder="Minimal 6 karakter"
                       class="w-full px-4 py-2.5 rounded-2xl bg-[#F4F6F8] border border-gray-200 text-sm focus:bg-white focus:border-[#111111] focus:outline-none">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeUserModal()" class="px-4 py-2.5 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-600 hover:bg-gray-200">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#111111] text-white text-xs font-semibold hover:bg-gray-800">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let activeRoleFilter = 'all';

    function showToast(msg) {
        const box = document.getElementById('userToast');
        document.getElementById('userToastMsg').textContent = msg;
        box.classList.remove('hidden');
    }

    function openEditToast(nama) {
        showToast(`Mode preview UI: Membuka form edit untuk pengguna "${nama}".`);
    }

    function filterUsers(role, btnEl) {
        activeRoleFilter = role;
        document.querySelectorAll('.role-tab').forEach(btn => {
            btn.className = 'role-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F4F6F8] text-gray-600 hover:bg-gray-200 transition-colors';
        });
        btnEl.className = 'role-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#111111] text-white transition-colors';
        applyUserSearch();
    }

    function applyUserSearch() {
        const q = document.getElementById('searchUser').value.trim().toLowerCase();
        document.querySelectorAll('.user-row').forEach(row => {
            const matchRole = (activeRoleFilter === 'all' || row.dataset.role === activeRoleFilter);
            const matchText = row.dataset.search.includes(q);
            row.style.display = (matchRole && matchText) ? '' : 'none';
        });
    }

    function toggleUserStatus(btn, username) {
        const row = btn.closest('tr');
        const badge = row.querySelector('.status-badge');
        const dot = badge.querySelector('span:first-child');
        const text = badge.querySelector('.status-text');
        const currentlyActive = text.textContent.trim() === 'Aktif';

        if (currentlyActive) {
            text.textContent = 'Nonaktif';
            badge.className = 'status-badge inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-red-50 text-red-700';
            dot.className = 'w-1.5 h-1.5 rounded-full bg-red-500';
            btn.textContent = 'Aktifkan';
            btn.className = 'toggle-btn px-3 py-1.5 rounded-full text-xs font-semibold transition-colors bg-[#ECFCCB] text-[#3F6212] hover:bg-[#D9F99D]';
            showToast(`Revoking Access: Akun @${username} dinonaktifkan. User tidak dapat login.`);
        } else {
            text.textContent = 'Aktif';
            badge.className = 'status-badge inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212]';
            dot.className = 'w-1.5 h-1.5 rounded-full bg-[#65A30D]';
            btn.textContent = 'Nonaktifkan';
            btn.className = 'toggle-btn px-3 py-1.5 rounded-full text-xs font-semibold transition-colors bg-red-50 text-red-700 hover:bg-red-100';
            showToast(`Allowing Access: Akun @${username} diaktifkan kembali.`);
        }
    }

    function openUserModal() { document.getElementById('userModal').classList.remove('hidden'); }
    function closeUserModal() { document.getElementById('userModal').classList.add('hidden'); }

    document.getElementById('addUserForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const nama = document.getElementById('newNama').value.trim();
        const user = document.getElementById('newUsername').value.trim().toLowerCase();
        const role = document.getElementById('newRole').value;
        const badgeMap = {
            admin: 'bg-[#ECFCCB] text-[#3F6212]',
            kasir: 'bg-[#FEF08A] text-[#854D0E]',
            owner: 'bg-[#111111] text-white'
        };
        const initials = nama.substring(0, 2).toUpperCase();

        const tr = document.createElement('tr');
        tr.className = 'user-row hover:bg-[#F4F6F8]/60 transition-colors';
        tr.dataset.role = role;
        tr.dataset.search = (nama + ' ' + user).toLowerCase();
        tr.innerHTML = `
            <td class="py-4 pr-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-[#ECFCCB] text-xs font-bold text-[#111111] flex items-center justify-center shrink-0">${initials}</div>
                    <span class="font-semibold text-[#111111]">${nama}</span>
                </div>
            </td>
            <td class="py-4 pr-4 font-mono-data text-xs text-gray-600">@${user}</td>
            <td class="py-4 pr-4"><span class="text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full ${badgeMap[role]}">${role}</span></td>
            <td class="py-4 pr-4">
                <span class="status-badge inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-[#ECFCCB] text-[#3F6212]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#65A30D]"></span>
                    <span class="status-text">Aktif</span>
                </span>
            </td>
            <td class="py-4 pr-4 font-mono-data text-xs text-gray-500">2026-12-07</td>
            <td class="py-4 text-right whitespace-nowrap space-x-1.5">
                <button type="button" onclick="openEditToast('${nama}')" class="px-3 py-1.5 rounded-full bg-[#F4F6F8] text-xs font-semibold text-gray-700 hover:bg-gray-200 transition-colors">Edit</button>
                <button type="button" onclick="toggleUserStatus(this, '${user}')" class="toggle-btn px-3 py-1.5 rounded-full text-xs font-semibold transition-colors bg-red-50 text-red-700 hover:bg-red-100">Nonaktifkan</button>
            </td>
        `;
        document.getElementById('userTableBody').prepend(tr);
        this.reset();
        closeUserModal();
        showToast(`User baru @${user} (${role}) ditambahkan ke tampilan tabel.`);
    });
</script>
</body>
</html>
