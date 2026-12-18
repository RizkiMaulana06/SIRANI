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

// Memeriksa apakah data ditemukan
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
    SELECT detail_penyewaan.*, barang.nama_barang, barang.foto
    FROM detail_penyewaan
    LEFT JOIN barang ON detail_penyewaan.barang_id = barang.id
    WHERE detail_penyewaan.penyewaan_id = $id
");

// Mengambil informasi pembayaran
$dataPembayaran = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $id
    LIMIT 1
");

$b = !empty($dataPembayaran) ? $dataPembayaran[0] : null;

// Menentukan warna status penyewaan
$warna = 'secondary';

if ($p['status'] == 'menunggu') {
    $warna = 'warning';
} elseif ($p['status'] == 'disetujui') {
    $warna = 'success';
} elseif ($p['status'] == 'ditolak') {
    $warna = 'danger';
} elseif ($p['status'] == 'berlangsung') {
    $warna = 'primary';
} elseif ($p['status'] == 'selesai') {
    $warna = 'success';
}
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Detail Penyewaan</h3>
            <p class="text-muted">
                Informasi transaksi dan verifikasi pembayaran SIRANI.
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
                                <span class="badge text-bg-<?= $warna; ?>">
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

                    <?php if ($b): ?>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <strong>Metode Pembayaran</strong>
                                <p><?= strtoupper(htmlspecialchars($b['metode_pembayaran'])); ?></p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Jumlah Pembayaran</strong>
                                <p>
                                    Rp <?= number_format((float) $b['jumlah_bayar'], 0, ',', '.'); ?>
                                </p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Tanggal Pembayaran</strong>
                                <p>
                                    <?= !empty($b['tanggal_bayar'])
                                        ? htmlspecialchars($b['tanggal_bayar'])
                                        : '-'; ?>
                                </p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Status Pembayaran</strong>
                                <p>
                                    <?php
                                    $warnaBayar = 'secondary';

                                    if ($b['status_pembayaran'] == 'belum_bayar') {
                                        $warnaBayar = 'warning';
                                    } elseif ($b['status_pembayaran'] == 'menunggu_verifikasi') {
                                        $warnaBayar = 'info';
                                    } elseif ($b['status_pembayaran'] == 'lunas') {
                                        $warnaBayar = 'success';
                                    } elseif ($b['status_pembayaran'] == 'ditolak') {
                                        $warnaBayar = 'danger';
                                    }
                                    ?>

                                    <span class="badge text-bg-<?= $warnaBayar; ?>">
                                        <?= ucfirst(str_replace('_', ' ', htmlspecialchars($b['status_pembayaran']))); ?>
                                    </span>
                                </p>
                            </div>

                            <div class="col-12 mb-3">
                                <strong>Batas Pembayaran</strong>
                                <p>
                                    <?= !empty($p['batas_pembayaran'])
                                        ? htmlspecialchars($p['batas_pembayaran'])
                                        : '-'; ?>
                                </p>
                            </div>

                            <!-- Menampilkan bukti pembayaran -->
                            <?php if (!empty($b['bukti_pembayaran'])): ?>
                                <div class="col-12 mb-3">
                                    <strong>Bukti Pembayaran</strong>
                                    <div class="mt-2">
                                        <a href="../assets/img2/pembayaran/bukti/<?= rawurlencode(basename($b['bukti_pembayaran'])); ?>"
                                            target="_blank" rel="noopener noreferrer">
                                            <img src="../assets/img2/pembayaran/bukti/<?= rawurlencode(basename($b['bukti_pembayaran'])); ?>"
                                                alt="Bukti Pembayaran" class="img-thumbnail" style="max-width: 350px;">
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-warning">
                                        Pelanggan belum mengunggah bukti pembayaran.
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($b['catatan'])): ?>
                                <div class="col-12 mb-3">
                                    <strong>Catatan Pembayaran</strong>
                                    <p><?= nl2br(htmlspecialchars($b['catatan'])); ?></p>
                                </div>
                            <?php endif; ?>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-warning mb-0">
                            Data pembayaran belum tersedia.
                        </div>

                    <?php endif; ?>

                </div>
            </div>

            <!-- Tindakan verifikasi pembayaran -->
            <?php if (
                $p['status'] == 'menunggu' &&
                $b &&
                $b['status_pembayaran'] == 'menunggu_verifikasi' &&
                !empty($b['bukti_pembayaran'])
            ): ?>

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Verifikasi Pembayaran</h3>
                    </div>

                    <div class="card-body">

                        <form action="proses-penyewaan.php" method="POST">

                            <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label">Catatan Verifikasi</label>
                                <textarea name="catatan" id="catatanVerifikasi" class="form-control" rows="3"
                                    placeholder="Tuliskan alasan penolakan jika pembayaran tidak sesuai..."></textarea>

                                <small class="text-muted">
                                    Alasan wajib diisi apabila pembayaran ditolak.
                                </small>
                            </div>

                            <button type="submit" name="status" value="disetujui" class="btn btn-success"
                                onclick="return confirm('Apakah bukti pembayaran sudah benar dan ingin menyetujuinya?')">
                                <i class="bi bi-check-circle"></i>
                                Setujui Pembayaran
                            </button>

                            <button type="submit" name="status" value="ditolak" class="btn btn-danger" onclick="
                                    const alasan = document.getElementById('catatanVerifikasi').value.trim();

                                    if (alasan === '') {
                                        alert('Silakan isi alasan penolakan pembayaran terlebih dahulu.');
                                        return false;
                                    }

                                    return confirm('Apakah kamu yakin ingin menolak pembayaran ini?');
                                ">
                                <i class="bi bi-x-circle"></i>
                                Tolak Pembayaran
                            </button>

                        </form>

                    </div>
                </div>

            <?php endif; ?>

            <!-- Daftar barang -->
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
                            Rp <?= number_format((float) $p['total_harga'], 0, ',', '.'); ?>
                        </strong>
                    </h5>
                </div>
            </div>

            <!-- Mengelola status setelah pembayaran lunas -->
            <?php if (
                $b &&
                $b['status_pembayaran'] == 'lunas' &&
                in_array($p['status'], ['disetujui', 'berlangsung'], true)
            ): ?>

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Pengelolaan Status Penyewaan</h3>
                    </div>

                    <div class="card-body">

                        <?php if ($p['status'] == 'disetujui'): ?>

                            <p>
                                Penyewaan sudah disetujui dan siap diserahkan
                                kepada pelanggan.
                            </p>

                            <form action="proses-status-penyewaan.php" method="POST"
                                onsubmit="return confirm('Ubah status menjadi berlangsung?');">
                                <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">
                                <input type="hidden" name="status_baru" value="berlangsung">

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    Mulai Penyewaan
                                </button>
                            </form>

                        <?php elseif ($p['status'] == 'berlangsung'): ?>

                            <p>
                                Barang sedang disewa pelanggan.
                                Jika barang sudah dikembalikan, selesaikan transaksi ini.
                            </p>

                            <!-- Form konfirmasi pengembalian -->
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Konfirmasi Pengembalian Barang</h3>
                                </div>

                                <form action="proses-pengembalian.php" method="POST">
                                    <div class="card-body">

                                        <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">

                                        <div class="mb-3">
                                            <label class="form-label">
                                                Kondisi Barang Saat Dikembalikan
                                            </label>

                                            <select name="kondisi_pengembalian" class="form-control" required>
                                                <option value="">-- Pilih Kondisi Barang --</option>
                                                <option value="baik">Baik</option>
                                                <option value="rusak_ringan">Rusak Ringan</option>
                                                <option value="rusak_berat">Rusak Berat</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Catatan Pengembalian</label>
                                            <textarea name="catatan_pengembalian" class="form-control" rows="3"
                                                placeholder="Contoh: Barang dikembalikan lengkap dan dalam kondisi baik."></textarea>
                                        </div>

                                        <small class="text-muted">
                                            Tanggal pengembalian akan dicatat otomatis oleh sistem.
                                        </small>

                                    </div>

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-success"
                                            onclick="return confirm('Apakah barang sudah benar-benar dikembalikan?')">
                                            <i class="fas fa-check"></i>
                                            Konfirmasi Pengembalian
                                        </button>
                                    </div>
                                </form>
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

            <?php endif; ?>

            <!-- Informasi pengembalian barang -->
            <?php if ($p['status'] == 'selesai'): ?>

                <div class="card card-success mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-clipboard-check"></i>
                            Informasi Pengembalian Barang
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <strong>Tanggal Pengembalian</strong>
                                <p>
                                    <?= !empty($p['tanggal_pengembalian'])
                                        ? htmlspecialchars($p['tanggal_pengembalian'])
                                        : '-'; ?>
                                </p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <strong>Kondisi Barang</strong>
                                <p>
                                    <?php
                                    $kondisi = [
                                        'baik' => 'Baik',
                                        'rusak_ringan' => 'Rusak Ringan',
                                        'rusak_berat' => 'Rusak Berat'
                                    ];
                                    ?>

                                    <span class="badge text-bg-success">
                                        <?= htmlspecialchars(
                                            $kondisi[$p['kondisi_pengembalian'] ?? ''] ?? '-'
                                        ); ?>
                                    </span>
                                </p>
                            </div>

                            <div class="col-12 mb-2">
                                <strong>Catatan Pengembalian</strong>
                                <p>
                                    <?= !empty($p['catatan_pengembalian'])
                                        ? nl2br(htmlspecialchars($p['catatan_pengembalian']))
                                        : '<span class="text-muted">Tidak ada catatan tambahan.</span>'; ?>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            <?php endif; ?>

            <!-- Tombol bukti penyewaan -->
            <?php if (
                in_array($p['status'], ['disetujui', 'berlangsung', 'selesai'], true) &&
                $b &&
                $b['status_pembayaran'] == 'lunas'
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