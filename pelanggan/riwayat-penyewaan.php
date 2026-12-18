<?php
// Mengatur zona waktu Indonesia
date_default_timezone_set("Asia/Jakarta");

// Memeriksa pengajuan yang sudah melewati batas pembayaran 24 jam
$db->sql("
    UPDATE penyewaan p
    LEFT JOIN pembayaran b
        ON b.penyewaan_id = p.id
    SET p.status = 'ditolak'
    WHERE p.status = 'menunggu'
    AND p.batas_pembayaran IS NOT NULL
    AND p.batas_pembayaran <= NOW()
    AND (
        b.id IS NULL
        OR b.status_pembayaran IN ('belum_bayar', 'ditolak')
    )
");


// Mengambil ID pelanggan yang sedang login
$idPelanggan = (int) ($_SESSION['id'] ?? 0);

// Mengambil data penyewaan beserta status pembayarannya
$data = $db->sql("
    SELECT
        penyewaan.*,
        pembayaran.status_pembayaran,
        pembayaran.metode_pembayaran,
        pembayaran.bukti_pembayaran,
        pembayaran.catatan AS catatan_pembayaran
    FROM penyewaan
    LEFT JOIN pembayaran
        ON pembayaran.penyewaan_id = penyewaan.id
    WHERE penyewaan.user_id = $idPelanggan
    ORDER BY penyewaan.id DESC
");
?>

<div class="container-fluid">

    <!-- Judul halaman -->
    <div class="mb-3">
        <h4 class="mb-1">Riwayat Penyewaan</h4>
        <p class="text-muted">
            Daftar pengajuan dan status penyewaan barang Anda.
        </p>
    </div>

    <!-- Tabel riwayat penyewaan -->
    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">Daftar Penyewaan Saya</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Sewa</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Total Harga</th>
                        <th>Status Sewa</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($data)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data as $row): ?>

                            <?php
                            // Menentukan warna status penyewaan
                            $warna = 'secondary';

                            if ($row['status'] == 'menunggu') {
                                $warna = 'warning';
                            } elseif ($row['status'] == 'disetujui') {
                                $warna = 'success';
                            } elseif ($row['status'] == 'ditolak') {
                                $warna = 'danger';
                            } elseif ($row['status'] == 'berlangsung') {
                                $warna = 'primary';
                            } elseif ($row['status'] == 'selesai') {
                                $warna = 'info';
                            }

                            // Mengambil status pembayaran
                            $statusBayar = $row['status_pembayaran'] ?? '';

                            // Menghitung sisa batas pembayaran
                            $batasWaktu = !empty($row['batas_pembayaran'])
                                ? strtotime($row['batas_pembayaran'])
                                : 0;

                            $waktuHabis = $batasWaktu > 0 &&
                                $batasWaktu <= time();

                            // Menentukan tampilan status pembayaran
                            $teksBayar = 'Belum tersedia';
                            $warnaBayar = 'secondary';

                            if ($statusBayar == 'belum_bayar') {
                                $teksBayar = $waktuHabis
                                    ? 'Waktu Habis'
                                    : 'Belum Bayar';
                                $warnaBayar = $waktuHabis
                                    ? 'danger'
                                    : 'warning';

                            } elseif ($statusBayar == 'menunggu_verifikasi') {
                                $teksBayar = 'Menunggu Verifikasi';
                                $warnaBayar = 'info';

                            } elseif ($statusBayar == 'lunas') {
                                $teksBayar = 'Lunas';
                                $warnaBayar = 'success';

                            } elseif ($statusBayar == 'ditolak') {
                                $teksBayar = $waktuHabis
                                    ? 'Waktu Habis'
                                    : 'Pembayaran Ditolak';
                                $warnaBayar = 'danger';
                            }
                            ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($row['kode_sewa']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['tanggal_pengajuan']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['tanggal_mulai']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['tanggal_selesai']); ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $row['total_harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <!-- Status penyewaan -->
                                <td>
                                    <span class="badge text-bg-<?= $warna; ?>">
                                        <?= htmlspecialchars(ucfirst($row['status'])); ?>
                                    </span>
                                </td>

                                <!-- Status pembayaran dan alasan penolakan -->
                                <td>
                                    <span class="badge text-bg-<?= $warnaBayar; ?>">
                                        <?= htmlspecialchars($teksBayar); ?>
                                    </span>

                                    <?php if (
                                        $statusBayar == 'ditolak' &&
                                        !$waktuHabis &&
                                        !empty($row['catatan_pembayaran'])
                                    ): ?>

                                        <div class="mt-2 small text-danger">
                                            <strong>Alasan Penolakan:</strong>
                                            <p class="mb-0">
                                                <?= nl2br(htmlspecialchars($row['catatan_pembayaran'])); ?>
                                            </p>
                                        </div>

                                    <?php endif; ?>
                                </td>

                                <!-- Tombol aksi -->
                                <td>

                                    <div class="d-flex gap-1 flex-wrap">

                                        <a href="./?page=detail-penyewaan&id=<?= (int) $row['id']; ?>"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>

                                        <?php if (
                                            $row['status'] == 'menunggu' &&
                                            in_array($statusBayar, ['belum_bayar', 'ditolak'], true) &&
                                            !$waktuHabis
                                        ): ?>

                                            <a href="./?page=pembayaran&id=<?= (int) $row['id']; ?>" class="btn btn-success btn-sm">

                                                <i class="bi bi-credit-card me-1"></i>

                                                <?= $statusBayar == 'ditolak'
                                                    ? 'Upload Ulang'
                                                    : 'Lanjutkan Pembayaran'; ?>

                                            </a>

                                        <?php elseif (
                                            $row['status'] == 'menunggu' &&
                                            $statusBayar == 'menunggu_verifikasi'
                                        ): ?>

                                            <span class="badge text-bg-info p-2">
                                                Menunggu Verifikasi
                                            </span>


                                        <?php elseif ($statusBayar == 'lunas'): ?>

                                            <span class="badge text-bg-success p-2">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Sudah Dibayar
                                            </span>

                                            <?php if (in_array($row['status'], ['disetujui', 'berlangsung', 'selesai'], true)): ?>

                                                <a href="./?page=bukti-penyewaan&id=<?= (int) $row['id']; ?>"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-file-earmark-text me-1"></i>
                                                    Bukti Penyewaan

                                                </a>

                                            <?php endif; ?>


                                        <?php elseif ($waktuHabis && $statusBayar != 'lunas'): ?>

                                            <span class="badge text-bg-danger p-2">
                                                Waktu Habis
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada pengajuan penyewaan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>