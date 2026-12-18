<?php
// Mengambil ID pelanggan yang sedang login
$idPelanggan = (int) ($_SESSION['id'] ?? 0);

// Mengambil ID penyewaan dari URL
$idPenyewaan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data transaksi milik pelanggan
$dataTransaksi = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE id = $idPenyewaan
    AND user_id = $idPelanggan
    LIMIT 1
");

// Memastikan transaksi ditemukan dan milik pelanggan
if (empty($dataTransaksi)):
    ?>

    <div class="container-fluid">
        <div class="alert alert-danger">
            Data penyewaan tidak ditemukan atau bukan milik akun Anda.
        </div>

        <a href="./?page=riwayat-penyewaan" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <?php
    return;
endif;

// Mengambil data utama transaksi
$transaksi = $dataTransaksi[0];

// Mengambil data pembayaran
$dataPembayaran = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $idPenyewaan
    LIMIT 1
");

// Menyiapkan informasi pembayaran
$pembayaran = $dataPembayaran[0] ?? null;

$statusBayar = $pembayaran['status_pembayaran'] ?? 'belum_bayar';

$batasBayar = !empty($transaksi['batas_pembayaran'])
    ? strtotime($transaksi['batas_pembayaran'])
    : 0;

$waktuHabis = $batasBayar > 0 && $batasBayar <= time();

