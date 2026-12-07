<?php
/**
 * Konfigurasi Koneksi Database MySQLi - Wish Wash Wosh
 * Bagian Backend (Novri)
 *
 * CATATAN KEAMANAN (Auditing & SQL Injection Protection):
 * Seluruh operasi query di aplikasi ini wajib menggunakan MySQLi Prepared Statements
 * ($conn->prepare() + bind_param()) agar nilai input user dipisahkan dari struktur SQL.
 */

if (!defined('APP_ACCESS')) {
    die('Akses langsung ke file sistem tidak diizinkan!');
}

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'wish_wash_wosh_db';
$DB_PORT = 3306;

// Nonaktifkan report mentah ke layar agar detail kredensial/struktur server tidak bocor
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_errno) {
    http_response_code(500);
    error_log('[Wish Wash Wosh DB Error] ' . $conn->connect_error);
    die('Gagal terhubung ke database sistem. Pastikan layanan MySQL aktif dan database wish_wash_wosh_db sudah di-import.');
}

// Gunakan utf8mb4 agar mendukung karakter penuh & mencegah celah encoding
if (!$conn->set_charset('utf8mb4')) {
    error_log('[Wish Wash Wosh Charset Error] ' . $conn->error);
}
