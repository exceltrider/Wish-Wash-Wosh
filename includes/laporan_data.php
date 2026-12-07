<?php
/**
 * Modul Query Rekap Dashboard & Laporan Transaksi (Prepared Statements)
 * Bagian Backend (Novri) - Wish Wash Wosh
 *
 * Digunakan oleh halaman Dashboard Admin/Kasir/Owner serta Laporan Transaksi Owner.
 */

if (!defined('APP_ACCESS')) {
    die('Akses langsung ke file sistem tidak diizinkan!');
}

/**
 * Mengambil metrik KPI ringkasan dashboard secara real-time dari database.
 *
 * @param mysqli $conn
 * @return array
 */
function ambil_ringkasan_dashboard(mysqli $conn): array
{
    $ringkasan = [
        'total_omzet_lunas'  => 0.0,
        'omzet_bulan_ini'    => 0.0,
        'omzet_hari_ini'     => 0.0,
        'total_transaksi'    => 0,
        'cucian_aktif'       => 0,
        'cucian_selesai'     => 0,
        'belum_lunas_count'  => 0,
        'rata_rata_harian'   => 0.0,
        'rekap_per_status'   => [
            'Antrian' => 0,
            'Dicuci'  => 0,
            'Selesai' => 0,
            'Diambil' => 0,
        ],
    ];

    // 1. Ringkasan agregat transaksi utama
    $sqlSummary = "SELECT
            COUNT(*) AS total_transaksi,
            COALESCE(SUM(CASE WHEN status_bayar = 'Lunas' THEN total_harga ELSE 0 END), 0) AS total_omzet_lunas,
            COALESCE(SUM(CASE WHEN status_bayar = 'Lunas' AND YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) THEN total_harga ELSE 0 END), 0) AS omzet_bulan_ini,
            COALESCE(SUM(CASE WHEN status_bayar = 'Lunas' AND DATE(created_at) = CURDATE() THEN total_harga ELSE 0 END), 0) AS omzet_hari_ini,
            SUM(CASE WHEN status_cucian IN ('Antrian', 'Dicuci') THEN 1 ELSE 0 END) AS cucian_aktif,
            SUM(CASE WHEN status_cucian IN ('Selesai', 'Diambil') THEN 1 ELSE 0 END) AS cucian_selesai,
            SUM(CASE WHEN status_bayar = 'Belum Lunas' THEN 1 ELSE 0 END) AS belum_lunas_count
        FROM transaksi";

    $stmt = $conn->prepare($sqlSummary);
    if ($stmt) {
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row) {
            $ringkasan['total_transaksi']   = (int)$row['total_transaksi'];
            $ringkasan['total_omzet_lunas'] = (float)$row['total_omzet_lunas'];
            $ringkasan['omzet_bulan_ini']   = (float)$row['omzet_bulan_ini'];
            $ringkasan['omzet_hari_ini']    = (float)$row['omzet_hari_ini'];
            $ringkasan['cucian_aktif']      = (int)$row['cucian_aktif'];
            $ringkasan['cucian_selesai']    = (int)$row['cucian_selesai'];
            $ringkasan['belum_lunas_count'] = (int)$row['belum_lunas_count'];
        }
        $stmt->close();
    }

    // 2. Rata-rata omzet harian dari hari yang memiliki transaksi lunas
    $sqlAvg = "SELECT COALESCE(AVG(harian.omzet), 0) AS rata_harian
               FROM (
                   SELECT DATE(created_at) AS tgl, SUM(total_harga) AS omzet
                   FROM transaksi
                   WHERE status_bayar = 'Lunas'
                   GROUP BY DATE(created_at)
               ) AS harian";
    $stmtAvg = $conn->prepare($sqlAvg);
    if ($stmtAvg) {
        $stmtAvg->execute();
        $rowAvg = $stmtAvg->get_result()->fetch_assoc();
        if ($rowAvg) {
            $ringkasan['rata_rata_harian'] = (float)$rowAvg['rata_harian'];
        }
        $stmtAvg->close();
    }

    // 3. Rekap jumlah cucian per status
    $sqlStatus = 'SELECT status_cucian, COUNT(*) AS jumlah FROM transaksi GROUP BY status_cucian';
    $stmtStatus = $conn->prepare($sqlStatus);
    if ($stmtStatus) {
        $stmtStatus->execute();
        $resStatus = $stmtStatus->get_result();
        while ($st = $resStatus->fetch_assoc()) {
            $key = $st['status_cucian'];
            if (array_key_exists($key, $ringkasan['rekap_per_status'])) {
                $ringkasan['rekap_per_status'][$key] = (int)$st['jumlah'];
            }
        }
        $stmtStatus->close();
    }

    return $ringkasan;
}

