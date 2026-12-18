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

// Menghitung jumlah pengajuan yang masih menunggu
$dataMenunggu = $db->sql("SELECT COUNT(*) AS total FROM penyewaan WHERE status = 'menunggu'");
$jumlahMenunggu = $dataMenunggu[0]['total'] ?? 0;

// Menghitung jumlah pembayaran yang menunggu verifikasi
$dataVerifikasi = $db->sql("
    SELECT COUNT(*) AS total
    FROM pembayaran
    WHERE status_pembayaran = 'menunggu_verifikasi'
");
$jumlahVerifikasi = $dataVerifikasi[0]['total'] ?? 0;

// Menghitung jumlah penyewaan yang sudah disetujui
$dataDisetujui = $db->sql("
    SELECT COUNT(*) AS total
    FROM penyewaan
    WHERE status = 'disetujui'
");
$jumlahDisetujui = $dataDisetujui[0]['total'] ?? 0;

// Menghitung jumlah pengumuman
$dataPengumuman = $db->sql("SELECT COUNT(*) AS total FROM pengumuman");
$jumlahPengumuman = $dataPengumuman[0]['total'] ?? 0;

/// Mengambil lima data penyewaan terbaru beserta informasi pembayaran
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
                        <?php echo htmlspecialchars($_SESSION['nama']); ?>!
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
                    <h5 class="fw-bold">Dashboard Pengurus SIRANI</h5>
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
                            <p>Pembayaran Menunggu Verifikasi</p>
                        </div>
                        <i class="small-box-icon bi bi-wallet2"></i>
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


                <!-- Total pengumuman -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-secondary">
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

                                        <td>
                                            <?php
                                            $warna = [
                                                'menunggu' => 'warning',
                                                'disetujui' => 'success',
                                                'ditolak' => 'danger',
                                                'berlangsung' => 'primary',
                                                'selesai' => 'success',
                                                'dibatalkan' => 'secondary'
                                            ];

                                            $status = $r['status'];
                                            $badge = $warna[$status] ?? 'secondary';
                                            ?>

                                            <span class="badge text-bg-<?php echo $badge; ?>">
                                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                                            </span>
                                        </td>

                                        <!-- Metode pembayaran -->
                                        <td>
                                            <?php
                                            $metode = $r['metode_pembayaran'] ?? '-';

                                            echo $metode == '-'
                                                ? '-'
                                                : strtoupper(htmlspecialchars($metode));
                                            ?>
                                        </td>

                                        <!-- Status pembayaran -->
                                        <td>
                                            <?php
                                            $statusBayar = $r['status_pembayaran'] ?? 'belum_bayar';

                                            $warnaBayar = [
                                                'belum_bayar' => 'warning',
                                                'menunggu_verifikasi' => 'info',
                                                'lunas' => 'success',
                                                'ditolak' => 'danger'
                                            ];

                                            $badgeBayar = $warnaBayar[$statusBayar] ?? 'secondary';
                                            ?>

                                            <span class="badge text-bg-<?php echo $badgeBayar; ?>">
                                                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $statusBayar))); ?>
                                            </span>
                                        </td>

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

                    Melalui halaman pengurus, pengguna dapat mengelola
                    data barang, kategori, pengguna, penyewaan,
                    dan pengumuman sesuai hak aksesnya.
                </div>
            </div>

        </div>
    </div>
</main>
