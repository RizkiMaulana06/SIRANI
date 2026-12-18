<?php
// Mengambil rentang tanggal dan status dari filter
$tanggalAwal = $_GET['tanggal_awal'] ?? '';
$tanggalAkhir = $_GET['tanggal_akhir'] ?? '';
$status = $_GET['status'] ?? '';

// Menyiapkan kondisi pencarian
$where = "WHERE 1=1";

if ($tanggalAwal != '') {
    $tanggalAwal = addslashes($tanggalAwal);
    $where .= " AND DATE(p.tanggal_pengajuan) >= '$tanggalAwal'";
}

if ($tanggalAkhir != '') {
    $tanggalAkhir = addslashes($tanggalAkhir);
    $where .= " AND DATE(p.tanggal_pengajuan) <= '$tanggalAkhir'";
}

if ($status != '') {
    $status = addslashes($status);
    $where .= " AND p.status = '$status'";
}

// Mengambil data laporan penyewaan
$dataLaporan = $db->sql("
    SELECT
        p.id,
        p.kode_sewa,
        p.tanggal_pengajuan,
        p.tanggal_mulai,
        p.tanggal_selesai,
        p.total_harga,
        p.status,
        u.nama,
        pb.status_pembayaran
    FROM penyewaan p
    LEFT JOIN users u ON p.user_id = u.id
    LEFT JOIN pembayaran pb ON pb.penyewaan_id = p.id
    $where
    ORDER BY p.tanggal_pengajuan DESC
");


// Mengambil ringkasan jumlah penyewaan sesuai filter
$ringkasan = $db->sql("
    SELECT
        COUNT(p.id) AS total_transaksi,

        COALESCE(SUM(
            CASE WHEN p.status = 'menunggu'
            THEN 1 ELSE 0 END
        ), 0) AS menunggu,

        COALESCE(SUM(
            CASE WHEN p.status = 'disetujui'
            THEN 1 ELSE 0 END
        ), 0) AS disetujui,

        COALESCE(SUM(
            CASE WHEN p.status = 'berlangsung'
            THEN 1 ELSE 0 END
        ), 0) AS berlangsung,

        COALESCE(SUM(
            CASE WHEN p.status = 'selesai'
            THEN 1 ELSE 0 END
        ), 0) AS selesai,

        COALESCE(SUM(
            CASE WHEN p.status = 'ditolak'
            THEN 1 ELSE 0 END
        ), 0) AS ditolak

    FROM penyewaan p
    $where
");

// Mengambil total pendapatan dari pembayaran lunas
$pendapatan = $db->sql("
    SELECT
        COALESCE(SUM(pb.jumlah_bayar), 0) AS total_pendapatan
    FROM pembayaran pb
    INNER JOIN penyewaan p ON p.id = pb.penyewaan_id
    $where
    AND pb.status_pembayaran = 'lunas'
");

// Menyatukan hasil ringkasan dan pendapatan
$ringkasan = $ringkasan[0] ?? [];

$ringkasan['total_pendapatan'] =
    $pendapatan[0]['total_pendapatan'] ?? 0;

function rupiahLaporan($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function tanggalLaporan($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    return date('d-m-Y', strtotime($tanggal));
}
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Laporan Penyewaan</h3>
            <small class="text-muted">
                Rekapitulasi transaksi penyewaan SIRANI
            </small>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">




            <!-- Ringkasan laporan -->
            <div class="row">

                <?php
                $daftarRingkasan = [
                    ['Total Transaksi', 'total_transaksi'],
                    ['Menunggu', 'menunggu'],
                    ['Disetujui', 'disetujui'],
                    ['Selesai', 'selesai'],
                    ['Berlangsung', 'berlangsung'],
                    ['Ditolak', 'ditolak']
                ];

                foreach ($daftarRingkasan as $item):
                    ?>

                    <div class="col-md-4 col-lg-3 mb-3">
                        <div class="card shadow-sm border">
                            <div class="card-body" style="background-color: #ffffff;">
                                <h6 style="color: #344638;">
                                    <?= $item[0] ?>
                                </h6>

                                <h3 class="mb-0" style="color: #344638;">
                                    <?= (int) ($ringkasan[$item[1]] ?? 0) ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

                <!-- Total pendapatan -->
                <div class="col-md-6 col-lg-6 mb-3">
                    <div class="card shadow-sm border">
                        <div class="card-body" style="background-color: #ffffff;">
                            <h6 style="color: #344638;">
                                Total Pendapatan (Pembayaran Lunas)
                            </h6>

                            <h3 class="mb-0" style="color: #344638;">
                                <?= rupiahLaporan($ringkasan['total_pendapatan'] ?? 0) ?>
                            </h3>
                        </div>
                    </div>
                </div>

            </div>



            <!-- Filter laporan -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Filter Laporan</h5>
                </div>

                <div class="card-body">
                    <form method="GET" action="">
                        <input type="hidden" name="page" value="laporan-penyewaan">

                        <div class="row">

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Awal</label>
                                <input type="date" name="tanggal_awal" class="form-control"
                                    value="<?= htmlspecialchars($tanggalAwal) ?>">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" name="tanggal_akhir" class="form-control"
                                    value="<?= htmlspecialchars($tanggalAkhir) ?>">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status Penyewaan</label>
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <?php
                                    $daftarStatus = [
                                        'menunggu' => 'Menunggu',
                                        'disetujui' => 'Disetujui',
                                        'berlangsung' => 'Berlangsung',
                                        'selesai' => 'Selesai',
                                        'ditolak' => 'Ditolak'
                                    ];

                                    foreach ($daftarStatus as $nilai => $label) {
                                        $selected = ($status == $nilai) ? 'selected' : '';
                                        echo "<option value='$nilai' $selected>$label</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-search"></i> Tampilkan
                                </button>

                                <a href="./?page=laporan-penyewaan" class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel laporan -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Laporan Penyewaan</h5>

                    <button onclick="window.print()" class="btn btn-primary btn-sm">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>No.</th>
                                <th>Kode Sewa</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Total Harga</th>
                                <th>Status Penyewaan</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($dataLaporan)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($dataLaporan as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['kode_sewa']) ?></td>
                                        <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                                        <td><?= tanggalLaporan($row['tanggal_pengajuan']) ?></td>
                                        <td><?= tanggalLaporan($row['tanggal_mulai']) ?></td>
                                        <td><?= tanggalLaporan($row['tanggal_selesai']) ?></td>
                                        <td><?= rupiahLaporan($row['total_harga']) ?></td>
                                        <td>
                                            <?= htmlspecialchars(ucfirst($row['status'])) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(ucfirst($row['status_pembayaran'] ?? 'belum bayar')) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">
                                        Belum ada data penyewaan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</main>

<!-- Pengaturan tampilan saat dicetak -->
<style>
    @media print {

        .app-sidebar,
        .app-header,
        .app-footer,
        .app-content-header,
        .card-header button,
        form,
        .btn {
            display: none !important;
        }

        .app-main,
        .app-content,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        body {
            font-size: 11px;
        }

        table {
            width: 100% !important;
            font-size: 10px;
        }
    }
</style>