/**
 * Mengambil daftar laporan transaksi dengan filter tanggal mulai, tanggal akhir,
 * status pembayaran, dan status cucian (Prepared Statement dinamis).
 *
 * @param mysqli $conn
 * @param string $tgl_mulai     Format YYYY-MM-DD (opsional)
 * @param string $tgl_selesai   Format YYYY-MM-DD (opsional)
 * @param string $status_bayar  'Lunas' | 'Belum Lunas' | ''
 * @param string $status_cucian 'Antrian' | 'Dicuci' | 'Selesai' | 'Diambil' | ''
 * @return array{rows: array, total_nominal: float, total_lunas: float, jumlah_data: int}
 */
function ambil_laporan_transaksi(
    mysqli $conn,
    string $tgl_mulai = '',
    string $tgl_selesai = '',
    string $status_bayar = '',
    string $status_cucian = ''
): array {
    $conditions = [];
    $types      = '';
    $params     = [];

    if ($tgl_mulai !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_mulai)) {
        $conditions[] = 'DATE(t.created_at) >= ?';
        $types       .= 's';
        $params[]     = $tgl_mulai;
    }

    if ($tgl_selesai !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_selesai)) {
        $conditions[] = 'DATE(t.created_at) <= ?';
        $types       .= 's';
        $params[]     = $tgl_selesai;
    }

    $allowedBayar = ['Belum Lunas', 'Lunas'];
    if ($status_bayar !== '' && in_array($status_bayar, $allowedBayar, true)) {
        $conditions[] = 't.status_bayar = ?';
        $types       .= 's';
        $params[]     = $status_bayar;
    }

    $allowedCucian = ['Antrian', 'Dicuci', 'Selesai', 'Diambil'];
    if ($status_cucian !== '' && in_array($status_cucian, $allowedCucian, true)) {
        $conditions[] = 't.status_cucian = ?';
        $types       .= 's';
        $params[]     = $status_cucian;
    }

    $whereSql = !empty($conditions) ? ('WHERE ' . implode(' AND ', $conditions)) : '';

    $sql = "SELECT
                t.id,
                t.no_nota,
                t.nama_pelanggan,
                t.no_hp,
                t.berat_qty,
                t.total_harga,
                t.status_cucian,
                t.status_bayar,
                t.created_at,
                l.kode_layanan,
                l.nama_paket,
                l.satuan,
                l.harga AS harga_satuan,
                l.estimasi_hari,
                u.username AS kasir_username,
                u.nama_lengkap AS kasir_nama
            FROM transaksi t
            INNER JOIN layanan l ON t.id_layanan = l.id
            INNER JOIN users u ON t.id_kasir = u.id
            {$whereSql}
            ORDER BY t.created_at DESC, t.id DESC";

    $rows         = [];
    $totalNominal = 0.0;
    $totalLunas   = 0.0;

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $rows[] = $row;
            $nominal = (float)$row['total_harga'];
            $totalNominal += $nominal;
            if ($row['status_bayar'] === 'Lunas') {
                $totalLunas += $nominal;
            }
        }
        $stmt->close();
    }

    return [
        'rows'          => $rows,
        'total_nominal' => $totalNominal,
        'total_lunas'   => $totalLunas,
        'jumlah_data'   => count($rows),
    ];
}

/**
 * Mengambil detail satu transaksi berdasarkan nomor nota (untuk halaman cetak_nota.php).
 *
 * @param mysqli $conn
 * @param string $no_nota
 * @return array|null
 */
function ambil_detail_transaksi_nota(mysqli $conn, string $no_nota): ?array
{
    $sql = "SELECT
                t.id,
                t.no_nota,
                t.nama_pelanggan,
                t.no_hp,
                t.berat_qty,
                t.total_harga,
                t.status_cucian,
                t.status_bayar,
                t.created_at,
                l.kode_layanan,
                l.nama_paket,
                l.satuan,
                l.harga AS harga_satuan,
                l.estimasi_hari,
                u.nama_lengkap AS kasir_nama
            FROM transaksi t
            INNER JOIN layanan l ON t.id_layanan = l.id
            INNER JOIN users u ON t.id_kasir = u.id
            WHERE t.no_nota = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }

    $stmt->bind_param('s', $no_nota);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row ?: null;
}
