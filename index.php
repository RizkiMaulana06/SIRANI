<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIRANI | Persewaan Perlengkapan Seni</title>

    <meta name="description"
        content="SIRANI merupakan sistem informasi persewaan gamelan, kostum tari, dan perlengkapan seni.">

    <link rel="icon" href="assets/img/SR.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link href="assets/kelly/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="assets/kelly/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <!-- AOS -->
    <link href="assets/kelly/vendor/aos/aos.css" rel="stylesheet">

    <!-- Kelly CSS -->
    <link href="assets/kelly/css/main.css" rel="stylesheet">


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
                    <li>
                        <a href="index.php" class="active">Beranda</a>
                    </li>

                    <li>
                        <a href="katalog.php">Katalog</a>
                    </li>

                    <li>
                        <a href="tentang.php">Tentang Kami</a>
                    </li>

                    <li>
                        <a href="pengumuman.php">Pengumuman</a>
                    </li>

                    <li>
                        <a href="auth/login.php" class="login-link">
                            Login
                        </a>
                    </li>
                </ul>

                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

            </nav>

        </div>

    </header>
    <!-- END HEADER -->


    <main class="main">

        <!-- HERO SECTION -->
        <section id="hero" class="hero section">

            <img src="assets/img/gamelan.jpg" alt="Perlengkapan seni tradisional Indonesia">

            <div class="container text-center" data-aos="zoom-out">

                <div class="row justify-content-center">

                    <div class="col-lg-9">

                        <p class="hero-subtitle">
                            SISTEM INFORMASI RENTAL ALAT DAN BUSANA SENI
                        </p>

                        <h2>SIRANI</h2>

                        <p class="hero-description">
                            Solusi Persewaan Gamelan, Kostum Tari,
                            dan Perlengkapan Seni.
                        </p>

                        <a href="katalog.php" class="btn-get-started">
                            Lihat Katalog
                        </a>

                    </div>

                </div>

            </div>

        </section>
        <!-- END HERO SECTION -->


        <!-- KATEGORI -->
        <section id="kategori" class="section">

            <div class="container section-title" data-aos="fade-up">

                <h2>Kategori Persewaan</h2>

                <p>
                    Temukan berbagai perlengkapan seni yang tersedia
                    untuk mendukung kegiatan dan pertunjukan seni.
                </p>

            </div>

            <div class="container">

                <div class="row gy-4">

                    <!-- GAMELAN -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">

                        <div class="category-card">

                            <div class="category-icon">
                                <i class="bi bi-music-note-beamed"></i>
                            </div>

                            <h3>Gamelan</h3>

                            <p>
                                Berbagai perlengkapan gamelan
                                untuk kegiatan latihan maupun
                                pertunjukan karawitan.
                            </p>

                            <a href="katalog.php" class="category-link">
                                Lihat Katalog
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>


                    <!-- KOSTUM TARI -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">

                        <div class="category-card">

                            <div class="category-icon">
                                <i class="bi bi-person-standing"></i>
                            </div>

                            <h3>Kostum Tari</h3>

                            <p>
                                Berbagai pilihan kostum tari
                                tradisional untuk kebutuhan
                                latihan dan pementasan.
                            </p>

                            <a href="katalog.php" class="category-link">
                                Lihat Katalog
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>


                    <!-- PERLENGKAPAN SENI -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">

                        <div class="category-card">

                            <div class="category-icon">
                                <i class="bi bi-stars"></i>
                            </div>

                            <h3>Perlengkapan Seni</h3>

                            <p>
                                Berbagai perlengkapan pendukung
                                untuk kegiatan seni, budaya,
                                dan pertunjukan.
                            </p>

                            <a href="katalog.php" class="category-link">
                                Lihat Katalog
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>
        <!-- END KATEGORI -->


        <!-- TENTANG SIRANI -->
        <section id="tentang" class="about section light-background">

            <div class="container" data-aos="fade-up">

                <div class="row align-items-center gy-4">

                    <div class="col-lg-6">

                        <img src="assets/img/SIRANI.png" class="img-fluid rounded"
                            alt="Perlengkapan seni tradisional">

                    </div>

                    <div class="col-lg-6 content">

                        <h2>Mengenal SIRANI</h2>

                        <p>
                            SIRANI (Sistem Informasi Rental Alat dan
                            Busana Seni) merupakan aplikasi berbasis
                            web yang dirancang untuk mempermudah
                            pengelolaan persewaan perlengkapan seni.
                        </p>

                        <p>
                            Melalui SIRANI, pelanggan dapat melihat
                            katalog barang, mengetahui informasi
                            perlengkapan, dan mengajukan penyewaan
                            secara online.
                        </p>

                        <p>
                            Sistem ini juga membantu pengelola
                            dalam mengatur data barang, pengumuman,
                            serta transaksi penyewaan secara
                            lebih terstruktur.
                        </p>

                        <a href="tentang.php" class="btn-about">
                            Selengkapnya
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </section>
        <!-- END TENTANG -->


        <!-- KEUNGGULAN -->
        <section id="keunggulan" class="section">

            <div class="container section-title" data-aos="fade-up">

                <h2>Kemudahan Menggunakan SIRANI</h2>

                <p>
                    Memberikan kemudahan bagi pelanggan dan
                    pengelola dalam proses persewaan perlengkapan seni.
                </p>

            </div>

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-4 col-md-6">

                        <div class="feature-item">
                            <i class="bi bi-search"></i>

                            <h4>Katalog Online</h4>

                            <p>
                                Pelanggan dapat melihat berbagai
                                perlengkapan seni yang tersedia.
                            </p>
                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="feature-item">
                            <i class="bi bi-calendar-check"></i>

                            <h4>Pengajuan Mudah</h4>

                            <p>
                                Proses pengajuan penyewaan dapat
                                dilakukan melalui website.
                            </p>
                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="feature-item">
                            <i class="bi bi-receipt"></i>

                            <h4>Bukti Penyewaan</h4>

                            <p>
                                Pelanggan dapat memperoleh bukti
                                penyewaan setelah pengajuan disetujui.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </section>
        <!-- END KEUNGGULAN -->


        <!-- CTA -->
        <section class="cta-section">

            <div class="container text-center">

                <h2>Butuh Perlengkapan Seni?</h2>

                <p>
                    Jelajahi katalog SIRANI dan temukan perlengkapan
                    yang sesuai dengan kebutuhan kegiatan seni kamu.
                </p>

                <a href="katalog.php" class="btn-cta">
                    Jelajahi Katalog
                </a>

            </div>

        </section>
        <!-- END CTA -->

    </main>


    <!-- FOOTER -->
    <?php include "footer.php"; ?>

    <!-- JAVASCRIPT -->
    <script src="assets/kelly/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/kelly/vendor/aos/aos.js"></script>

    <script src="assets/kelly/js/main.js"></script>

    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>

</body>

</html>