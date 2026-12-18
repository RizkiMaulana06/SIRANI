<?php
// Mengambil kata pencarian dan status filter dari URL
$cari = trim($_GET['cari'] ?? '');
$filterStatus = $_GET['status'] ?? '';

// Daftar status penyewaan
$daftarStatus = [
    'menunggu',
    'disetujui',
    'ditolak',
    'berlangsung',
    'selesai',
    'dibatalkan'
];

// Menyiapkan kondisi pencarian
$kondisiQuery = [];

if ($cari !== '') {
    $cariAman = addslashes($cari);

    $kondisiQuery[] = "(
        penyewaan.kode_sewa LIKE '%$cariAman%'
        OR users.nama LIKE '%$cariAman%'
    )";
}

// Menyiapkan filter status
if (in_array($filterStatus, $daftarStatus, true)) {
    $kondisiQuery[] = "penyewaan.status = '$filterStatus'";
}

// Menggabungkan kondisi pencarian
$whereQuery = '';

if (!empty($kondisiQuery)) {
    $whereQuery = 'WHERE ' . implode(' AND ', $kondisiQuery);
}

// Mengambil data penyewaan beserta pelanggan dan pembayaran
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

                <!-- Menunggu -->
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

                <!-- Disetujui -->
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

                <!-- Berlangsung -->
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

                <!-- Selesai -->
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

                <!-- Ditolak -->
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

                <!-- Dibatalkan -->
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

            <!-- Daftar transaksi -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        Daftar Transaksi Penyewaan
                    </h3>
                </div>

                <!-- Form pencarian dan filter -->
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
                                    <option value="">
                                        Semua Status Penyewaan
                                    </option>

                                    <?php foreach ($daftarStatus as $statusPilihan) : ?>
                                        <option
                                            value="<?= $statusPilihan; ?>"
                                            <?= $filterStatus === $statusPilihan ? 'selected' : ''; ?>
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

                    <table class="table table-bordered table-striped table-hover">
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
                                <th>Metode Pembayaran</th>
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
                                    // Menentukan warna status penyewaan
                                    $status = $p['status'];

                                    $warna = [
                                        'menunggu' => 'warning',
                                        'disetujui' => 'success',
                                        'ditolak' => 'danger',
                                        'berlangsung' => 'primary',
                                        'selesai' => 'success',
                                        'dibatalkan' => 'secondary'
                                    ];

                                    $badgeStatus = $warna[$status] ?? 'secondary';

                                    // Menentukan warna status pembayaran
                                    $statusBayar = $p['status_pembayaran'] ?? 'belum_bayar';

                                    $warnaBayar = [
                                        'belum_bayar' => 'warning',
                                        'menunggu_verifikasi' => 'info',
                                        'lunas' => 'success',
                                        'ditolak' => 'danger'
                                    ];

                                    $badgeBayar = $warnaBayar[$statusBayar] ?? 'secondary';

                                    // Mengambil kondisi barang
                                    $kondisiBarang = $p['kondisi_pengembalian'] ?? '';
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

                                        <!-- Status penyewaan -->
                                        <td>
                                            <span class="badge text-bg-<?= $badgeStatus; ?>">
                                                <?= htmlspecialchars(ucfirst($status)); ?>
                                            </span>
                                        </td>

                                        <!-- Metode pembayaran -->
                                        <td>
                                            <?php
                                            if ($p['metode_pembayaran'] === 'transfer') {
                                                echo 'Transfer Bank';
                                            } elseif ($p['metode_pembayaran'] === 'qris') {
                                                echo 'QRIS';
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>

                                        <!-- Status pembayaran -->
                                        <td>
                                            <?php
                                            $labelBayar = [
                                                'belum_bayar' => 'Belum Bayar',
                                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                'lunas' => 'Lunas',
                                                'ditolak' => 'Ditolak'
                                            ];
                                            ?>

                                            <span class="badge text-bg-<?= $badgeBayar; ?>">
                                                <?= htmlspecialchars($labelBayar[$statusBayar] ?? '-'); ?>
                                            </span>
                                        </td>

                                        <!-- Tanggal pengembalian -->
                                        <td>
                                            <?= !empty($p['tanggal_pengembalian'])
                                                ? date('d-m-Y H:i', strtotime($p['tanggal_pengembalian']))
                                                : '-'; ?>
                                        </td>

                                        <!-- Kondisi barang -->
                                        <td>
                                            <?php if ($kondisiBarang === 'baik') : ?>
                                                <span class="badge text-bg-success">Baik</span>
                                            <?php elseif ($kondisiBarang === 'rusak_ringan') : ?>
                                                <span class="badge text-bg-warning">Rusak Ringan</span>
                                            <?php elseif ($kondisiBarang === 'rusak_berat') : ?>
                                                <span class="badge text-bg-danger">Rusak Berat</span>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <!-- Tombol detail -->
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
                                    <td colspan="13" class="text-center">
                                        Tidak ada transaksi penyewaan.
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
