<?php
// Memulai session pelanggan
session_start();

// Memastikan hanya pelanggan yang dapat mengirim bukti pembayaran
if (
    !isset($_SESSION['pelanggan']) ||
    $_SESSION['pelanggan'] !== true ||
    ($_SESSION['role'] ?? '') !== 'pelanggan'
) {
    header("Location: ../");
    exit;
}

// Memanggil koneksi database
require_once '../config.php';
$db = new Database();

// Memastikan proses berasal dari form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ./");
    exit;
}

// Mengambil ID penyewaan
$idPenyewaan = (int) ($_POST['penyewaan_id'] ?? 0);
$idPelanggan = (int) ($_SESSION['id'] ?? 0);

// Fungsi untuk kembali ke halaman pembayaran
function kembaliPembayaran($id, $pesan)
{
    header("Location: ./?page=pembayaran&id=" . $id . "&pesan=" . urlencode($pesan));
    exit;
}

// Memeriksa ID
if ($idPenyewaan <= 0 || $idPelanggan <= 0) {
    kembaliPembayaran($idPenyewaan, 'Data penyewaan tidak valid.');
}

// Mengambil data penyewaan milik pelanggan
$dataSewa = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE id = $idPenyewaan
    AND user_id = $idPelanggan
    LIMIT 1
");

// Memastikan penyewaan ditemukan
if (empty($dataSewa)) {
    kembaliPembayaran($idPenyewaan, 'Data penyewaan tidak ditemukan.');
}

$sewa = $dataSewa[0];

// Memastikan penyewaan masih menunggu
if ($sewa['status'] !== 'menunggu') {
    kembaliPembayaran($idPenyewaan, 'Penyewaan tidak dapat dibayar.');
}

// Memastikan batas pembayaran belum berakhir
if (
    empty($sewa['batas_pembayaran']) ||
    strtotime($sewa['batas_pembayaran']) <= time()
) {
    kembaliPembayaran($idPenyewaan, 'Batas waktu pembayaran sudah berakhir.');
}

// Mengambil data pembayaran
$dataBayar = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $idPenyewaan
    LIMIT 1
");

if (empty($dataBayar)) {
    kembaliPembayaran($idPenyewaan, 'Data pembayaran tidak ditemukan.');
}

$pembayaran = $dataBayar[0];

// Memastikan pembayaran belum dikonfirmasi
if (!in_array($pembayaran['status_pembayaran'], ['belum_bayar', 'ditolak'])) {
    kembaliPembayaran($idPenyewaan, 'Bukti pembayaran sudah dikirim atau pembayaran sudah lunas.');
}

// Memastikan file bukti pembayaran tersedia
if (!isset($_FILES['bukti_pembayaran'])) {
    kembaliPembayaran($idPenyewaan, 'Silakan pilih bukti pembayaran.');
}

$file = $_FILES['bukti_pembayaran'];

// Memeriksa kesalahan upload
if ($file['error'] !== UPLOAD_ERR_OK) {
    kembaliPembayaran($idPenyewaan, 'Gagal mengunggah file bukti pembayaran.');
}

// Membatasi ukuran file maksimal 2 MB
if ($file['size'] > 2 * 1024 * 1024) {
    kembaliPembayaran($idPenyewaan, 'Ukuran file maksimal 2 MB.');
}

// Memeriksa jenis file berdasarkan MIME
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$jenisFile = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png'
];

if (!isset($jenisFile[$mime])) {
    kembaliPembayaran($idPenyewaan, 'Format bukti pembayaran harus JPG, JPEG, atau PNG.');
}

// Menentukan lokasi penyimpanan bukti pembayaran
$folderBukti = __DIR__ . '/../assets/img2/pembayaran/bukti/';

// Membuat folder jika belum tersedia
if (!is_dir($folderBukti)) {
    mkdir($folderBukti, 0755, true);
}

// Membuat nama file acak agar tidak bertabrakan
$namaFile = bin2hex(random_bytes(16)) . '.' . $jenisFile[$mime];

$lokasiFile = $folderBukti . $namaFile;

// Memindahkan file ke folder bukti pembayaran
if (!move_uploaded_file($file['tmp_name'], $lokasiFile)) {
    kembaliPembayaran($idPenyewaan, 'Bukti pembayaran gagal disimpan.');
}

// Menyimpan lokasi bukti dan mengubah status pembayaran
$berhasil = $db->save(
    'pembayaran',
    [
        'bukti_pembayaran' => $namaFile,
        'tanggal_bayar' => date('Y-m-d H:i:s'),
        'status_pembayaran' => 'menunggu_verifikasi'
    ],
    [
        'penyewaan_id' => $idPenyewaan
    ]
);

// Memeriksa hasil penyimpanan
if ($berhasil) {
    kembaliPembayaran($idPenyewaan, 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.');
} else {
    // Menghapus file jika penyimpanan database gagal
    if (file_exists($lokasiFile)) {
        unlink($lokasiFile);
    }

    kembaliPembayaran($idPenyewaan, 'Gagal menyimpan data pembayaran.');
}
?>