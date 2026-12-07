<?php
/**
 * Guard Akses Langsung File Sistem (Direct File Access Protection)
 * Bagian Security (Maul) - Wish Wash Wosh
 *
 * CARA INTEGRASI (Untuk file di folder config/ dan includes/):
 * --------------------------------------------------------------------------
 * 1. Pada setiap halaman utama / endpoint yang boleh diakses browser
 *    (contoh: index.php, proses_login.php, admin/dashboard.php, proses/user_aksi.php),
 *    tambahkan baris berikut di PALING ATAS file sebelum require/include:
 *
 *        define('APP_ACCESS', true);
 *
 * 2. Pada setiap file internal di folder config/ dan includes/
 *    (contoh: config/database.php, includes/auth_check.php, includes/logger.php),
 *    panggil guard ini di baris paling awal:
 *
 *        require_once __DIR__ . '/direct_access_guard.php';
 *
 *    atau tuliskan pengecekan langsung:
 *
 *        if (!defined('APP_ACCESS')) {
 *            http_response_code(403);
 *            die('Akses langsung ke file sistem tidak diizinkan!');
 *        }
 * --------------------------------------------------------------------------
 */

if (!defined('APP_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    die('Akses langsung ke file sistem tidak diizinkan!');
}
