<?php
// Memulai session
session_start();

// Memastikan pelanggan sudah login
if (
    !isset($_SESSION['pelanggan']) ||
    $_SESSION['pelanggan'] !== true ||
    ($_SESSION['role'] ?? '') !== 'pelanggan'
) {
    http_response_code(403);
    exit;
}

// Menghubungkan database
require_once '../config.php';
$db = new Database();

// Mengambil data dari URL
$idBarang = (int) ($_GET['barang_id'] ?? 0);
$tanggalMulai = $_GET['tanggal_mulai'] ?? '';
$tanggalSelesai = $_GET['tanggal_selesai'] ?? '';

// Memeriksa kelengkapan data
$tanggal1 = DateTime::createFromFormat('!Y-m-d', $tanggalMulai);
$tanggal2 = DateTime::createFromFormat('!Y-m-d', $tanggalSelesai);

if (
    $idBarang <= 0 ||
    !$tanggal1 ||
    !$tanggal2 ||
    $tanggal1->format('Y-m-d') !== $tanggalMulai ||
    $tanggal2->format('Y-m-d') !== $tanggalSelesai ||
    $tanggal2 <= $tanggal1
) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Tanggal penyewaan belum valid.'
    ]);
    exit;
}

// Mengambil stok barang
$dataBarang = $db->sql("
    SELECT stok
    FROM barang
    WHERE id = $idBarang
");

if (empty($dataBarang)) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Barang tidak ditemukan.'
    ]);
    exit;
}

$stokTotal = (int) $dataBarang[0]['stok'];

// Menghitung jumlah barang yang sudah dipesan pada tanggal tersebut
$dataPesanan = $db->sql("
    SELECT COALESCE(SUM(dp.jumlah), 0) AS jumlah_dipesan
    FROM detail_penyewaan dp
    INNER JOIN penyewaan p
        ON dp.penyewaan_id = p.id
    LEFT JOIN pembayaran pb
        ON pb.penyewaan_id = p.id
    WHERE dp.barang_id = $idBarang
    AND p.tanggal_mulai < '$tanggalSelesai'
    AND p.tanggal_selesai > '$tanggalMulai'
    AND (
        p.status IN ('disetujui', 'berlangsung')
        OR (
            p.status = 'menunggu'
            AND (
                pb.status_pembayaran IN ('menunggu_verifikasi', 'lunas')
                OR (
    pb.status_pembayaran = 'belum_bayar'
    AND p.batas_pembayaran IS NOT NULL
    AND p.batas_pembayaran > NOW()
)
            )
        )
    )
");

// Menghitung stok yang masih tersedia
$jumlahDipesan = (int) ($dataPesanan[0]['jumlah_dipesan'] ?? 0);
$stokTersedia = max(0, $stokTotal - $jumlahDipesan);

// Mengirim hasil pemeriksaan dalam format JSON
header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'stok_total' => $stokTotal,
    'jumlah_dipesan' => $jumlahDipesan,
    'stok_tersedia' => $stokTersedia,
    'message' => $stokTersedia > 0
        ? 'Barang tersedia untuk tanggal tersebut.'
        : 'Maaf, barang sedang tidak tersedia pada tanggal tersebut.'
]);
exit;