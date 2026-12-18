<?php
// Memulai session untuk memeriksa hak akses pengguna
session_start();

// Memastikan hanya Admin atau Pengurus yang dapat memproses penyewaan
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

// Mengambil data dari formulir
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$status = $_POST['status'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');

// Memastikan ID penyewaan valid
if ($id <= 0) {
    header("Location: ./?page=penyewaan");
    exit;
}

// Memastikan tindakan sesuai pilihan
if (!in_array($status, ['disetujui', 'ditolak'], true)) {
    header("Location: ./?page=detail-penyewaan&id=" . $id);
    exit;
}

// Mengambil data penyewaan
$penyewaan = $db->get('penyewaan', ['id' => $id]);

// Memastikan penyewaan tersedia dan masih menunggu
if (!$penyewaan || $penyewaan['status'] !== 'menunggu') {
    header("Location: ./?page=detail-penyewaan&id=" . $id);
    exit;
}

// Mengambil data pembayaran
$pembayaran = $db->get('pembayaran', ['penyewaan_id' => $id]);

// Memastikan pelanggan sudah mengirim bukti pembayaran
if (
    !$pembayaran ||
    $pembayaran['status_pembayaran'] !== 'menunggu_verifikasi' ||
    empty($pembayaran['bukti_pembayaran'])
) {
    header("Location: ./?page=detail-penyewaan&id=" . $id);
    exit;
}

// Memastikan alasan diisi jika pembayaran ditolak
if ($status === 'ditolak' && $catatan === '') {
    header("Location: ./?page=detail-penyewaan&id=" . $id);
    exit;
}

// Jika pembayaran disetujui
if ($status === 'disetujui') {

    // Mengubah status pembayaran menjadi lunas
    $db->save(
        'pembayaran',
        [
            'status_pembayaran' => 'lunas',
            'catatan' => $catatan
        ],
        ['penyewaan_id' => $id]
    );

    // Mengubah status penyewaan menjadi disetujui
    $db->save(
        'penyewaan',
        [
            'status' => 'disetujui',
            'catatan' => $catatan,
            'tanggal_pembayaran' => date('Y-m-d H:i:s')
        ],
        ['id' => $id]
    );

    // Jika pembayaran ditolak
} elseif ($status === 'ditolak') {

    // Mengubah status pembayaran menjadi ditolak
    $db->save(
        'pembayaran',
        [
            'status_pembayaran' => 'ditolak',
            'catatan' => $catatan
        ],
        ['penyewaan_id' => $id]
    );

    // Status penyewaan tetap menunggu agar pelanggan
    // dapat mengunggah ulang bukti pembayaran.
}

// Kembali ke halaman detail penyewaan
header("Location: ./?page=detail-penyewaan&id=" . $id);
exit;
