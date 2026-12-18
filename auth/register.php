<?php
session_start();

// Memanggil konfigurasi database
require_once "../config.php";
$db = new Database();

$pesan = "";
$jenis_pesan = "";

// Proses ketika tombol daftar ditekan
if (isset($_POST['cdaftar'])) {

    // Mengambil data dari form
    $tnama = trim($_POST['tnama']);
    $tuser = trim($_POST['tuser']);
    $temail = trim($_POST['temail']);
    $tnohp = trim($_POST['tnohp']);
    $tpass = $_POST['tpass'];
    $tulangipass = $_POST['tulangipass'];

    // Memeriksa kesesuaian password
    if ($tpass != $tulangipass) {

        $pesan = "Konfirmasi password tidak sesuai!";
        $jenis_pesan = "danger";

    } else {

        // Memeriksa apakah username sudah digunakan
        $userAda = $db->countWhere("users", [
            'user' => $tuser
        ]);

        // Memeriksa apakah email sudah digunakan
        $emailAda = $db->countWhere("users", [
            'email' => $temail
        ]);

        if ($userAda > 0) {

            $pesan = "Username sudah digunakan!";
            $jenis_pesan = "danger";

        } elseif ($emailAda > 0) {

            $pesan = "Email sudah terdaftar!";
            $jenis_pesan = "danger";

        } else {

            // Mengubah password menjadi MD5
            $tpass = md5($tpass);

            // Menyimpan data pengguna ke tabel users
            $simpan = $db->insert("users", [
                'nama' => $tnama,
                'user' => $tuser,
                'pass' => $tpass,
                'email' => $temail,
                'no_hp' => $tnohp,
                'role' => 'pelanggan'
            ]);

            // Pesan setelah proses penyimpanan
            if ($simpan) {

                echo "<script>
                    alert('Pendaftaran berhasil! Silakan login.');
                    window.location='./';
                </script>";
                exit;

            } else {

                $pesan = "Pendaftaran gagal. Silakan coba kembali!";
                $jenis_pesan = "danger";

            }
        }
    }
}
?>


<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
    <link rel="icon" type="image/png" href="../assets/img/SR.png">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>SIRANI | Registrasi</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
        (() => {
            'use strict';
            const root = document.documentElement;

            // Applications with their own theming opt out of AdminLTE's color mode
            // entirely, here as well as in the bundle.
            if (root.getAttribute('data-lte-color-mode') === 'off') {
                return;
            }

            const STORAGE_KEY = 'lte-theme';
            let stored = null;
            try {
                stored = localStorage.getItem(STORAGE_KEY);
            } catch {
                // localStorage may be unavailable (private mode, sandboxed iframe).
            }
            // Mirror the precedence in color-mode.ts: the visitor's stored choice
            // wins, then a theme this page declared itself, then the OS preference.
            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';
            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
                resolved = 'dark';
            }
            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;
            // Flag values computed here, so the bundle does not mistake them for a
            // theme the page declared and stop following the OS preference.
            if (resolved !== authored) {
                root.setAttribute('data-lte-theme-resolved', '');
            }
        })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Login Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind." />
    <meta name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel" />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
        integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo=" crossorigin="anonymous" media="print"
        onload="this.media = 'all'" />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
      <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="login-page bg-body-secondary">
    <main class="login-box">

        <!-- Nama aplikasi -->
        <h1 class="login-logo">
            <a href="./">
                <b>SIRANI</b>
            </a>
        </h1>

        <div class="card">

            <div class="card-body login-card-body">

                <!-- Judul halaman -->
                <p class="login-box-msg">
                    Daftar akun pelanggan SIRANI
                </p>

                <!-- Menampilkan pesan -->
                <?php if ($pesan != ""): ?>
                    <div class="alert alert-<?= $jenis_pesan ?>">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <!-- Form registrasi -->
                <form method="post">

                    <!-- Nama lengkap -->
                    <div class="input-group mb-3">
                        <input type="text" name="tnama" class="form-control" placeholder="Nama Lengkap"
                            value="<?= htmlspecialchars($_POST['tnama'] ?? '') ?>" required>

                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="input-group mb-3">
                        <input type="text" name="tuser" class="form-control" placeholder="Username"
                            value="<?= htmlspecialchars($_POST['tuser'] ?? '') ?>" required>

                        <div class="input-group-text">
                            <span class="bi bi-people"></span>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="input-group mb-3">
                        <input type="email" name="temail" class="form-control" placeholder="Email"
                            value="<?= htmlspecialchars($_POST['temail'] ?? '') ?>" required>

                        <div class="input-group-text">
                            <span class="bi bi-envelope"></span>
                        </div>
                    </div>

                    <!-- Nomor HP -->
                    <div class="input-group mb-3">
                        <input type="text" name="tnohp" class="form-control" placeholder="Nomor HP"
                            value="<?= htmlspecialchars($_POST['tnohp'] ?? '') ?>" required>

                        <div class="input-group-text">
                            <span class="bi bi-telephone"></span>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="input-group mb-3">
                        <input type="password" name="tpass" class="form-control" placeholder="Password" required>

                        <div class="input-group-text">
                            <span class="bi bi-lock"></span>
                        </div>
                    </div>

                    <!-- Konfirmasi password -->
                    <div class="input-group mb-3">
                        <input type="password" name="tulangipass" class="form-control" placeholder="Ulangi Password"
                            required>

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>

                    <!-- Tombol daftar -->
                    <div class="row">

                        <div class="col-12">
                            <div class="d-grid">
                                <input type="submit" name="cdaftar" class="btn btn-primary" value="Daftar Sekarang">
                            </div>
                        </div>

                    </div>

                </form>

                <!-- Link kembali ke login -->
                <p class="mb-0 mt-3 text-center">
                    Sudah punya akun?
                    <a href="./login.php">Masuk sekarang</a>
                </p>

            </div>

        </div>

    </main>
    <!-- /.login-box -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

            // Disable OverlayScrollbars on mobile devices to prevent touch interference
            const isMobile = window.innerWidth <= 992;

            if (
                sidebarWrapper &&
                globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!--end::Script-->
</body>
<!--end::Body-->

</html>