// Mengambil detail barang yang disewa
$dataDetail = $db->sql("
    SELECT
        detail_penyewaan.*,
        barang.nama_barang,
        barang.foto
    FROM detail_penyewaan
    LEFT JOIN barang
        ON detail_penyewaan.barang_id = barang.id
    WHERE detail_penyewaan.penyewaan_id = $idPenyewaan
");

// Menentukan warna status
$warnaStatus = [
    'menunggu' => 'warning',
    'disetujui' => 'success',
    'ditolak' => 'danger',
    'berlangsung' => 'primary',
    'selesai' => 'info',
    'dibatalkan' => 'secondary'
];

$status = $transaksi['status'];
$warna = $warnaStatus[$status] ?? 'secondary';

// Menghitung durasi penyewaan
$tanggalMulai = new DateTime($transaksi['tanggal_mulai']);
$tanggalSelesai = new DateTime($transaksi['tanggal_selesai']);
$durasi = $tanggalMulai->diff($tanggalSelesai)->days;
?>

<div class="container-fluid">

    <!-- Judul halaman -->
    <div class="mb-3">
        <h4 class="mb-1">Detail Penyewaan</h4>
        <p class="text-muted">
            Informasi lengkap transaksi penyewaan Anda.
        </p>
    </div>

    <!-- Informasi transaksi -->
    <div class="card mb-3">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-receipt me-2"></i>
                Informasi Transaksi
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Kode Penyewaan</small>
                    <div class="fw-bold">
                        <?= htmlspecialchars($transaksi['kode_sewa']); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Pengajuan</small>
                    <div class="fw-bold">
                        <?= date(
                            'd-m-Y H:i',
                            strtotime($transaksi['tanggal_pengajuan'])
                        ); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Mulai</small>
                    <div class="fw-bold">
                        <?= date('d-m-Y', strtotime($transaksi['tanggal_mulai'])); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Selesai</small>
                    <div class="fw-bold">
                        <?= date('d-m-Y', strtotime($transaksi['tanggal_selesai'])); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Durasi Penyewaan</small>
                    <div class="fw-bold">
                        <?= $durasi; ?> hari
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Status Penyewaan</small>
                    <div>
                        <span class="badge text-bg-<?= $warna; ?>">
                            <?= htmlspecialchars(ucfirst($status)); ?>
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>


    <!-- Informasi pembayaran -->
    <div class="card mb-3">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-credit-card me-2"></i>
                Informasi Pembayaran
            </h5>
        </div>

        <div class="card-body">

            <?php
            // Menentukan tampilan status pembayaran
            $warnaBayar = 'secondary';
            $teksBayar = 'Belum tersedia';

            if ($statusBayar == 'belum_bayar') {
                $warnaBayar = $waktuHabis ? 'danger' : 'warning';
                $teksBayar = $waktuHabis ? 'Waktu Habis' : 'Belum Bayar';
            } elseif ($statusBayar == 'menunggu_verifikasi') {
                $warnaBayar = 'info';
                $teksBayar = 'Menunggu Verifikasi';
            } elseif ($statusBayar == 'lunas') {
                $warnaBayar = 'success';
                $teksBayar = 'Lunas';
            } elseif ($statusBayar == 'ditolak') {
                $warnaBayar = 'danger';
                $teksBayar = 'Ditolak';
            }
            ?>

            <?php if ($pembayaran): ?>

                <div class="row mb-3">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Metode Pembayaran</small>
                        <div class="fw-semibold">
                            <?= $pembayaran['metode_pembayaran'] == 'transfer'
                                ? 'Transfer Bank'
                                : 'QRIS'; ?>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Status Pembayaran</small>
                        <div>
                            <span class="badge text-bg-<?= $warnaBayar; ?>">
                                <?= htmlspecialchars($teksBayar); ?>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tanggal Pembayaran</small>
                        <div class="fw-semibold">
                            <?= !empty($pembayaran['tanggal_bayar'])
                                ? date('d-m-Y H:i', strtotime($pembayaran['tanggal_bayar']))
                                : '-'; ?>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Batas Pembayaran</small>
                        <div class="fw-semibold">
                            <?= $batasBayar
                                ? date('d-m-Y H:i', $batasBayar)
                                : '-'; ?>
                        </div>
                    </div>

                </div>

                <?php if (!empty($pembayaran['bukti_pembayaran'])): ?>

                    <hr>

                    <h6 class="fw-bold mb-3">Bukti Pembayaran yang Dikirim</h6>

                    <a href="../assets/img2/pembayaran/bukti/<?= rawurlencode(basename($pembayaran['bukti_pembayaran'])); ?>"
                        target="_blank">

                        <img src="../assets/img2/pembayaran/bukti/<?= rawurlencode(basename($pembayaran['bukti_pembayaran'])); ?>"
                            alt="Bukti Pembayaran" class="img-thumbnail"
                            style="max-width: 250px; max-height: 250px; object-fit: contain;">

                    </a>

                    <p class="text-muted small mt-2">
                        Klik gambar untuk melihat ukuran penuh.
                    </p>

                <?php endif; ?>

                <?php if (
                    $transaksi['status'] == 'menunggu' &&
                    in_array($statusBayar, ['belum_bayar', 'ditolak'], true) &&
                    !$waktuHabis
                ): ?>

                    <a href="./?page=pembayaran&id=<?= $idPenyewaan; ?>" class="btn btn-success mt-2">

                        <i class="bi bi-credit-card me-1"></i>
                        <?= $statusBayar == 'ditolak'
                            ? 'Upload Ulang Bukti'
                            : 'Lanjutkan Pembayaran'; ?>

                    </a>

                <?php elseif ($statusBayar == 'menunggu_verifikasi'): ?>

                    <div class="alert alert-info mb-0">
                        Bukti pembayaran sedang diperiksa oleh pengurus.
                    </div>

                <?php elseif ($statusBayar == 'lunas'): ?>

                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle me-1"></i>
                        Pembayaran telah dikonfirmasi.
                    </div>

                <?php elseif ($waktuHabis && $statusBayar != 'lunas'): ?>

                    <div class="alert alert-danger mb-0">
                        Batas waktu pembayaran telah berakhir.
                    </div>

                <?php endif; ?>

            <?php else: ?>

                <div class="alert alert-warning mb-0">
                    Informasi pembayaran belum tersedia.
                </div>

            <?php endif; ?>

        </div>
    </div>


    <!-- Detail barang -->
    <div class="card mb-3">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-box-seam me-2"></i>
                Barang yang Disewa
            </h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga / Hari</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($dataDetail)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataDetail as $detail): ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <?php if (!empty($detail['foto'])): ?>
                                            <img src="../assets/img2/barang/<?= rawurlencode(basename($detail['foto'])); ?>"
                                                alt="Foto barang" style="width:55px;height:55px;object-fit:cover;" class="rounded">
                                        <?php endif; ?>

                                        <span class="fw-semibold">
                                            <?= htmlspecialchars(
                                                $detail['nama_barang'] ?? 'Barang tidak ditemukan'
                                            ); ?>
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <?= (int) $detail['jumlah']; ?> unit
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $detail['harga_sewa'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $detail['subtotal'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada detail barang.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

    <!-- Total pembayaran -->
    <div class="card mb-3">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-calculator me-2"></i>
                Ringkasan Pembayaran
            </h5>
        </div>

        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <strong>Total Biaya Penyewaan</strong>
                </div>

                <div class="col-md-6 text-md-end">
                    <h4 class="fw-bold text-success">
                        Rp <?= number_format(
                            (float) $transaksi['total_harga'],
                            0,
                            ',',
                            '.'
                        ); ?>
                    </h4>
                </div>
            </div>

        </div>
    </div>

    <!-- Catatan pengurus -->
    <?php if (!empty($transaksi['catatan'])): ?>

        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-chat-left-text me-2"></i>
                    Catatan
                </h5>
            </div>

            <div class="card-body">
                <?= nl2br(htmlspecialchars($transaksi['catatan'])); ?>
            </div>
        </div>

    <?php endif; ?>

    <!-- Tombol kembali -->
    <div class="mb-4">
        <a href="./?page=riwayat-penyewaan" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Riwayat
        </a>
    </div>

</div>