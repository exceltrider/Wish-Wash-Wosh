-- ============================================================================
-- Database: wish_wash_wosh_db
-- Sistem Manajemen Laundry "Wish Wash Wosh" (Konsep Keamanan A5)
-- Bagian Backend & Database (Novri)
--
-- Akun Demo Default (Password di-hash dengan BCRYPT $2y$10$ yang valid untuk
-- password_verify() di PHP 8+):
--   1. admin      / admin123   (Role: admin, Status: aktif)
--   2. kasir      / kasir123   (Role: kasir, Status: aktif)
--   3. owner      / owner123   (Role: owner, Status: aktif)
--   4. kasir_lama / kasir123   (Role: kasir, Status: nonaktif - uji Revoking Access)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `wish_wash_wosh_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `wish_wash_wosh_db`;

-- Matikan sementara pemeriksaan FK saat reset tabel
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `transaksi`;
DROP TABLE IF EXISTS `layanan`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- 1. TABEL `users`
-- ============================================================================
CREATE TABLE `users` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'kasir', 'owner') NOT NULL,
    `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`),
    KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. TABEL `layanan`
-- ============================================================================
CREATE TABLE `layanan` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `kode_layanan` VARCHAR(20) NOT NULL,
    `nama_paket` VARCHAR(100) NOT NULL,
    `satuan` ENUM('Kg', 'Pcs') NOT NULL,
    `harga` DECIMAL(12,2) NOT NULL,
    `estimasi_hari` INT NOT NULL DEFAULT 2,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_layanan_kode` (`kode_layanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. TABEL `transaksi`
-- ============================================================================
CREATE TABLE `transaksi` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `no_nota` VARCHAR(30) NOT NULL,
    `nama_pelanggan` VARCHAR(100) NOT NULL,
    `no_hp` VARCHAR(25) NOT NULL,
    `id_layanan` INT NOT NULL,
    `berat_qty` DECIMAL(8,2) NOT NULL,
    `total_harga` DECIMAL(12,2) NOT NULL,
    `status_cucian` ENUM('Antrian', 'Dicuci', 'Selesai', 'Diambil') NOT NULL DEFAULT 'Antrian',
    `status_bayar` ENUM('Belum Lunas', 'Lunas') NOT NULL DEFAULT 'Belum Lunas',
    `id_kasir` INT NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_transaksi_no_nota` (`no_nota`),
    KEY `idx_transaksi_layanan` (`id_layanan`),
    KEY `idx_transaksi_kasir` (`id_kasir`),
    KEY `idx_transaksi_created_status` (`created_at`, `status_cucian`, `status_bayar`),
    CONSTRAINT `fk_transaksi_layanan`
        FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `fk_transaksi_kasir`
        FOREIGN KEY (`id_kasir`) REFERENCES `users` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. TABEL `activity_logs`
-- ============================================================================
CREATE TABLE `activity_logs` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `id_user` INT NULL,
    `username` VARCHAR(50) NOT NULL,
    `role` VARCHAR(20) NOT NULL,
    `aksi` ENUM('LOGIN', 'LOGOUT', 'LOCK', 'CRUD', 'TRANSAKSI', 'SECURITY') NOT NULL,
    `deskripsi` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_logs_aksi_waktu` (`aksi`, `created_at`),
    KEY `idx_logs_user` (`id_user`, `username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATA DUMMY AWAL
-- ============================================================================

-- 1. Seed `users` (Hash BCRYPT $2y$10$ terverifikasi untuk PHP password_verify)
INSERT INTO `users` (`id`, `username`, `nama_lengkap`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'admin',      'Novri Admin',     '$2y$10$TzbVOUPrYU3RWUvyKh.wLeamS1oO0HIkVZdt08H13aQslESfEwf3y', 'admin', 'aktif',    '2026-10-01 08:00:00'),
(2, 'kasir',      'Rani Kusuma',     '$2y$10$TzbVQ0DxYVHRWUvyKh.wLenxV1Uhz0TlkwXNROD2sz/lciJAYYQkW', 'kasir', 'aktif',    '2026-10-05 08:30:00'),
(3, 'owner',      'Budi Santoso',    '$2y$10$TzbVR1bsXVHRWUvyKh.wLeCl5HoE90omy8DDmQJk1NEH43Dlhqhfq', 'owner', 'aktif',    '2026-10-01 08:15:00'),
(4, 'kasir_sore', 'Dimas Saputra',   '$2y$10$TzbVQ0DxYVHRWUvyKh.wLenxV1Uhz0TlkwXNROD2sz/lciJAYYQkW', 'kasir', 'aktif',    '2026-11-12 09:00:00'),
(5, 'kasir_lama', 'Siti Nurhaliza',  '$2y$10$TzbVQ0DxYVHRWUvyKh.wLenxV1Uhz0TlkwXNROD2sz/lciJAYYQkW', 'kasir', 'nonaktif', '2026-09-14 10:00:00');

-- 2. Seed `layanan`
INSERT INTO `layanan` (`id`, `kode_layanan`, `nama_paket`, `satuan`, `harga`, `estimasi_hari`) VALUES
(1, 'LYN-001', 'Cuci Komplit Reguler',   'Kg',  7000.00,  2),
(2, 'LYN-002', 'Cuci Express 6 Jam',     'Kg',  14000.00, 1),
(3, 'LYN-003', 'Cuci Kering Lipat',      'Kg',  5500.00,  2),
(4, 'LYN-004', 'Setrika Uap Saja',       'Kg',  4500.00,  1),
(5, 'LYN-005', 'Bed Cover Besar',        'Pcs', 28000.00, 3),
(6, 'LYN-006', 'Dry Clean Jas / Kebaya', 'Pcs', 35000.00, 3);

-- 3. Seed `transaksi`
INSERT INTO `transaksi` (`id`, `no_nota`, `nama_pelanggan`, `no_hp`, `id_layanan`, `berat_qty`, `total_harga`, `status_cucian`, `status_bayar`, `id_kasir`, `created_at`) VALUES
(1, 'WWW-20261204-001', 'Intan Permata',  '0812-7700-1122', 1, 5.50, 38500.00, 'Diambil', 'Lunas',       4, '2026-12-04 10:15:00'),
(2, 'WWW-20261205-001', 'Doni Prasetyo',  '0813-4421-9088', 5, 3.00, 84000.00, 'Diambil', 'Lunas',       2, '2026-12-05 14:20:00'),
(3, 'WWW-20261206-001', 'Maya Sari',      '0856-1190-3344', 2, 4.00, 56000.00, 'Diambil', 'Lunas',       4, '2026-12-06 09:30:00'),
(4, 'WWW-20261207-001', 'Nadia Kusuma',   '0812-3409-1120', 1, 4.50, 31500.00, 'Diambil', 'Lunas',       2, '2026-12-07 08:15:00'),
(5, 'WWW-20261207-002', 'Reza Mahendra',  '0856-9122-4401', 2, 3.00, 42000.00, 'Selesai', 'Lunas',       2, '2026-12-07 09:40:00'),
(6, 'WWW-20261207-003', 'Salsa Putri',    '0813-7780-9034', 5, 2.00, 56000.00, 'Selesai', 'Belum Lunas', 2, '2026-12-07 11:05:00'),
(7, 'WWW-20261207-004', 'Bagas Pratama',  '0821-5501-8821', 1, 6.00, 42000.00, 'Dicuci',  'Belum Lunas', 4, '2026-12-07 13:22:00'),
(8, 'WWW-20261207-005', 'Clara Wijaya',   '0878-2219-6700', 6, 1.00, 35000.00, 'Antrian', 'Lunas',       2, '2026-12-07 15:10:00');

-- 4. Seed `activity_logs`
INSERT INTO `activity_logs` (`id_user`, `username`, `role`, `aksi`, `deskripsi`, `ip_address`, `created_at`) VALUES
(1, 'admin', 'admin', 'LOGIN',     'Login berhasil ke dashboard Admin Wish Wash Wosh.', '127.0.0.1', '2026-12-07 08:00:12'),
(2, 'kasir', 'kasir', 'LOGIN',     'Login berhasil ke meja operasional Kasir (jam kerja valid).', '127.0.0.1', '2026-12-07 08:05:44'),
(2, 'kasir', 'kasir', 'TRANSAKSI', 'Input transaksi baru WWW-20261207-001 atas nama Nadia Kusuma (Rp 31.500).', '127.0.0.1', '2026-12-07 08:15:02'),
(1, 'admin', 'admin', 'CRUD',      'Mengubah status akun kasir_lama menjadi nonaktif (Revoking Access).', '127.0.0.1', '2026-12-07 10:12:30'),
(2, 'kasir', 'kasir', 'SECURITY',  'Percobaan mengubah status WWW-20261207-003 menjadi Diambil ditolak karena status bayar Belum Lunas.', '127.0.0.1', '2026-12-07 14:25:19'),
(2, 'kasir', 'kasir', 'SECURITY',  'Authorization ditolak (403): Role kasir mencoba mengakses /admin/users.php.', '127.0.0.1', '2026-12-07 16:40:05'),
(3, 'owner', 'owner', 'LOGIN',     'Login berhasil ke dashboard monitoring Owner (Read-Only).', '127.0.0.1', '2026-12-07 18:30:00');
