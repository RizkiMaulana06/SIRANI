<?php
// Mengambil ID dan nama pelanggan yang sedang login
$idPelanggan = (int) ($_SESSION['id'] ?? 0);
$namaPelanggan = $_SESSION['nama'] ?? 'Pelanggan';

// Menghitung seluruh penyewaan milik pelanggan
$dataTotal = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE user_id = $idPelanggan
");
$jumlahPenyewaan = $dataTotal[0]['total'] ?? 0;

// Menghitung pengajuan yang masih menunggu persetujuan
$dataMenunggu = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE user_id = $idPelanggan
    AND status = 'menunggu'
");
$jumlahMenunggu = $dataMenunggu[0]['total'] ?? 0;

// Menghitung penyewaan yang disetujui
$dataDisetujui = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE user_id = $idPelanggan
    AND status = 'disetujui'
");
$jumlahDisetujui = $dataDisetujui[0]['total'] ?? 0;

// Menghitung penyewaan yang sudah selesai
$dataSelesai = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE user_id = $idPelanggan
    AND status = 'selesai'
");
$jumlahSelesai = $dataSelesai[0]['total'] ?? 0;

// Mengambil lima riwayat penyewaan terbaru
$dataTerbaru = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE user_id = $idPelanggan
    ORDER BY id DESC
    LIMIT 5
");
?>

<main class="app-main">

    <!-- Judul halaman dashboard -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        Selamat Datang,
                        <?= htmlspecialchars($namaPelanggan); ?>!
                    </h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">SIRANI</li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi dashboard -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- Pengenalan sistem -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold">
                        Dashboard Pelanggan SIRANI
                    </h5>

                    <p class="mb-0">
                        Selamat datang di SIRANI (Sistem Informasi
                        Rental Alat dan Busana Seni). Melalui halaman
                        ini, kamu dapat melihat katalog barang,
                        melakukan penyewaan, dan memantau status
                        pengajuan penyewaan.
                    </p>
                </div>
            </div>

            <!-- Ringkasan penyewaan -->
            <div class="row">

                <!-- Total penyewaan -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3><?= $jumlahPenyewaan; ?></h3>
                            <p>Total Penyewaan</p>
                        </div>
                        <i class="small-box-icon bi bi-cart-check"></i>
                    </div>
                </div>

                <!-- Menunggu persetujuan -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3><?= $jumlahMenunggu; ?></h3>
                            <p>Menunggu Persetujuan</p>
                        </div>
                        <i class="small-box-icon bi bi-hourglass-split"></i>
                    </div>
                </div>

                <!-- Penyewaan disetujui -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3><?= $jumlahDisetujui; ?></h3>
                            <p>Penyewaan Disetujui</p>
                        </div>
                        <i class="small-box-icon bi bi-check-circle"></i>
                    </div>
                </div>

                <!-- Penyewaan selesai -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-info">
                        <div class="inner">
                            <h3><?= $jumlahSelesai; ?></h3>
                            <p>Penyewaan Selesai</p>
                        </div>
                        <i class="small-box-icon bi bi-clipboard-check"></i>
                    </div>
                </div>

            </div>


            <!-- Pengumuman terbaru -->
            <div class="card mb-4">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="bi bi-megaphone me-2"></i>
                        Pengumuman Terbaru
                    </h3>

                    <div class="card-tools">
                        <a href="./?page=pengumuman" class="btn btn-primary btn-sm">
                            Lihat Semua
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <?php
                    // Mengambil lima pengumuman terbaru
                    $dataPengumuman = $db->sql("
                SELECT *
                FROM pengumuman
                ORDER BY waktu DESC
                LIMIT 5
            ");
                    ?>

                    <?php if (!empty($dataPengumuman)): ?>

                        <?php foreach ($dataPengumuman as $p): ?>

                            <div class="border-bottom pb-3 mb-3">

                                <h6 class="fw-bold mb-1">
                                    <?= htmlspecialchars($p['judul']); ?>
                                </h6>

                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= htmlspecialchars($p['waktu']); ?>
                                </small>

                                <p class="mb-0 mt-2">
                                    <?= nl2br(htmlspecialchars($p['isipengumuman'])); ?>
                                </p>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="text-center text-muted py-4">
                            <i class="bi bi-megaphone fs-1 d-block mb-2"></i>
                            Belum ada pengumuman terbaru.
                        </div>

                    <?php endif; ?>

                </div>
            </div>


            <!-- Riwayat penyewaan terbaru -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Penyewaan Terbaru
                    </h3>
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
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($dataTerbaru)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($dataTerbaru as $r): ?>

                                    <?php
                                    // Menentukan warna berdasarkan status
                                    $warna = [
                                        'menunggu' => 'warning',
                                        'disetujui' => 'success',
                                        'ditolak' => 'danger',
                                        'berlangsung' => 'primary',
                                        'selesai' => 'info',
                                        'dibatalkan' => 'secondary'
                                    ];

                                    $status = $r['status'];
                                    $badge = $warna[$status] ?? 'secondary';
                                    ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($r['kode_sewa']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($r['tanggal_pengajuan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($r['tanggal_mulai']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($r['tanggal_selesai']); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format(
                                                (float) $r['total_harga'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </td>

                                        <td>
                                            <span class="badge text-bg-<?= $badge; ?>">
                                                <?= htmlspecialchars(ucfirst($status)); ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Kamu belum memiliki riwayat penyewaan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <a href="./?page=riwayat-penyewaan" class="btn btn-primary btn-sm">
                        Lihat Semua Riwayat
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Informasi sistem -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Informasi SIRANI
                    </h3>
                </div>

                <div class="card-body">
                    SIRANI menyediakan layanan persewaan gamelan,
                    kostum tari, dan perlengkapan seni.

                    <br><br>

                    Pastikan kamu memeriksa ketersediaan barang
                    dan tanggal penyewaan sebelum mengajukan
                    permintaan. Status pengajuan dapat dipantau
                    melalui menu Riwayat Penyewaan.
                </div>
            </div>

        </div>
    </div>

</main>