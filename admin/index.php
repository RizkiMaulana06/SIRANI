<?php
// Mengatur session pengguna
session_start();

// Memastikan hanya admin yang dapat membuka halaman ini
if (
  !isset($_SESSION['admin']) ||
  $_SESSION['admin'] !== true ||
  ($_SESSION['role'] ?? '') !== 'admin'
) {
  header("Location: ../");
  exit;
}

// Mengatur zona waktu Indonesia
date_default_timezone_set("Asia/Jakarta");

// Memanggil koneksi database
require_once '../config.php';
$db = new Database();

// Mengambil foto profil pelanggan yang sedang login
$idPelanggan = (int) ($_SESSION['id'] ?? 0);

$dataProfil = $db->sql("
    SELECT foto_profil
    FROM users
    WHERE id = $idPelanggan
    LIMIT 1
");

$fotoProfil = "../assets/img/user.png";

if (!empty($dataProfil) && !empty($dataProfil[0]['foto_profil'])) {
  $fotoProfil = "../assets/img2/profil/" .
    basename($dataProfil[0]['foto_profil']);
}
?>


<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>
  <link rel="icon" type="image/png" href="../assets/img/SR.png">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>SIRANI | Admin</title>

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
  <meta name="title" content="AdminLTE 4 | Starter Page" />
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

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <!--begin::App Wrapper-->
  <div class="app-wrapper">
    <!--begin::Header-->
    <nav class="app-header navbar navbar-expand bg-body">
      <!--begin::Container-->
      <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
              <i class="bi bi-list"></i>
            </a>
          </li>
        </ul>
        <!--end::Start Navbar Links-->



        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto">
          <!--begin::Search (small screens: the field above is hidden, so link to the search page)-->
          <li class="nav-item d-xl-none">
            <a class="nav-link" href="./pages/search-results.html" aria-label="Search">
              <i class="bi bi-search" aria-hidden="true"></i>
            </a>
          </li>
          <!--end::Search-->

          <!--begin::User Menu Dropdown-->
          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img src="<?php echo htmlspecialchars($fotoProfil); ?>" class="user-image rounded-circle shadow"
                alt="Alexander Pierce" />

              <span class="d-none d-xl-inline">
                <?php echo $_SESSION['nama']; ?>
              </span>

            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <!--begin::User Image-->
              <li class="user-header text-bg-primary">
                <img src="<?php echo htmlspecialchars($fotoProfil); ?>" class="rounded-circle shadow"
                  alt="Alexander Pierce" />
                <p>
                  <?php echo $_SESSION['nama']; ?>
                  <small>Administrator SIRANI</small>
                </p>
              </li>
              <!--end::User Image-->
              <!--end::Menu Body-->
              <!--begin::Menu Footer-->
              <li class="user-footer">
                <a href="./?page=profil" class="btn btn-outline-secondary">
                  Profil Saya
                </a>
                <a href="../auth/logout.php" class="btn btn-outline-danger float-end">
                  <i class="bi bi-box-arrow-right me-1"></i>
                  Logout
                </a>
              </li>
              <!--end::Menu Footer-->
            </ul>
          </li>
          <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
      </div>
      <!--end::Container-->
    </nav>
    <!--end::Header-->
    <!--begin::Sidebar-->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme=" dark">
      <!--begin::Sidebar Brand-->
      <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="./" class="brand-link">
          <!--begin::Brand Image-->
          <img src="../assets/img/SR.png" alt="SIRANI logo" class="brand-image opacity-100 shadow"
            style="width: 40px; height: 65px; " />
          <!--end::Brand Image-->
          <!--begin::Brand Text-->
          <span class="brand-text fw-light">SIRANI</span>
          <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
      </div>
      <!--end::Sidebar Brand-->

      <!--begin::Sidebar Wrapper-->
      <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
          <!--begin::Sidebar Menu-->
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">

            <li class="nav-item">
              <a href="./?page=beranda" class="nav-link">
                <i class="nav-icon bi bi-house-door"></i>
                <p>Beranda</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="./?page=pengumuman" class="nav-link">
                <i class="nav-icon bi bi-megaphone"></i>
                <p>Pengumuman</p>
              </a>
            </li>

            <!-- Menu Data Kategori -->
            <li class="nav-item">
              <a href="./?page=kategori" class="nav-link">
                <i class="nav-icon bi bi-tags"></i>
                <p>Data Kategori</p>
              </a>
            </li>

            <!-- Menu Data Barang -->
            <li class="nav-item">
              <a href="./?page=barang" class="nav-link">
                <i class="nav-icon bi bi-box-seam"></i>
                <p>Data Barang</p>
              </a>
            </li>
            <!-- Menu untuk mengelola akun pengguna SIRANI -->
            <li class="nav-item">
              <a href="./?page=pengguna" class="nav-link">
                <i class="nav-icon bi bi-people"></i>
                <p>Data Pengguna</p>
              </a>
            </li>

            <!-- Menu Data Penyewaan -->
            <li class="nav-item">
              <a href="./?page=penyewaan" class="nav-link">
                <i class="nav-icon bi bi-receipt"></i>
                <p>Data Penyewaan</p>
              </a>
            </li>

            <!-- Menu Laporan Penyewaan -->
            <li class="nav-item">
              <a href="./?page=laporan-penyewaan" class="nav-link">
                <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                <p>Laporan Penyewaan</p>
              </a>
            </li>

          </ul>
          <!--end::Sidebar Menu-->

          <!-- Docs CTA (bottom of sidebar) -->
        </nav>
      </div>
      <!--end::Sidebar Wrapper-->
    </aside>
    <!--end::Sidebar-->
    <!--begin::App Main-->
    <?php
    require_once 'route.php';
    ?>
    <!--end::App Main-->
    <!--begin::Footer-->
    <footer class="app-footer">
      <!--begin::To the end-->
      <div class="float-end d-none d-sm-inline"></div>
      <!--end::To the end-->
      <!--begin::Copyright-->
      <strong>
        Copyright &copy; 2026&nbsp;
        <a href="#" class="text-decoration-none">SIRANI</a>.
      </strong>
      All rights reserved.
      <!--end::Copyright-->
    </footer>
    <!--end::Footer-->
  </div>
  <!--end::App Wrapper-->
  <!--begin::Script-->
  <!--begin::Third Party Plugin(OverlayScrollbars)-->
  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"></script>
  <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"></script>
  <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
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