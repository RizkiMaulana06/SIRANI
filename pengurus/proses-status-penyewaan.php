<?php
// Memulai session
session_start();

// Memastikan hanya Admin atau Pengurus yang dapat mengakses
if (
    (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) &&
    (!isset($_SESSION['pengurus']) || $_SESSION['pengurus'] !== true)
) {
    header("Location: ../");
    exit;
}

// Memastikan data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ./?page=penyewaan");
    exit;
}

// Menghubungkan database
require_once '../config.php';
$db = new Database();

// Mengambil data dari formulir
$id = (int) ($_POST['id'] ?? 0);
$statusBaru = $_POST['status_baru'] ?? '';

// Memeriksa data yang dikirim
if (
    $id <= 0 ||
    !in_array($statusBaru, ['berlangsung', 'selesai'], true)
) {
    header("Location: ./?page=penyewaan");
    exit;
}

// Mengambil data penyewaan
$data = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE id = $id
    LIMIT 1
");

// Memastikan penyewaan tersedia
if (empty($data)) {
    header("Location: ./?page=penyewaan");
    exit;
}

$p = $data[0];

// Memastikan pembayaran sudah lunas
$dataBayar = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $id
    LIMIT 1
");

if (
    empty($dataBayar) ||
    $dataBayar[0]['status_pembayaran'] !== 'lunas'
) {
    header("Location: ./?page=detail-penyewaan&id=$id");
    exit;
}

// Memastikan perubahan status sesuai urutan
$bolehDiubah =
    ($p['status'] === 'disetujui' && $statusBaru === 'berlangsung') ||
    ($p['status'] === 'berlangsung' && $statusBaru === 'selesai');

if (!$bolehDiubah) {
    header("Location: ./?page=detail-penyewaan&id=$id");
    exit;
}

// Menyimpan status penyewaan
$db->save('penyewaan', [
    'status' => $statusBaru
], [
    'id' => $id
]);

// Kembali ke halaman detail
header("Location: ./?page=detail-penyewaan&id=$id");
exit;
?>