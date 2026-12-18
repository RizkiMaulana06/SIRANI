<?php
// Memulai session pelanggan
session_start();

date_default_timezone_set('Asia/Jakarta');

// Memastikan hanya pelanggan yang dapat mengajukan penyewaan
if (
    !isset($_SESSION['pelanggan']) ||
    $_SESSION['pelanggan'] !== true ||
    ($_SESSION['role'] ?? '') !== 'pelanggan'
) {
    header("Location: ../");
    exit;
}

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ./?page=katalog");
    exit;
}

// Menghubungkan database
require_once '../config.php';
$db = new Database();

// Mengambil data formulir
$idPelanggan = (int) ($_SESSION['id'] ?? 0);
$idBarang = (int) ($_POST['barang_id'] ?? 0);
$jumlah = (int) ($_POST['jumlah'] ?? 0);

$tanggalMulai = $_POST['tanggal_mulai'] ?? '';
$tanggalSelesai = $_POST['tanggal_selesai'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');
$metodePembayaran = $_POST['metode_pembayaran'] ?? '';

// Fungsi untuk menampilkan pesan dan mengarahkan halaman
function gagalSewa($pesan, $tujuan = './?page=katalog')
{
    echo "<script>
        alert(" . json_encode($pesan) . ");
        window.location.href=" . json_encode($tujuan) . ";
    </script>";
    exit;
}

// Memeriksa kelengkapan data
if (
    $idPelanggan <= 0 ||
    $idBarang <= 0 ||
    $jumlah <= 0 ||
    $tanggalMulai == '' ||
    $tanggalSelesai == '' ||
    !in_array($metodePembayaran, ['transfer', 'qris'], true)
) {
    gagalSewa('Data penyewaan belum lengkap atau metode pembayaran belum dipilih.');
}

// Memvalidasi format tanggal
$tanggal1 = DateTime::createFromFormat('!Y-m-d', $tanggalMulai);
$tanggal2 = DateTime::createFromFormat('!Y-m-d', $tanggalSelesai);

if (
    !$tanggal1 ||
    !$tanggal2 ||
    $tanggal1->format('Y-m-d') !== $tanggalMulai ||
    $tanggal2->format('Y-m-d') !== $tanggalSelesai ||
    $tanggal1 < new DateTime('today') ||
    $tanggal2 <= $tanggal1
) {
    gagalSewa('Tanggal penyewaan tidak valid.');
}

// Mengambil data barang
$dataBarang = $db->sql("
    SELECT *
    FROM barang
    WHERE id = $idBarang
");

if (empty($dataBarang)) {
    gagalSewa('Barang tidak ditemukan.');
}

$barang = $dataBarang[0];
$stokTotal = (int) $barang['stok'];

// Memeriksa jumlah barang yang sudah dipesan pada rentang tanggal tersebut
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
                    pb.status_pembayaran IN ('belum_bayar', 'ditolak')
                    AND p.batas_pembayaran > NOW()
                )
            )
        )
    )
");

$jumlahDipesan = (int) ($dataPesanan[0]['jumlah_dipesan'] ?? 0);
$stokTersedia = max(0, $stokTotal - $jumlahDipesan);

// Memastikan stok mencukupi
if ($jumlah > $stokTersedia) {
    gagalSewa(
        'Maaf, stok barang yang tersedia pada tanggal tersebut hanya ' .
        $stokTersedia . ' unit. Silakan sesuaikan jumlah atau tanggal penyewaan.'
    );
}

// Menghitung durasi dan total biaya
$durasi = $tanggal1->diff($tanggal2)->days;

$hargaSewa = (float) $barang['harga_sewa'];
$subtotal = $hargaSewa * $jumlah * $durasi;

// Menentukan waktu pengajuan dan batas pembayaran 24 jam
$tanggalPengajuan = date('Y-m-d H:i:s');
$batasPembayaran = date('Y-m-d H:i:s', strtotime('+24 hours'));

// Membuat kode transaksi unik
$kodeSewa = 'SRN-' . date('YmdHis') . '-' .
    strtoupper(substr(uniqid(), -5));

// Menyimpan data utama penyewaan
$simpanPenyewaan = $db->insert('penyewaan', [
    'kode_sewa' => $kodeSewa,
    'user_id' => $idPelanggan,
    'tanggal_pengajuan' => $tanggalPengajuan,
    'tanggal_mulai' => $tanggalMulai,
    'tanggal_selesai' => $tanggalSelesai,
    'batas_pembayaran' => $batasPembayaran,
    'total_harga' => $subtotal,
    'status' => 'menunggu',
    'catatan' => $catatan
]);

if (!$simpanPenyewaan) {
    gagalSewa('Pengajuan penyewaan gagal disimpan.');
}

// Mengambil ID transaksi yang baru dibuat
$dataTransaksi = $db->sql("
    SELECT id
    FROM penyewaan
    WHERE kode_sewa = '$kodeSewa'
    AND user_id = $idPelanggan
    LIMIT 1
");

if (empty($dataTransaksi)) {
    gagalSewa('Data transaksi tidak ditemukan.', './?page=riwayat-penyewaan');
}

$idPenyewaan = (int) $dataTransaksi[0]['id'];

// Menyimpan detail barang yang disewa
$simpanDetail = $db->insert('detail_penyewaan', [
    'penyewaan_id' => $idPenyewaan,
    'barang_id' => $idBarang,
    'jumlah' => $jumlah,
    'harga_sewa' => $hargaSewa,
    'subtotal' => $subtotal
]);

if (!$simpanDetail) {
    gagalSewa(
        'Detail penyewaan gagal disimpan. Silakan hubungi pengurus.',
        './?page=riwayat-penyewaan'
    );
}

// Membuat data pembayaran secara otomatis
$simpanPembayaran = $db->insert('pembayaran', [
    'penyewaan_id' => $idPenyewaan,
    'metode_pembayaran' => $metodePembayaran,
    'jumlah_bayar' => $subtotal,
    'status_pembayaran' => 'belum_bayar'
]);

if (!$simpanPembayaran) {
    gagalSewa(
        'Data pembayaran gagal dibuat. Silakan hubungi pengurus.',
        './?page=riwayat-penyewaan'
    );
}

// Mengarahkan pelanggan ke halaman pembayaran
echo "<script>
    alert('Pengajuan berhasil! Silakan lakukan pembayaran dalam waktu 24 jam.');
    window.location.href='./?page=pembayaran&id=$idPenyewaan';
</script>";
exit;