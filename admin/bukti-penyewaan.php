<?php
// Mengambil ID penyewaan dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Memeriksa ID penyewaan
if ($id <= 0) {
    echo '<div class="app-content p-3">
            <div class="alert alert-danger">ID penyewaan tidak valid.</div>
            <a href="./?page=penyewaan" class="btn btn-secondary">Kembali</a>
          </div>';
    return;
}

// Mengambil informasi penyewaan dan pelanggan
$data = $db->sql("
    SELECT penyewaan.*, users.nama, users.email, users.no_hp
    FROM penyewaan
    LEFT JOIN users ON penyewaan.user_id = users.id
    WHERE penyewaan.id = $id
    LIMIT 1
");

// Memeriksa keberadaan transaksi
if (empty($data)) {
    echo '<div class="app-content p-3">
            <div class="alert alert-danger">Data penyewaan tidak ditemukan.</div>
            <a href="./?page=penyewaan" class="btn btn-secondary">Kembali</a>
          </div>';
    return;
}

$p = $data[0];

// Mengambil informasi pembayaran
$dataPembayaran = $db->sql(
    "
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $id
    LIMIT 1"
);

$b = !empty($dataPembayaran) ? $dataPembayaran[0] : null;

//Memastikan penyewaan sudah disetujui dan pembayaran lunas
$statusPenyewaan = $p['status'];
$statusPembayaran = $b ? $b['status_pembayaran'] : '';

if (
    ($statusPenyewaan != 'disetujui' &&
        $statusPenyewaan != 'berlangsung' &&
        $statusPenyewaan != 'selesai') ||
    !$b ||
    $statusPembayaran != 'lunas'
) {
    echo '<div class="app-content p-3">
            <div class="alert alert-warning">
                Bukti penyewaan hanya dapat diterbitkan setelah pembayaran lunas dan penyewaan disetujui.
            </div>
            <a href="./?page=detail-penyewaan&id=' . $id . '" class="btn btn-secondary">
                Kembali ke Detail
            </a>
          </div>';
    return;
}

// Mengambil daftar barang yang disewa
$detail = $db->sql("
    SELECT detail_penyewaan.*, barang.nama_barang
    FROM detail_penyewaan
    LEFT JOIN barang ON detail_penyewaan.barang_id = barang.id
    WHERE detail_penyewaan.penyewaan_id = $id
");
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Bukti Penyewaan</h3>
            <p class="text-muted">Bukti transaksi persewaan SIRANI.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- Area bukti yang akan dicetak -->
            <div class="card" id="area-bukti">
                <div class="card-body p-4">

                    <!-- Identitas sistem -->
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">SIRANI</h3>
                        <p class="mb-1">
                            Sistem Informasi Rental Alat dan Busana Seni
                        </p>
                        <hr>
                        <h4 class="fw-bold mt-3">BUKTI PENYEWAAN</h4>
                    </div>

                    <!-- Informasi pelanggan dan transaksi -->
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <p>
                                <strong>Kode Sewa:</strong><br>
                                <?= htmlspecialchars($p['kode_sewa']); ?>
                            </p>

                            <p>
                                <strong>Nama Pelanggan:</strong><br>
                                <?= htmlspecialchars($p['nama'] ?? '-'); ?>
                            </p>

                            <p>
                                <strong>Email:</strong><br>
                                <?= htmlspecialchars($p['email'] ?? '-'); ?>
                            </p>

                            <p>
                                <strong>Nomor HP:</strong><br>
                                <?= htmlspecialchars($p['no_hp'] ?? '-'); ?>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p>
                                <strong>Tanggal Pengajuan:</strong><br>
                                <?= htmlspecialchars($p['tanggal_pengajuan']); ?>
                            </p>

                            <p>
                                <strong>Tanggal Mulai:</strong><br>
                                <?= htmlspecialchars($p['tanggal_mulai']); ?>
                            </p>

                            <p>
                                <strong>Tanggal Selesai:</strong><br>
                                <?= htmlspecialchars($p['tanggal_selesai']); ?>
                            </p>

                            <p>
                                <strong>Tanggal Pembayaran:</strong><br>
                                <?= !empty($b['tanggal_bayar'])
                                    ? htmlspecialchars($b['tanggal_bayar'])
                                    : '-'; ?>
                            </p>
                        </div>

                    </div>

                    <!-- Daftar barang -->
                    <h5 class="fw-bold">Daftar Barang yang Disewa</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Harga Sewa</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($detail)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($detail as $d): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($d['nama_barang'] ?? '-'); ?></td>
                                            <td><?= (int) $d['jumlah']; ?></td>
                                            <td>
                                                Rp <?= number_format((float) $d['harga_sewa'], 0, ',', '.'); ?>
                                            </td>
                                            <td>
                                                Rp <?= number_format((float) $d['subtotal'], 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada barang dalam transaksi.
                                        </td>
                                    </tr>

                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Total pembayaran -->
                    <div class="text-end mt-3">
                        <h5>
                            Total Harga:
                            <strong>
                                Rp <?= number_format((float) $p['total_harga'], 0, ',', '.'); ?>
                            </strong>
                        </h5>
                    </div>

                    <hr>

                    <!-- Informasi pembayaran -->
                    <h5 class="fw-bold">Informasi Pembayaran</h5>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <strong>Metode Pembayaran:</strong>
                            <p><?= strtoupper(htmlspecialchars($b['metode_pembayaran'])); ?></p>
                        </div>

                        <div class="col-md-6 mb-2">
                            <strong>Status Pembayaran:</strong>
                            <p>
                                <span class="badge text-bg-success">
                                    Lunas
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Status penyewaan -->
                    <div class="mt-3">
                        <strong>Status Penyewaan:</strong>
                        <span class="badge text-bg-success">
                            <?= htmlspecialchars(ucfirst($p['status'])); ?>
                        </span>
                    </div>

                    <hr>

                    <p class="text-center text-muted mb-0">
                        Terima kasih telah menggunakan layanan SIRANI.
                        <br>
                        Simpan bukti penyewaan ini sebagai tanda transaksi.
                    </p>

                </div>
            </div>

            <!-- Tombol tindakan -->
            <div class="mt-3 mb-4">
                <button type="button" onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Cetak Bukti
                </button>

                <a href="./?page=detail-penyewaan&id=<?= (int) $p['id']; ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</main>

<!-- Pengaturan tampilan saat dicetak -->
<style>
    @media print {

        /* Menyembunyikan bagian navigasi dan tombol */
        .app-sidebar,
        .app-header,
        .app-footer,
        .app-content-header,
        button,
        .btn {
            display: none !important;
        }

        /* Menghilangkan jarak dan dekorasi aplikasi */
        .app-main,
        .app-content,
        .container-fluid,
        .card {
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }

        /* Mengatur area bukti */
        #area-bukti {
            width: 100%;
        }

        body {
            background: white !important;
        }

        table {
            width: 100% !important;
        }
    }
</style>