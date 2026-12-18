<?php
// Mengambil ID penyewaan dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Memastikan ID valid
if ($id <= 0) {
    echo '<div class="app-content p-3">
            <div class="alert alert-danger">ID penyewaan tidak valid.</div>
            <a href="./?page=penyewaan" class="btn btn-secondary">Kembali</a>
          </div>';
    return;
}

// Mengambil informasi penyewaan, pelanggan, dan pembayaran
$data = $db->sql("
    SELECT
        penyewaan.*,
        users.nama,
        users.email,
        users.no_hp,
        pembayaran.metode_pembayaran,
        pembayaran.jumlah_bayar,
        pembayaran.bukti_pembayaran,
        pembayaran.tanggal_bayar,
        pembayaran.status_pembayaran,
        pembayaran.catatan AS catatan_pembayaran
    FROM penyewaan
    LEFT JOIN users ON penyewaan.user_id = users.id
    LEFT JOIN pembayaran ON penyewaan.id = pembayaran.penyewaan_id
    WHERE penyewaan.id = $id
    LIMIT 1
");

// Memeriksa data penyewaan
if (empty($data)) {
    echo '<div class="app-content p-3">
            <div class="alert alert-danger">Data penyewaan tidak ditemukan.</div>
            <a href="./?page=penyewaan" class="btn btn-secondary">Kembali</a>
          </div>';
    return;
}

$p = $data[0];

// Mengambil detail barang yang disewa
$detail = $db->sql("
    SELECT
        detail_penyewaan.*,
        barang.nama_barang,
        barang.foto
    FROM detail_penyewaan
    LEFT JOIN barang ON detail_penyewaan.barang_id = barang.id
    WHERE detail_penyewaan.penyewaan_id = $id
");

// Menyiapkan status pembayaran
$statusBayar = $p['status_pembayaran'] ?? 'belum_bayar';

// Menentukan label dan warna status pembayaran
$labelPembayaran = [
    'belum_bayar' => 'Belum Bayar',
    'menunggu_verifikasi' => 'Menunggu Verifikasi',
    'lunas' => 'Lunas',
    'ditolak' => 'Ditolak'
];

$warnaPembayaran = [
    'belum_bayar' => 'warning',
    'menunggu_verifikasi' => 'info',
    'lunas' => 'success',
    'ditolak' => 'danger'
];

$labelStatusBayar = $labelPembayaran[$statusBayar] ?? 'Tidak Diketahui';
$warnaStatusBayar = $warnaPembayaran[$statusBayar] ?? 'secondary';

// Menentukan label dan warna status penyewaan
$warnaStatus = [
    'menunggu' => 'warning',
    'disetujui' => 'success',
    'ditolak' => 'danger',
    'berlangsung' => 'primary',
    'selesai' => 'success',
    'dibatalkan' => 'secondary'
];

$warnaSewa = $warnaStatus[$p['status']] ?? 'secondary';

// Menyiapkan alamat bukti pembayaran
$namaBukti = !empty($p['bukti_pembayaran'])
    ? basename($p['bukti_pembayaran'])
    : '';

$urlBukti = '../assets/img2/pembayaran/bukti/' . rawurlencode($namaBukti);

// Memastikan pembayaran sudah lunas
$pembayaranLunas = ($statusBayar === 'lunas');

// Menentukan apakah penyewaan dapat diproses
$bisaVerifikasi = (
    $p['status'] === 'menunggu' &&
    $statusBayar === 'menunggu_verifikasi' &&
    !empty($namaBukti)
);
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Detail Penyewaan</h3>
            <p class="text-muted">
                Informasi lengkap transaksi penyewaan SIRANI.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- Informasi penyewaan -->
            <div class="card mb-3">

                <div class="card-header">
                    <h3 class="card-title">Informasi Penyewaan</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Kode Sewa</strong>
                            <p><?= htmlspecialchars($p['kode_sewa']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Nama Pelanggan</strong>
                            <p><?= htmlspecialchars($p['nama'] ?? '-'); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Email</strong>
                            <p><?= htmlspecialchars($p['email'] ?? '-'); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>No. HP</strong>
                            <p><?= htmlspecialchars($p['no_hp'] ?? '-'); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Pengajuan</strong>
                            <p><?= htmlspecialchars($p['tanggal_pengajuan']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Mulai</strong>
                            <p><?= htmlspecialchars($p['tanggal_mulai']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Selesai</strong>
                            <p><?= htmlspecialchars($p['tanggal_selesai']); ?></p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Status Penyewaan</strong>
                            <p>
                                <span class="badge text-bg-<?= $warnaSewa; ?>">
                                    <?= ucfirst(htmlspecialchars($p['status'])); ?>
                                </span>
                            </p>
                        </div>

                        <div class="col-12 mb-3">
                            <strong>Catatan Penyewaan</strong>
                            <p>
                                <?= !empty($p['catatan'])
                                    ? nl2br(htmlspecialchars($p['catatan']))
                                    : '<span class="text-muted">Belum ada catatan.</span>'; ?>
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Informasi pembayaran -->
            <div class="card mb-3">

                <div class="card-header">
                    <h3 class="card-title">Informasi Pembayaran</h3>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Metode Pembayaran</strong>
                            <p>
                                <?php
                                if ($p['metode_pembayaran'] === 'transfer') {
                                    echo 'Transfer Bank';
                                } elseif ($p['metode_pembayaran'] === 'qris') {
                                    echo 'QRIS';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Jumlah Pembayaran</strong>
                            <p>
                                Rp <?= number_format(
                                    (float) ($p['jumlah_bayar'] ?? $p['total_harga']),
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Status Pembayaran</strong>
                            <p>
                                <span class="badge text-bg-<?= $warnaStatusBayar; ?>">
                                    <?= htmlspecialchars($labelStatusBayar); ?>
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Pembayaran</strong>
                            <p>
                                <?= !empty($p['tanggal_bayar'])
                                    ? htmlspecialchars($p['tanggal_bayar'])
                                    : '-'; ?>
                            </p>
                        </div>

                        <div class="col-12 mb-3">
                            <strong>Bukti Pembayaran</strong>

                            <?php if (!empty($namaBukti)): ?>

                                <div class="mt-2">
                                    <a href="<?= htmlspecialchars($urlBukti); ?>" target="_blank"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-image"></i>
                                        Lihat Bukti Pembayaran
                                    </a>
                                </div>

                                <div class="mt-3">
                                    <img src="<?= htmlspecialchars($urlBukti); ?>" alt="Bukti Pembayaran"
                                        class="img-fluid rounded border" style="max-width: 400px;">
                                </div>

                            <?php else: ?>

                                <p class="text-muted">
                                    Pelanggan belum mengunggah bukti pembayaran.
                                </p>

                            <?php endif; ?>
                        </div>

                        <?php if (!empty($p['catatan_pembayaran'])): ?>
                            <div class="col-12">
                                <strong>Catatan Pembayaran</strong>
                                <p>
                                    <?= nl2br(htmlspecialchars($p['catatan_pembayaran'])); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>
            </div>

            <!-- Verifikasi pembayaran -->
            <?php if ($bisaVerifikasi): ?>

                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">Verifikasi Pembayaran</h3>
                    </div>

                    <div class="card-body">

                        <div class="alert alert-info">
                            Periksa bukti pembayaran terlebih dahulu sebelum
                            menyetujui atau menolak pembayaran pelanggan.
                        </div>

                        <form action="proses-penyewaan.php" method="POST">

                            <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label">
                                    Catatan Admin
                                </label>

                                <textarea name="catatan" class="form-control" rows="3"
                                    placeholder="Tuliskan alasan jika pembayaran ditolak..."></textarea>
                            </div>

                            <button type="submit" name="status" value="disetujui" class="btn btn-success"
                                onclick="return confirm('Apakah bukti pembayaran sudah benar dan ingin menyetujuinya?')">
                                <i class="bi bi-check-circle"></i>
                                Setujui Pembayaran
                            </button>

                            <button type="submit" name="status" value="ditolak" class="btn btn-danger"
                                onclick="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')">
                                <i class="bi bi-x-circle"></i>
                                Tolak Pembayaran
                            </button>

                        </form>

                    </div>
                </div>

            <?php elseif ($p['status'] === 'menunggu' && $statusBayar === 'belum_bayar'): ?>

                <div class="alert alert-warning">
                    Menunggu pelanggan melakukan pembayaran dan mengunggah bukti pembayaran.
                </div>

            <?php elseif ($p['status'] === 'menunggu' && $statusBayar === 'ditolak'): ?>

                <div class="alert alert-danger">
                    Pembayaran sebelumnya ditolak. Menunggu pelanggan mengunggah
                    bukti pembayaran yang baru.
                </div>

            <?php endif; ?>

            <!-- Memulai penyewaan -->
            <?php if ($p['status'] === 'disetujui' && $pembayaranLunas): ?>

                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">Proses Penyewaan</h3>
                    </div>

                    <div class="card-body">

                        <div class="alert alert-success">
                            Pembayaran sudah lunas. Barang siap diserahkan
                            kepada pelanggan.
                        </div>

                        <form action="proses-status-penyewaan.php" method="POST">

                            <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">

                            <input type="hidden" name="status_baru" value="berlangsung">

                            <button type="submit" class="btn btn-primary"
                                onclick="return confirm('Mulai proses penyewaan ini?')">
                                <i class="bi bi-play-circle"></i>
                                Mulai Penyewaan
                            </button>

                        </form>

                    </div>
                </div>

            <?php endif; ?>

            <!-- Form pengembalian barang -->
            <?php if ($p['status'] === 'berlangsung' && $pembayaranLunas): ?>

                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">Proses Pengembalian Barang</h3>
                    </div>

                    <div class="card-body">

                        <div class="alert alert-info">
                            Periksa kondisi barang sebelum menyelesaikan transaksi
                            pengembalian.
                        </div>

                        <form action="proses-pengembalian.php" method="POST">

                            <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label">
                                    Kondisi Barang
                                </label>

                                <select name="kondisi" class="form-select" required>

                                    <option value="">Pilih Kondisi Barang</option>

                                    <option value="baik">
                                        Baik
                                    </option>

                                    <option value="rusak_ringan">
                                        Rusak Ringan
                                    </option>

                                    <option value="rusak_berat">
                                        Rusak Berat
                                    </option>

                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Catatan Pengembalian
                                </label>

                                <textarea name="catatan" class="form-control" rows="3"
                                    placeholder="Tambahkan catatan kondisi barang jika diperlukan..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-success"
                                onclick="return confirm('Apakah barang sudah diperiksa dan ingin menyelesaikan pengembalian?')">
                                <i class="bi bi-check-circle"></i>
                                Selesaikan Pengembalian
                            </button>

                        </form>

                    </div>
                </div>

            <?php endif; ?>

            <!-- Informasi hasil pengembalian -->
            <?php if ($p['status'] === 'selesai'): ?>

                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">Informasi Pengembalian</h3>
                    </div>

                    <div class="card-body">

                        <div class="alert alert-success">
                            Penyewaan sudah selesai dan barang telah dikembalikan.
                        </div>

                        <div class="mb-3">
                            <strong>Tanggal Pengembalian</strong>
                            <p>
                                <?= !empty($p['tanggal_pengembalian'])
                                    ? htmlspecialchars($p['tanggal_pengembalian'])
                                    : '-'; ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <strong>Kondisi Barang</strong>
                            <p>
                                <?php
                                $kondisi = [
                                    'baik' => 'Baik',
                                    'rusak_ringan' => 'Rusak Ringan',
                                    'rusak_berat' => 'Rusak Berat'
                                ];
                                ?>

                                <?= htmlspecialchars(
                                    $kondisi[$p['kondisi_pengembalian'] ?? ''] ?? '-'
                                ); ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <strong>Catatan Pengembalian</strong>
                            <p>
                                <?= !empty($p['catatan_pengembalian'])
                                    ? nl2br(htmlspecialchars($p['catatan_pengembalian']))
                                    : '-'; ?>
                            </p>
                        </div>

                    </div>
                </div>

            <?php endif; ?>

            <!-- Daftar barang yang disewa -->
            <div class="card mb-3">

                <div class="card-header">
                    <h3 class="card-title">Daftar Barang yang Disewa</h3>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">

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

                                        <td>
                                            <?= htmlspecialchars($d['nama_barang'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= (int) $d['jumlah']; ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format(
                                                (float) $d['harga_sewa'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format(
                                                (float) $d['subtotal'],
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
                                        Belum ada barang dalam transaksi ini.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>

                </div>

                <div class="card-footer text-end">
                    <h5>
                        Total Harga:
                        <strong>
                            Rp <?= number_format(
                                (float) $p['total_harga'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </strong>
                    </h5>
                </div>

            </div>

            <!-- Tombol bukti penyewaan -->
            <?php if (
                $pembayaranLunas &&
                in_array($p['status'], ['disetujui', 'berlangsung', 'selesai'], true)
            ): ?>

                <a href="./?page=bukti-penyewaan&id=<?= (int) $p['id']; ?>" class="btn btn-primary">
                    <i class="bi bi-printer"></i>
                    Lihat Bukti Penyewaan
                </a>

            <?php endif; ?>

            <!-- Tombol kembali -->
            <a href="./?page=penyewaan" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>
    </div>

</main>