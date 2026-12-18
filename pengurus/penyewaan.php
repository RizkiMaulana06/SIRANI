<?php
// Mengambil kata pencarian dan status filter dari URL
$cari = trim($_GET['cari'] ?? '');
$filterStatus = $_GET['status'] ?? '';

// Menyiapkan kondisi pencarian
$kondisiQuery = [];

if ($cari !== '') {
    $cariAman = addslashes($cari);

    $kondisiQuery[] = "(
        penyewaan.kode_sewa LIKE '%$cariAman%'
        OR users.nama LIKE '%$cariAman%'
    )";
}

// Menyiapkan filter status penyewaan
$daftarStatus = [
    'menunggu',
    'disetujui',
    'ditolak',
    'berlangsung',
    'selesai',
    'dibatalkan'
];

if (in_array($filterStatus, $daftarStatus, true)) {
    $kondisiQuery[] = "penyewaan.status = '$filterStatus'";
}

// Menggabungkan kondisi pencarian
$whereQuery = '';

if (!empty($kondisiQuery)) {
    $whereQuery = 'WHERE ' . implode(' AND ', $kondisiQuery);
}

// Mengambil data penyewaan
$dataPenyewaan = $db->sql("
    SELECT
        penyewaan.*,
        users.nama,
        pembayaran.metode_pembayaran,
        pembayaran.status_pembayaran
    FROM penyewaan
    LEFT JOIN users ON penyewaan.user_id = users.id
    LEFT JOIN pembayaran ON penyewaan.id = pembayaran.penyewaan_id
    $whereQuery
    ORDER BY penyewaan.id DESC
");

// Menghitung jumlah transaksi berdasarkan status
$dataRingkasan = $db->sql("
    SELECT status, COUNT(*) AS total
    FROM penyewaan
    GROUP BY status
");

// Menyiapkan jumlah awal setiap status
$ringkasan = [
    'menunggu' => 0,
    'disetujui' => 0,
    'berlangsung' => 0,
    'selesai' => 0,
    'ditolak' => 0,
    'dibatalkan' => 0
];

// Memasukkan hasil perhitungan ke ringkasan
foreach ($dataRingkasan as $r) {
    if (isset($ringkasan[$r['status']])) {
        $ringkasan[$r['status']] = (int)$r['total'];
    }
}
?>

<main class="app-main">
<!-- Judul halaman -->
<div class="app-content-header">
    <div class="container-fluid">
        <h3>Data Penyewaan</h3>
        <p class="text-muted">
            Daftar transaksi penyewaan perlengkapan seni SIRANI.
        </p>
    </div>
</div>

<!-- Isi halaman -->
<div class="app-content">
    <div class="container-fluid">
<!-- Ringkasan jumlah transaksi -->
<div class="row mb-3">

    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card border-warning">
            <div class="card-body">
                <h6 class="text-muted">Menunggu</h6>
                <h3 class="text-warning">
                    <?= $ringkasan['menunggu']; ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <h6 class="text-muted">Disetujui</h6>
                <h3 class="text-success">
                    <?= $ringkasan['disetujui']; ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card border-primary">
            <div class="card-body">
                <h6 class="text-muted">Berlangsung</h6>
                <h3 class="text-primary">
                    <?= $ringkasan['berlangsung']; ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <h6 class="text-muted">Selesai</h6>
                <h3 class="text-success">
                    <?= $ringkasan['selesai']; ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card border-danger">
            <div class="card-body">
                <h6 class="text-muted">Ditolak</h6>
                <h3 class="text-danger">
                    <?= $ringkasan['ditolak']; ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-2 mb-3">
        <div class="card border-secondary">
            <div class="card-body">
                <h6 class="text-muted">Dibatalkan</h6>
                <h3 class="text-secondary">
                    <?= $ringkasan['dibatalkan']; ?>
                </h3>
            </div>
        </div>
    </div>

</div>
        <div class="card">

            <!-- Header tabel -->
            <div class="card-header">
                <h3 class="card-title">
                    Daftar Transaksi Penyewaan
                </h3>
            </div>

<!-- Form pencarian dan filter transaksi -->
<div class="card-body border-bottom">
    <form method="GET" action="">
        <input type="hidden" name="page" value="penyewaan">

        <div class="row g-2">

            <div class="col-md-5">
                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari kode sewa atau nama pelanggan..."
                    value="<?= htmlspecialchars($cari); ?>"
                >
            </div>

            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status Penyewaan</option>

                    <?php foreach ($daftarStatus as $statusPilihan) : ?>
                        <option
                            value="<?= $statusPilihan; ?>"
                            <?= $filterStatus == $statusPilihan ? 'selected' : ''; ?>
                        >
                            <?= ucfirst($statusPilihan); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-search"></i> Cari
                </button>

                <a href="./?page=penyewaan" class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

            <!-- Tabel transaksi -->
            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">
                    <thead>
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
<th>Tanggal Pengembalian</th>
<th>Kondisi Barang</th>
<th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($dataPenyewaan)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataPenyewaan as $p) : ?>

                                <?php
                                // Menentukan warna berdasarkan status penyewaan
                                $status = $p['status'];
                                $warna = 'secondary';

                                if ($status == 'menunggu') {
                                    $warna = 'warning';
                                } elseif ($status == 'disetujui') {
                                    $warna = 'success';
                                } elseif ($status == 'ditolak') {
                                    $warna = 'danger';
                                } elseif ($status == 'berlangsung') {
                                    $warna = 'primary';
                                } elseif ($status == 'selesai') {
                                    $warna = 'success';
                                } elseif ($status == 'dibatalkan') {
                                    $warna = 'secondary';
                                }
                                ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($p['kode_sewa']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['nama'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['tanggal_pengajuan']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['tanggal_mulai']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p['tanggal_selesai']); ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format(
                                            (float)$p['total_harga'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </td>

                                    <td>
                                        <span class="badge text-bg-<?= $warna; ?>">
                                            <?= ucfirst(htmlspecialchars($status)); ?>
                                        </span>
                                    </td>

                                    <!-- Menampilkan status pembayaran -->
<td>
    <?php
    $statusBayar = $p['status_pembayaran'] ?? 'belum_bayar';

    $warnaBayar = 'secondary';

    if ($statusBayar == 'belum_bayar') {
        $warnaBayar = 'warning';
    } elseif ($statusBayar == 'menunggu_verifikasi') {
        $warnaBayar = 'info';
    } elseif ($statusBayar == 'lunas') {
        $warnaBayar = 'success';
    } elseif ($statusBayar == 'ditolak') {
        $warnaBayar = 'danger';
    }
    ?>

    <span class="badge text-bg-<?= $warnaBayar; ?>">
        <?= ucfirst(str_replace('_', ' ', $statusBayar)); ?>
    </span>
</td>

<!-- Menampilkan tanggal pengembalian -->
<td>
    <?= !empty($p['tanggal_pengembalian'])
        ? date('d-m-Y H:i', strtotime($p['tanggal_pengembalian']))
        : '-'; ?>
</td>

<!-- Menampilkan kondisi barang saat dikembalikan -->
<td>
    <?php
    $kondisiBarang = $p['kondisi_pengembalian'] ?? '';

    if ($kondisiBarang == 'baik') {
        echo '<span class="badge text-bg-success">Baik</span>';
    } elseif ($kondisiBarang == 'rusak_ringan') {
        echo '<span class="badge text-bg-warning">Rusak Ringan</span>';
    } elseif ($kondisiBarang == 'rusak_berat') {
        echo '<span class="badge text-bg-danger">Rusak Berat</span>';
    } else {
        echo '-';
    }
    ?>
</td>

                                    <!-- Tombol melihat detail transaksi -->
                                    <td>
                                        <a
                                            href="./?page=detail-penyewaan&id=<?= (int)$p['id']; ?>"
                                            class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="12" class="text-center">
                                    Belum ada transaksi penyewaan.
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
