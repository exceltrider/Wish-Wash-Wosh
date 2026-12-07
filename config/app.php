<?php
/**
 * Konfigurasi Global Aplikasi - Wish Wash Wosh
 * Bagian Backend (Novri)
 */

if (!defined('APP_ACCESS')) {
    die('Akses langsung ke file sistem tidak diizinkan!');
}

// Zona waktu resmi server (WIB) untuk logging & pembatasan jam kerja kasir
date_default_timezone_set('Asia/Jakarta');

// Identitas & Parameter Aplikasi
define('APP_NAME', 'Wish Wash Wosh');
define('APP_TIMEZONE', 'Asia/Jakarta');

// Access Control: Batas idle sebelum sesi terkunci otomatis (30 menit = 1800 detik)
define('IDLE_TIMEOUT_SECONDS', 1800);

// Access Control: Jam operasional khusus role Kasir (07:00 - 21:00 WIB)
define('KASIR_OPEN_HOUR', 7);
define('KASIR_CLOSE_HOUR', 21);

// Flag demo/pengembangan: ubah ke true saat presentasi di luar jam 07:00-21:00 WIB
// agar akun kasir tetap bisa diuji, atau biarkan false untuk mendemonstrasikan blokir jam kerja.
$DEV_BYPASS_HOURS = false;

// Lokasi file log teks untuk Accountability (Dual Logging)
define('SYSTEM_LOG_FILE', __DIR__ . '/../logs/system_log.txt');
