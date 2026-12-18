<?php
// Memanggil koneksi database
require_once "config.php";

// Membuat objek database
$db = new Database();

// Mengambil seluruh data pengumuman
$dataPengumuman = $db->sql("
    SELECT
        id,
        judul,
        isipengumuman,
        waktu,
        gambar
    FROM pengumuman
    ORDER BY waktu DESC
");

// Mengubah tanggal menjadi format Indonesia
function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    ];

    $waktu = strtotime($tanggal);

    if (!$waktu) {
        return "-";
    }

    return date("d", $waktu) . " " .
        $bulan[(int) date("n", $waktu)] . " " .
        date("Y", $waktu);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" href="assets/img/SR.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengumuman | SIRANI</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="assets/kelly/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="assets/kelly/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <!-- AOS -->
    <link href="assets/kelly/vendor/aos/aos.css" rel="stylesheet">

    <!-- CSS Template -->
    <link href="assets/kelly/css/main.css" rel="stylesheet">

    <!-- CSS Khusus SIRANI -->
    <link href="assets/custom/css/style.css" rel="stylesheet">

    <style>
        /* Kartu pengumuman */
        .announcement-card {
            height: 100%;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e5e5e5;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .announcement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.10);
        }

        /* Foto pengumuman */
        .announcement-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
        }

        /* Jika foto tidak tersedia */
        .announcement-no-image {
            height: 230px;
            background: #F0EBDD;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #174D3A;
        }

        .announcement-no-image i {
            font-size: 48px;
        }

        /* Isi kartu */
        .announcement-body {
            padding: 24px;
        }

        .announcement-date {
            color: #B18A55;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .announcement-card h3 {
            color: #174D3A;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .announcement-content {
            color: #555;
            font-size: 14px;
            line-height: 1.8;
            white-space: normal;
        }

        /* Pengumuman kosong */
        .announcement-empty {
            background: #fff;
            border-radius: 14px;
            padding: 50px 20px;
            border: 1px solid #e5e5e5;
        }

        .announcement-empty i {
            font-size: 55px;
            color: #174D3A;
        }
    </style>

</head>

<body class="index-page">

    <!-- HEADER -->
    <header id="header" class="header d-flex align-items-center sticky-top">

        <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

            <a href="index.php" class="logo d-flex align-items-center">
                <h1 class="sitename">SIRANI</h1>
            </a>

            <nav id="navmenu" class="navmenu">

                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="katalog.php">Katalog</a></li>
                    <li><a href="tentang.php">Tentang Kami</a></li>
                    <li><a href="pengumuman.php" class="active">Pengumuman</a></li>
                    <li><a href="auth/login.php">Login</a></li>
                </ul>

                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

            </nav>

        </div>

    </header>
    <!-- END HEADER -->


    <main class="main">

        <!-- JUDUL HALAMAN -->
        <section class="announcement-hero">

            <div class="container text-center">

                <p>INFORMASI TERBARU</p>

                <h2>Pengumuman SIRANI</h2>

                <div class="announcement-line"></div>

                <span>
                    Informasi dan pemberitahuan seputar layanan persewaan seni.
                </span>

            </div>

        </section>


        <!-- DAFTAR PENGUMUMAN -->
        <section class="announcement-section section">

            <div class="container">

                <div class="section-title text-center" data-aos="fade-up">

                    <h2>Daftar Pengumuman</h2>

                    <p>
                        Simak informasi terbaru yang diterbitkan oleh pengelola SIRANI.
                    </p>

                </div>

                <?php if (!empty($dataPengumuman)) : ?>

                    <div class="row gy-4">

                        <?php foreach ($dataPengumuman as $pengumuman) : ?>

                            <?php
                            // Menentukan alamat foto pengumuman
                            $fotoPengumuman = '';

                            if (!empty($pengumuman['gambar'])) {
                                $fotoPengumuman =
                                    'assets/img2/' .
                                    rawurlencode(basename($pengumuman['gambar']));
                            }
                            ?>

                            <div class="col-lg-6 col-md-6" data-aos="fade-up">

                                <article class="announcement-card">

                                    <!-- Foto pengumuman -->
                                    <?php if (!empty($fotoPengumuman)) : ?>

                                        <img
                                            src="<?= htmlspecialchars($fotoPengumuman, ENT_QUOTES, 'UTF-8'); ?>"
                                            class="announcement-image"
                                            alt="<?= htmlspecialchars($pengumuman['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                                        >

                                    <?php else : ?>

                                        <div class="announcement-no-image">
                                            <i class="bi bi-megaphone"></i>
                                            <small>Foto belum tersedia</small>
                                        </div>

                                    <?php endif; ?>


                                    <div class="announcement-body">

                                        <!-- Tanggal pengumuman -->
                                        <div class="announcement-date">

                                            <i class="bi bi-calendar-event me-1"></i>

                                            <?= htmlspecialchars(
                                                tanggalIndonesia($pengumuman['waktu']),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </div>

                                        <!-- Judul pengumuman -->
                                        <h3>
                                            <?= htmlspecialchars(
                                                $pengumuman['judul'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </h3>

                                        <!-- Isi pengumuman -->
                                        <div class="announcement-content">

                                            <?= nl2br(
                                                htmlspecialchars(
                                                    $pengumuman['isipengumuman'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                )
                                            ); ?>

                                        </div>

                                    </div>

                                </article>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else : ?>

                    <!-- Jika belum ada pengumuman -->
                    <div class="announcement-empty text-center">

                        <i class="bi bi-megaphone"></i>

                        <h3 class="mt-3">Belum Ada Pengumuman</h3>

                        <p class="text-muted mb-0">
                            Saat ini belum ada informasi yang diterbitkan.
                            Silakan kunjungi halaman ini kembali nanti.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <?php include "footer.php"; ?>


    <!-- JavaScript Bootstrap -->
    <script src="assets/kelly/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript AOS -->
    <script src="assets/kelly/vendor/aos/aos.js"></script>

    <!-- JavaScript Template -->
    <script src="assets/kelly/js/main.js"></script>

    <script>
        // Mengaktifkan animasi saat elemen muncul di layar
        AOS.init({
            duration: 800,
            once: true
        });
    </script>

</body>
</html>
