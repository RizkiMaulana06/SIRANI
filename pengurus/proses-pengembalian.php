<?php
// Memulai session untuk memeriksa hak akses
session_start();

// Memastikan hanya Admin atau Pengurus yang dapat memproses pengembalian
if (
    (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) &&
    (!isset($_SESSION['pengurus']) || $_SESSION['pengurus'] !== true)
) {
    header("Location: ../");
    exit;
}

// Memastikan data dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ./?page=penyewaan");
    exit;
}

// Menghubungkan database
require_once '../config.php';
$db = new Database();

// Mengambil data dari form
$id = (int)($_POST['id'] ?? 0);
$kondisi = $_POST['kondisiF_pengembalian'] ?? '';
$catatan = trim($_POST['catatan_pengembalian'] ?? '');

// Memeriksa kelengkapan data
$daftarKondisi = ['baik', 'rusak_ringan', 'rusak_berat'];

if ($id <= 0 || !in_array($kondisi, $daftarKondisi, true)) {
    exit('Data pengembalian tidak valid.');
}

// Mengambil data penyewaan
$dataSewa = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE id = $id
    LIMIT 1
");

// Memastikan data penyewaan ditemukan
if (empty($dataSewa)) {
    exit('Data penyewaan tidak ditemukan.');
}

$p = $dataSewa[0];

// Mengambil data pembayaran
$dataPembayaran = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $id
    LIMIT 1
");

// Memastikan pembayaran tersedia
if (empty($dataPembayaran)) {
    exit('Data pembayaran tidak ditemukan.');
}

$b = $dataPembayaran[0];

// Memastikan penyewaan sedang berlangsung dan sudah lunas
if (
    $p['status'] !== 'berlangsung' ||
    $b['status_pembayaran'] !== 'lunas'
) {
    exit('Penyewaan tidak memenuhi syarat untuk dikembalikan.');
}

// Menyimpan data pengembalian
$db->save('penyewaan', [
    'status' => 'selesai',
    'tanggal_pengembalian' => date('Y-m-d H:i:s'),
    'kondisi_pengembalian' => $kondisi,
    'catatan_pengembalian' => $catatan
], [
    'id' => $id
]);

// Kembali ke halaman detail penyewaan
header("Location: ./?page=detail-penyewaan&id=" . $id);
exit;
