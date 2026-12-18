<?php
// Mengambil data barang beserta kategori
$dataBarang = $db->sql("
    SELECT
        barang.*,
        kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori ON barang.kategori_id = kategori.id
    ORDER BY barang.id DESC
");



$dataJadwal = $db->sql("
    SELECT
        d.barang_id,
        d.jumlah,
        p.tanggal_mulai,
        p.tanggal_selesai
    FROM detail_penyewaan d
    JOIN penyewaan p
        ON p.id = d.penyewaan_id
    LEFT JOIN pembayaran b
        ON b.penyewaan_id = p.id
    WHERE p.tanggal_selesai >= CURDATE()
    AND (
        p.status IN ('disetujui', 'berlangsung')
        OR (
            p.status = 'menunggu'
            AND (
                b.status_pembayaran IN ('menunggu_verifikasi', 'lunas')
                OR (
                    b.status_pembayaran = 'belum_bayar'
                    AND p.batas_pembayaran IS NOT NULL
                    AND p.batas_pembayaran > NOW()
                )
            )
        )
    )
    ORDER BY p.tanggal_mulai ASC
");
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Katalog Barang</h3>
                    <p class="text-muted mb-0">
                        Temukan perlengkapan seni yang ingin kamu sewa.
                    </p>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item active">Katalog</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi halaman -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- Informasi katalog -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle fs-3 text-success me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-1">
                                Informasi Persewaan
                            </h6>
                            <p class="text-muted mb-0">
                                Pilih barang sesuai kebutuhan dan periksa
                                ketersediaan stok sebelum mengajukan penyewaan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar barang -->
            <div class="row">

                <?php if (!empty($dataBarang)): ?>

                    <?php foreach ($dataBarang as $b): ?>

                        <?php
                        // Mengambil jadwal khusus untuk barang ini
                        $jadwalBarang = array_values(array_filter(
                            $dataJadwal,
                            function ($jadwal) use ($b) {
                                return (int) $jadwal['barang_id'] === (int) $b['id'];
                            }
                        ));

                        // Menghitung jumlah seluruh jadwal
                        $jumlahJadwal = count($jadwalBarang);

                        // Menghitung jumlah barang yang sedang disewa hari ini
                        $tanggalHariIni = date('Y-m-d');
                        $jumlahDisewaSekarang = 0;

                        foreach ($jadwalBarang as $jadwal) {
                            if (
                                $jadwal['tanggal_mulai'] <= $tanggalHariIni &&
                                $jadwal['tanggal_selesai'] >= $tanggalHariIni
                            ) {
                                $jumlahDisewaSekarang += (int) $jadwal['jumlah'];
                            }
                        }

                        // Menghitung stok yang masih tersedia hari ini
                        $stokTersediaSekarang = max(
                            0,
                            (int) $b['stok'] - $jumlahDisewaSekarang
                        );

                        // Membuat ID modal berbeda untuk setiap barang
                        $idModal = 'jadwalModal' . (int) $b['id'];

                        // Menentukan foto barang
                        $fotoBarang = !empty($b['foto'])
                            ? '../assets/img2/barang/' . rawurlencode(basename($b['foto']))
                            : '';
                        ?>

                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">

                            <div class="card h-100 shadow-sm">

                                <!-- Foto barang -->
                                <?php if (!empty($b['foto'])): ?>

                                    <img src="<?= htmlspecialchars($fotoBarang); ?>" class="card-img-top"
                                        alt="<?= htmlspecialchars($b['nama_barang']); ?>" style="height: 190px; object-fit: cover;">

                                <?php else: ?>

                                    <div class="bg-light d-flex flex-column
                                                align-items-center justify-content-center" style="height: 190px;">
                                        <i class="bi bi-image fs-1 text-secondary"></i>
                                        <small class="text-muted">
                                            Foto belum tersedia
                                        </small>
                                    </div>

                                <?php endif; ?>

                                <!-- Informasi barang -->
                                <div class="card-body d-flex flex-column">

                                    <span class="badge text-bg-light border
                                                 align-self-start mb-2">
                                        <?= htmlspecialchars(
                                            $b['nama_kategori'] ?? 'Umum'
                                        ); ?>
                                    </span>

                                    <h5 class="fw-bold mb-2">
                                        <?= htmlspecialchars($b['nama_barang']); ?>
                                    </h5>

                                    <p class="text-muted small mb-2">
                                        <?= htmlspecialchars(
                                            $b['deskripsi'] ?: 'Belum ada deskripsi barang.'
                                        ); ?>
                                    </p>

                                    <!-- Kondisi barang -->
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            Kondisi Barang
                                        </small>
                                        <div>
                                            <?= htmlspecialchars($b['kondisi'] ?? '-'); ?>
                                        </div>
                                    </div>

                                    <!-- Informasi stok -->
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            Stok Total
                                        </small>
                                        <div class="mb-2">
                                            <span class="badge text-bg-secondary">
                                                <?= (int) $b['stok']; ?> Unit
                                            </span>
                                        </div>

                                        <small class="text-muted">
                                            Stok Tersedia Saat Ini
                                        </small>
                                        <div>
                                            <?php if ($stokTersediaSekarang > 0): ?>

                                                <span class="badge text-bg-success">
                                                    <?= $stokTersediaSekarang; ?> Unit
                                                </span>

                                            <?php else: ?>

                                                <span class="badge text-bg-danger">
                                                    Stok Sedang Disewa / Habis
                                                </span>

                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Jadwal penyewaan barang -->
                                    <div class="mb-3">

                                        <small class="text-muted fw-bold">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            Jadwal Penyewaan
                                        </small>

                                        <?php if ($jumlahJadwal > 0): ?>

                                            <div class="mt-1">

                                                <!-- Menampilkan maksimal 2 jadwal -->
                                                <?php foreach (array_slice($jadwalBarang, 0, 2) as $jadwal): ?>

                                                    <div class="small border rounded p-2 mb-1">

                                                        <span class="text-danger fw-semibold">
                                                            <?= date('d/m/Y', strtotime($jadwal['tanggal_mulai'])); ?>
                                                            -
                                                            <?= date('d/m/Y', strtotime($jadwal['tanggal_selesai'])); ?>
                                                        </span>

                                                        <br>

                                                        <span class="text-muted">
                                                            <?= (int) $jadwal['jumlah']; ?> unit disewa
                                                        </span>

                                                    </div>

                                                <?php endforeach; ?>

                                                <!-- Tombol melihat semua jadwal -->
                                                <?php if ($jumlahJadwal > 2): ?>

                                                    <button type="button"
                                                        class="btn btn-link btn-sm p-0 text-success text-decoration-none"
                                                        data-bs-toggle="modal" data-bs-target="#<?= $idModal; ?>">

                                                        Lihat Semua Jadwal
                                                        (<?= $jumlahJadwal - 2; ?> lainnya)
                                                        <i class="bi bi-chevron-down"></i>

                                                    </button>

                                                <?php endif; ?>

                                            </div>

                                            <!-- Modal seluruh jadwal -->
                                            <?php if ($jumlahJadwal > 2): ?>

                                                <div class="modal fade" id="<?= $idModal; ?>" tabindex="-1"
                                                    aria-labelledby="<?= $idModal; ?>Label" aria-hidden="true">

                                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

                                                        <div class="modal-content">

                                                            <div class="modal-header">

                                                                <h5 class="modal-title" id="<?= $idModal; ?>Label">

                                                                    <i class="bi bi-calendar3 me-2"></i>
                                                                    Jadwal Penyewaan
                                                                </h5>

                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Tutup">
                                                                </button>

                                                            </div>

                                                            <div class="modal-body">

                                                                <p class="text-muted small">
                                                                    Daftar jadwal penyewaan
                                                                    <?= htmlspecialchars($b['nama_barang']); ?>.
                                                                </p>

                                                                <?php foreach ($jadwalBarang as $no => $jadwal): ?>

                                                                    <div class="border rounded p-3 mb-2">

                                                                        <div class="d-flex justify-content-between align-items-center mb-2">

                                                                            <strong>
                                                                                Jadwal <?= $no + 1; ?>
                                                                            </strong>

                                                                            <span class="badge text-bg-danger">
                                                                                <?= (int) $jadwal['jumlah']; ?> Unit
                                                                            </span>

                                                                        </div>

                                                                        <div class="small">
                                                                            <i class="bi bi-calendar-event me-1"></i>

                                                                            <?= date('d/m/Y', strtotime($jadwal['tanggal_mulai'])); ?>

                                                                            sampai

                                                                            <?= date('d/m/Y', strtotime($jadwal['tanggal_selesai'])); ?>
                                                                        </div>

                                                                    </div>

                                                                <?php endforeach; ?>

                                                            </div>

                                                            <div class="modal-footer">

                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                    Tutup
                                                                </button>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            <div class="mt-1">
                                                <span class="badge text-bg-success">
                                                    Belum ada jadwal penyewaan
                                                </span>
                                            </div>

                                        <?php endif; ?>

                                    </div>

                                    <!-- Harga dan tombol sewa -->
                                    <div class="mt-auto">

                                        <div class="border-top pt-3 mb-3">
                                            <small class="text-muted">
                                                Harga Sewa / Hari
                                            </small>

                                            <h5 class="fw-bold text-success mb-0">
                                                Rp <?= number_format(
                                                    (float) $b['harga_sewa'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </h5>
                                        </div>

                                        <?php if ((int) $b['stok'] > 0): ?>

                                            <a href="./?page=form-sewa&id=<?= (int) $b['id']; ?>" class="btn btn-success w-100">
                                                <i class="bi bi-cart-plus me-1"></i>
                                                Sewa Barang
                                            </a>

                                        <?php else: ?>

                                            <button class="btn btn-secondary w-100" disabled>
                                                <i class="bi bi-x-circle me-1"></i>
                                                Tidak Tersedia
                                            </button>

                                        <?php endif; ?>

                                    </div>

                                </div>
                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-box-seam fs-1 text-muted"></i>

                                <h5 class="mt-3">
                                    Belum Ada Barang
                                </h5>

                                <p class="text-muted mb-0">
                                    Saat ini belum ada barang yang ditambahkan
                                    oleh pengurus SIRANI.
                                </p>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>

</main>