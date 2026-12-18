<?php
// Menghitung jumlah seluruh barang
$dataBarang = $db->sql("SELECT COUNT(*) AS total FROM barang");
$jumlahBarang = $dataBarang[0]['total'] ?? 0;

// Menghitung jumlah kategori
$dataKategori = $db->sql("SELECT COUNT(*) AS total FROM kategori");
$jumlahKategori = $dataKategori[0]['total'] ?? 0;

// Menghitung jumlah seluruh penyewaan
$dataPenyewaan = $db->sql("SELECT COUNT(*) AS total FROM penyewaan");
$jumlahPenyewaan = $dataPenyewaan[0]['total'] ?? 0;

// Menghitung jumlah penyewaan yang masih menunggu
$dataMenunggu = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE status = 'menunggu'
");
$jumlahMenunggu = $dataMenunggu[0]['total'] ?? 0;

// Menghitung pembayaran yang menunggu verifikasi
$dataVerifikasi = $db->sql("
    SELECT COUNT(*) AS total
    FROM pembayaran
    WHERE status_pembayaran = 'menunggu_verifikasi'
");
$jumlahVerifikasi = $dataVerifikasi[0]['total'] ?? 0;

// Menghitung jumlah penyewaan yang disetujui
$dataDisetujui = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE status = 'disetujui'
");
$jumlahDisetujui = $dataDisetujui[0]['total'] ?? 0;

// Menghitung jumlah pengumuman
$dataPengumuman = $db->sql("SELECT COUNT(*) AS total FROM pengumuman");
$jumlahPengumuman = $dataPengumuman[0]['total'] ?? 0;

// Menghitung jumlah pengguna
$dataPengguna = $db->sql("SELECT COUNT(*) AS total FROM users");
$jumlahPengguna = $dataPengguna[0]['total'] ?? 0;

// Mengambil lima data penyewaan terbaru beserta informasi pembayaran
$dataTerbaru = $db->sql("
    SELECT
        penyewaan.*,
        users.nama,
        pembayaran.metode_pembayaran,
        pembayaran.status_pembayaran
    FROM penyewaan
    LEFT JOIN users ON penyewaan.user_id = users.id
    LEFT JOIN pembayaran ON penyewaan.id = pembayaran.penyewaan_id
    ORDER BY penyewaan.id DESC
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
                        <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?>!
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

    <!-- Isi halaman dashboard -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- Pengenalan sistem -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold">Dashboard Admin SIRANI</h5>
                    <p class="mb-0">
                        Sistem Informasi Rental Alat dan Busana Seni.
                        Kelola persewaan gamelan, kostum tari,
                        dan perlengkapan seni melalui sistem ini.
                    </p>
                </div>
            </div>

            <!-- Ringkasan data -->
            <div class="row">

                <!-- Total barang -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3><?php echo $jumlahBarang; ?></h3>
                            <p>Total Barang</p>
                        </div>
                        <i class="small-box-icon bi bi-box-seam"></i>
                    </div>
                </div>

                <!-- Total kategori -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3><?php echo $jumlahKategori; ?></h3>
                            <p>Total Kategori</p>
                        </div>
                        <i class="small-box-icon bi bi-tags"></i>
                    </div>
                </div>

                <!-- Total penyewaan -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3><?php echo $jumlahPenyewaan; ?></h3>
                            <p>Total Penyewaan</p>
                        </div>
                        <i class="small-box-icon bi bi-cart-check"></i>
                    </div>
                </div>

                <!-- Pengajuan menunggu -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-danger">
                        <div class="inner">
                            <h3><?php echo $jumlahMenunggu; ?></h3>
                            <p>Menunggu Persetujuan</p>
                        </div>
                        <i class="small-box-icon bi bi-hourglass-split"></i>
                    </div>
                </div>

                <!-- Pembayaran menunggu verifikasi -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-info">
                        <div class="inner">
                            <h3><?php echo $jumlahVerifikasi; ?></h3>
                            <p>Menunggu Verifikasi Pembayaran</p>
                        </div>
                        <i class="small-box-icon bi bi-credit-card"></i>
                    </div>
                </div>

                <!-- Penyewaan disetujui -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3><?php echo $jumlahDisetujui; ?></h3>
                            <p>Penyewaan Disetujui</p>
                        </div>
                        <i class="small-box-icon bi bi-check-circle"></i>
                    </div>
                </div>

                <!-- Total pengguna -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-secondary">
                        <div class="inner">
                            <h3><?php echo $jumlahPengguna; ?></h3>
                            <p>Total Pengguna</p>
                        </div>
                        <i class="small-box-icon bi bi-people"></i>
                    </div>
                </div>

                <!-- Total pengumuman -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-dark">
                        <div class="inner">
                            <h3><?php echo $jumlahPengumuman; ?></h3>
                            <p>Total Pengumuman</p>
                        </div>
                        <i class="small-box-icon bi bi-megaphone"></i>
                    </div>
                </div>

            </div>

            <!-- Tabel penyewaan terbaru -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        Penyewaan Terbaru
                    </h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Sewa</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status Penyewaan</th>
                                <th>Metode Pembayaran</th>
                                <th>Status Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($dataTerbaru)) { ?>
                                <?php $no = 1; ?>

                                <?php foreach ($dataTerbaru as $r) { ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($r['kode_sewa']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($r['nama'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($r['tanggal_pengajuan']); ?>
                                        </td>

                                        <!-- Status penyewaan -->
                                        <td>
                                            <?php
                                            $warnaStatus = [
                                                'menunggu' => 'warning',
                                                'disetujui' => 'success',
                                                'ditolak' => 'danger',
                                                'berlangsung' => 'primary',
                                                'selesai' => 'success',
                                                'dibatalkan' => 'secondary'
                                            ];

                                            $status = $r['status'];
                                            $badgeStatus = $warnaStatus[$status] ?? 'secondary';
                                            ?>

                                            <span class="badge text-bg-<?php echo $badgeStatus; ?>">
                                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                                            </span>
                                        </td>

                                        <!-- Metode pembayaran -->
                                        <td>
                                            <?php
                                            if ($r['metode_pembayaran'] === 'transfer') {
                                                echo 'Transfer Bank';
                                            } elseif ($r['metode_pembayaran'] === 'qris') {
                                                echo 'QRIS';
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>

                                        <!-- Status pembayaran -->
                                        <td>
                                            <?php
                                            $warnaPembayaran = [
                                                'belum_bayar' => 'warning',
                                                'menunggu_verifikasi' => 'info',
                                                'lunas' => 'success',
                                                'ditolak' => 'danger'
                                            ];

                                            $statusBayar = $r['status_pembayaran'] ?? '';
                                            $badgeBayar = $warnaPembayaran[$statusBayar] ?? 'secondary';

                                            $labelBayar = [
                                                'belum_bayar' => 'Belum Bayar',
                                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                'lunas' => 'Lunas',
                                                'ditolak' => 'Ditolak'
                                            ];
                                            ?>

                                            <span class="badge text-bg-<?php echo $badgeBayar; ?>">
                                                <?php echo htmlspecialchars($labelBayar[$statusBayar] ?? '-'); ?>
                                            </span>
                                        </td>

                                        <!-- Tombol detail -->
                                        <td>
                                            <a href="./?page=detail-penyewaan&id=<?php echo (int) $r['id']; ?>"
                                                class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>

                            <?php } else { ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        Belum ada pengajuan penyewaan.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <a href="./?page=penyewaan" class="btn btn-primary btn-sm">
                        Lihat Semua Penyewaan
                    </a>
                </div>
            </div>

            <!-- Informasi sistem -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title fw-bold">Informasi SIRANI</h3>
                </div>

                <div class="card-body">
                    SIRANI merupakan sistem informasi yang digunakan
                    untuk membantu pengelolaan persewaan gamelan,
                    kostum tari, dan perlengkapan seni.

                    <br><br>

                    Melalui halaman admin, pengguna dapat mengelola
                    data barang, kategori, pengguna, penyewaan,
                    dan pengumuman sesuai hak aksesnya.
                </div>
            </div>

        </div>
    </div>
</main>