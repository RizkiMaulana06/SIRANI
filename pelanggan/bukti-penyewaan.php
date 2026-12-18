<?php
// Mengambil ID pelanggan yang sedang login
$idPelanggan = (int) ($_SESSION['id'] ?? 0);

// Mengambil ID penyewaan dari URL
$idPenyewaan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data penyewaan milik pelanggan
$dataTransaksi = $db->sql("
    SELECT p.*, u.nama
    FROM penyewaan p
    LEFT JOIN users u ON u.id = p.user_id
    WHERE p.id = $idPenyewaan
    AND p.user_id = $idPelanggan
    LIMIT 1
");

// Memastikan transaksi ditemukan
if (empty($dataTransaksi)) {
    echo '<div class="alert alert-danger">Data penyewaan tidak ditemukan.</div>';
    return;
}

$transaksi = $dataTransaksi[0];

// Mengambil data pembayaran
$dataPembayaran = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $idPenyewaan
    LIMIT 1
");

$pembayaran = $dataPembayaran[0] ?? null;

// Memastikan pembayaran lunas dan penyewaan disetujui
if (
    !$pembayaran ||
    $pembayaran['status_pembayaran'] !== 'lunas' ||
    !in_array($transaksi['status'], ['disetujui', 'berlangsung', 'selesai'])
) {
    echo '<div class="alert alert-warning">
        Bukti penyewaan belum tersedia karena pembayaran atau persetujuan belum selesai.
    </div>';
    return;
}

// Mengambil rincian barang yang disewa
$detailBarang = $db->sql("
    SELECT d.*, b.nama_barang
    FROM detail_penyewaan d
    JOIN barang b ON b.id = d.barang_id
    WHERE d.penyewaan_id = $idPenyewaan
");

// Menghitung lama penyewaan
$tanggalMulai = new DateTime($transaksi['tanggal_mulai']);
$tanggalSelesai = new DateTime($transaksi['tanggal_selesai']);
$durasi = $tanggalMulai->diff($tanggalSelesai)->days + 1;

// Format rupiah
function rupiahBukti($angka)
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}
?>

<main class="app-main">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fas fa-file-invoice mr-2"></i> Bukti Penyewaan</h4>

            <button onclick="window.print()" class="btn btn-success">
                <i class="fas fa-print mr-1"></i> Cetak Bukti
            </button>
        </div>

        <div class="card" id="area-bukti">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <h3 class="font-weight-bold">SIRANI</h3>
                    <p class="mb-0">Sistem Informasi Persewaan Gamelan, Kostum Tari, dan Perlengkapan Seni</p>
                    <hr>
                    <h4 class="font-weight-bold mt-3">BUKTI PENYEWAAN</h4>
                    <p class="text-muted">Dokumen bukti transaksi penyewaan</p>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <td width="35%">Kode Penyewaan</td>
                        <td width="5%">:</td>
                        <td><strong><?= htmlspecialchars($transaksi['kode_sewa']); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Nama Penyewa</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($transaksi['nama'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Pengajuan</td>
                        <td>:</td>
                        <td><?= date('d-m-Y H:i', strtotime($transaksi['tanggal_pengajuan'])); ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Penyewaan</td>
                        <td>:</td>
                        <td>
                            <?= date('d-m-Y', strtotime($transaksi['tanggal_mulai'])); ?>
                            s.d.
                            <?= date('d-m-Y', strtotime($transaksi['tanggal_selesai'])); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Lama Penyewaan</td>
                        <td>:</td>
                        <td><?= $durasi; ?> hari</td>
                    </tr>
                    <tr>
                        <td>Status Penyewaan</td>
                        <td>:</td>
                        <td><strong><?= ucfirst($transaksi['status']); ?></strong></td>
                    </tr>
                </table>

                <h5 class="font-weight-bold mt-4">Rincian Barang</h5>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Harga Sewa</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detailBarang as $no => $barang): ?>
                                <tr>
                                    <td><?= $no + 1; ?></td>
                                    <td><?= htmlspecialchars($barang['nama_barang']); ?></td>
                                    <td><?= (int) $barang['jumlah']; ?></td>
                                    <td><?= rupiahBukti($barang['harga_sewa']); ?></td>
                                    <td><?= rupiahBukti($barang['subtotal']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-right mt-3">
                    <h5>
                        Total Penyewaan:
                        <strong><?= rupiahBukti($transaksi['total_harga']); ?></strong>
                    </h5>
                    <p class="mb-1">
                        Metode Pembayaran:
                        <?= strtoupper(htmlspecialchars($pembayaran['metode_pembayaran'])); ?>
                    </p>
                    <p>
                        Status Pembayaran:
                        <strong class="text-success">LUNAS</strong>
                    </p>
                </div>

                <?php if (!empty($transaksi['catatan'])): ?>
                    <hr>
                    <p><strong>Catatan:</strong></p>
                    <p><?= nl2br(htmlspecialchars($transaksi['catatan'])); ?></p>
                <?php endif; ?>

                <hr>

                <div class="text-center mt-4">
                    <p class="mb-1">Terima kasih telah menggunakan layanan SIRANI.</p>
                    <small class="text-muted">
                        Bukti penyewaan ini diterbitkan melalui sistem SIRANI.
                    </small>
                </div>

            </div>
        </div>
    </div>
</main>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #area-bukti,
        #area-bukti * {
            visibility: visible;
        }

        #area-bukti {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none;
            box-shadow: none;
        }

        button,
        .btn {
            display: none !important;
        }
    }
</style>