<?php
// Memanggil koneksi database SIRANI
require_once __DIR__ . '/config.php';

// Membuat objek Database
$db = new Database();

// Mengambil data barang beserta nama kategorinya
$daftarBarang = $db->sql("
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori
        ON barang.kategori_id = kategori.id
    ORDER BY barang.id DESC
");
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" href="assets/img/SR.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog | SIRANI</title>

    <!-- Memanggil CSS Bootstrap dari template Kelly -->
    <link href="assets/kelly/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Memanggil Bootstrap Icons -->
    <link href="assets/kelly/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <!-- Memanggil CSS utama Kelly -->
    <link href="assets/kelly/css/main.css" rel="stylesheet">

    <!-- Memanggil CSS khusus SIRANI -->
    <link href="assets/custom/css/style.css" rel="stylesheet">

    <style>
        /* =====================================
           TEMA KATALOG SIRANI
           Warna hijau, krem, dan emas
        ===================================== */

        /* Latar utama katalog */
        .halaman-katalog {
            background-color: #F0EBDD;
            min-height: 100vh;
            padding: 65px 0;
        }

        /* =====================================
           HEADER DAN NAVIGASI
        ===================================== */

        .header {
            background-color: #174D3A !important;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.12);
        }

        .header .logo h1 {
            color: #FFFFFF !important;
            font-weight: 700;
        }

        .navmenu a,
        .navmenu a:focus {
            color: #F0EBDD !important;
        }

        .navmenu a:hover,
        .navmenu .active,
        .navmenu .active:focus {
            color: #D49A32 !important;
        }

        .navmenu>ul>li>a:before {
            background-color: #D49A32 !important;
        }

        /* =====================================
           JUDUL KATALOG
        ===================================== */

        .judul-katalog {
            text-align: center;
            margin-bottom: 45px;
        }

        .judul-katalog h2 {
            color: #174D3A;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .judul-katalog p {
            color: #604633;
            font-size: 15px;
            line-height: 1.8;
        }

        /* Garis emas di bawah judul */
        .judul-katalog h2::after {
            content: "";
            display: block;
            width: 55px;
            height: 3px;
            background-color: #D49A32;
            margin: 15px auto 0;
            border-radius: 5px;
        }

        /* =====================================
           KARTU BARANG
        ===================================== */

        .kartu-barang {
            background-color: #FFFFFF;
            border: 1px solid #E0D7C4;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 20px rgba(23, 77, 58, 0.06);
            transition: all 0.3s ease;
        }

        .kartu-barang:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(23, 77, 58, 0.13);
        }

        /* =====================================
           GAMBAR BARANG
        ===================================== */

        .gambar-barang {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background-color: #EDE4D2;
        }

        /* =====================================
           INFORMASI BARANG
        ===================================== */

        .isi-barang {
            padding: 22px;
        }

        .isi-barang h5 {
            color: #174D3A;
            font-weight: 700;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .isi-barang p {
            color: #604633;
            font-size: 14px;
            line-height: 1.7;
        }

        /* Kategori barang */
        .kategori-barang {
            color: #B18A55;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Harga sewa */
        .harga-barang {
            color: #174D3A;
            font-weight: 700;
            font-size: 19px;
        }

        /* =====================================
           TOMBOL LOGIN UNTUK MENYEWA
        ===================================== */

        .tombol-detail {
            display: inline-block;
            background-color: #174D3A;
            color: #FFFFFF;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tombol-detail:hover {
            background-color: #D49A32;
            color: #FFFFFF;
        }

        /* =====================================
           KATALOG KOSONG
        ===================================== */

        .katalog-kosong {
            background-color: #FFFFFF;
            padding: 45px 25px;
            text-align: center;
            border: 1px solid #E0D7C4;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(23, 77, 58, 0.06);
        }

        .katalog-kosong h4 {
            color: #174D3A;
            font-weight: 700;
        }

        .katalog-kosong p {
            color: #604633;
        }

        .katalog-kosong i {
            color: #D49A32 !important;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1199px) {
            .mobile-nav-toggle {
                color: #FFFFFF !important;
            }

            .navmenu ul {
                background-color: #174D3A !important;
            }

            .navmenu a,
            .navmenu a:focus {
                color: #FFFFFF !important;
            }
        }

        @media (max-width: 768px) {
            .halaman-katalog {
                padding: 45px 0;
            }

            .judul-katalog h2 {
                font-size: 26px;
            }

            .gambar-barang {
                height: 210px;
            }
        }
    </style>
</head>

<body>

    <!-- =====================================
         HEADER DAN NAVIGASI
    ====================================== -->

    <header id="header" class="header sticky-top">
        <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

            <!-- Logo SIRANI -->
            <a href="index.php" class="logo">
                <h1 class="sitename">SIRANI</h1>
            </a>

            <!-- Menu navigasi halaman -->
            <nav class="navmenu">
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="katalog.php" class="active">Katalog</a></li>
                    <li><a href="tentang.php">Tentang Kami</a></li>
                    <li><a href="pengumuman.php">Pengumuman</a></li>
                    <li><a href="auth/login.php" class="login-link">Login</a></li>
                </ul>
            </nav>

        </div>
    </header>

    <!-- =====================================
         BAGIAN UTAMA KATALOG
    ====================================== -->

    <main class="halaman-katalog">

        <div class="container">

            <!-- Judul dan pengantar katalog -->
            <div class="judul-katalog">
                <h2>Katalog Perlengkapan Seni</h2>

                <p>
                    Temukan berbagai perlengkapan seni yang tersedia
                    untuk mendukung kegiatan dan pertunjukan seni.
                </p>
            </div>

            <div class="row g-4">

                <?php if (!empty($daftarBarang)): ?>

                    <!-- Menampilkan setiap barang dari database -->
                    <?php foreach ($daftarBarang as $barang): ?>

                        <div class="col-lg-4 col-md-6">

                            <div class="kartu-barang">

                                <?php if (!empty($barang['foto'])): ?>

                                    <!-- Menampilkan foto barang -->
                                    <img src="assets/img2/barang/<?php echo rawurlencode(basename($barang['foto'])); ?>"
                                        alt="<?php echo htmlspecialchars($barang['nama_barang']); ?>">

                                <?php else: ?>

                                    <!-- Tampilan pengganti jika barang belum memiliki foto -->
                                    <div class="gambar-barang d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image" style="font-size: 60px; color: #D49A32;"></i>
                                    </div>

                                <?php endif; ?>

                                <div class="isi-barang">

                                    <!-- Menampilkan kategori barang -->
                                    <div class="kategori-barang mb-2">
                                        <?php echo htmlspecialchars($barang['nama_kategori'] ?? 'Tanpa kategori'); ?>
                                    </div>

                                    <!-- Menampilkan nama barang -->
                                    <h5>
                                        <?php echo htmlspecialchars($barang['nama_barang']); ?>
                                    </h5>

                                    <!-- Menampilkan deskripsi barang -->
                                    <p>
                                        <?php echo htmlspecialchars($barang['deskripsi'] ?? 'Belum ada deskripsi.'); ?>
                                    </p>

                                    <!-- Menampilkan harga sewa -->
                                    <div class="harga-barang mb-3">
                                        Rp <?php echo number_format((float) $barang['harga_sewa'], 0, ',', '.'); ?>
                                    </div>

                                    <!-- Menampilkan kondisi barang -->
                                    <p class="mb-3">
                                        Kondisi:
                                        <?php echo htmlspecialchars($barang['kondisi']); ?>
                                    </p>

                                    <!-- Tombol menuju login sebelum menyewa -->
                                    <a href="auth/login.php" class="tombol-detail">
                                        Login untuk Menyewa
                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <!-- Pesan jika belum ada barang yang tersedia -->
                    <div class="col-12">
                        <div class="katalog-kosong">

                            <i class="bi bi-box-seam" style="font-size: 45px;"></i>

                            <h4 class="mt-3">Belum Ada Barang</h4>

                            <p>
                                Saat ini belum ada perlengkapan seni
                                yang tersedia di katalog.
                            </p>

                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </main>

    <!-- =====================================
         FOOTER
    ====================================== -->

    <?php include "footer.php"; ?>

    <!-- Memanggil JavaScript Bootstrap -->
    <script src="assets/kelly/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>