<?php
// Memulai session untuk memeriksa hak akses admin
session_start();

// Memastikan hanya admin yang dapat memproses pembayaran
if (
    !isset($_SESSION['admin']) ||
    $_SESSION['admin'] !== true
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

// Mengambil data dari formulir
$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');

// Memastikan ID dan status valid
if (
    $id <= 0 ||
    !in_array($status, ['disetujui', 'ditolak'], true)
) {
    header("Location: ./?page=penyewaan");
    exit;
}

// Alasan wajib diisi jika pembayaran ditolak
if ($status === 'ditolak' && $catatan === '') {
    header("Location: ./?page=detail-penyewaan&id=" . $id);
    exit;
}

// Mengambil data penyewaan
$dataSewa = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE id = $id
    LIMIT 1
");

// Memastikan penyewaan ditemukan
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

// Memastikan pembayaran ditemukan
if (empty($dataPembayaran)) {
    exit('Data pembayaran tidak ditemukan.');
}

$b = $dataPembayaran[0];

// Memastikan penyewaan dan pembayaran memenuhi syarat verifikasi
if (
    $p['status'] !== 'menunggu' ||
    $b['status_pembayaran'] !== 'menunggu_verifikasi' ||
    empty($b['bukti_pembayaran'])
) {
    header("Location: ./?page=detail-penyewaan&id=" . $id);
    exit;
}

// Menyimpan hasil verifikasi pembayaran
if ($status === 'disetujui') {

    // Mengubah status pembayaran menjadi lunas
    $db->save('pembayaran', [
        'status_pembayaran' => 'lunas',
        'catatan' => $catatan
    ], [
        'penyewaan_id' => $id
    ]);

    // Mengubah status penyewaan menjadi disetujui
    $db->save('penyewaan', [
        'status' => 'disetujui',
        'catatan' => $catatan,
        'tanggal_pembayaran' => date('Y-m-d H:i:s')
    ], [
        'id' => $id
    ]);

} else {

    // Mengubah status pembayaran menjadi ditolak
    $db->save('pembayaran', [
        'status_pembayaran' => 'ditolak',
        'catatan' => $catatan
    ], [
        'penyewaan_id' => $id
    ]);

    // Penyewaan tetap menunggu agar pelanggan dapat mengunggah bukti ulang
}

// Kembali ke halaman detail penyewaan
header("Location: ./?page=detail-penyewaan&id=" . $id);
exit;
