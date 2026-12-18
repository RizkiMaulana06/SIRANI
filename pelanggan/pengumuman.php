<?php
// Mengambil seluruh pengumuman terbaru
$dataPengumuman = $db->sql("
    SELECT *
    FROM pengumuman
    ORDER BY waktu DESC
");
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Pengumuman</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item active">Pengumuman</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi halaman -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="mb-3">
                <p class="text-muted">
                    Informasi terbaru mengenai persewaan dan kegiatan
                    perlengkapan seni dari pengurus SIRANI.
                </p>
            </div>

            <?php if (!empty($dataPengumuman)): ?>

                <div class="row">

                    <?php foreach ($dataPengumuman as $p): ?>

                        <div class="col-lg-6 mb-3">
                            <div class="card h-100">

                                <?php if (!empty($p['gambar'])): ?>
                                    <img src="../assets/img2/<?= htmlspecialchars($p['gambar']); ?>" class="card-img-top"
                                        alt="Gambar pengumuman" style="max-height: 250px; object-fit: cover;">
                                <?php endif; ?>

                                <div class="card-body">

                                    <h5 class="card-title fw-bold mb-2">
                                        <?= htmlspecialchars($p['judul']); ?>
                                    </h5>

                                    <small class="text-muted d-block mb-3">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?= date(
                                            'd-m-Y H:i',
                                            strtotime($p['waktu'])
                                        ); ?>
                                    </small>

                                    <p class="card-text">
                                        <?= nl2br(htmlspecialchars($p['isipengumuman'])); ?>
                                    </p>

                                </div>

                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-megaphone fs-1 text-muted"></i>

                        <h5 class="mt-3">
                            Belum Ada Pengumuman
                        </h5>

                        <p class="text-muted mb-0">
                            Saat ini belum ada informasi yang diterbitkan
                            oleh pengurus SIRANI.
                        </p>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>

</main>