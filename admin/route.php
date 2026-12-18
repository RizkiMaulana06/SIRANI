<?php

// Mengambil pilihan halaman dari URL
$p = $_GET['page'] ?? '';

switch ($p) {

    // =========================
    // DASHBOARD
    // =========================
    case 'beranda':
        require_once 'dashboard.php';
        break;


    // =========================
    // PENGUMUMAN
    // =========================
    case 'pengumuman':
        require_once 'pengumuman.php';
        break;

    case 'tambah-pengumuman':
        require_once 'form-pengumuman.php';
        break;

    case 'hapus-pengumuman':
        require_once 'del-pengumuman.php';
        break;


    // =========================
    // KATEGORI
    // =========================
    case 'kategori':
        require_once 'kategori.php';
        break;

    case 'tambah-kategori':
    case 'edit-kategori':
        require_once 'form-kategori.php';
        break;

    case 'hapus-kategori':
        require_once 'del-kategori.php';
        break;


    // =========================
    // BARANG
    // =========================
    case 'barang':
        require_once 'barang.php';
        break;

    case 'tambah-barang':
    case 'edit-barang':
        require_once 'form-barang.php';
        break;

    case 'hapus-barang':
        require_once 'del-barang.php';
        break;


    // =========================
    // PENGGUNA
    // =========================
    case 'pengguna':
        require_once 'pengguna.php';
        break;

    case 'tambah-pengguna':
    case 'edit-pengguna':
        require_once 'form-pengguna.php';
        break;

    case 'hapus-pengguna':
        require_once 'del-pengguna.php';
        break;


    // =========================
    // PENYEWAAN
    // =========================
    case 'penyewaan':
        require_once 'penyewaan.php';
        break;

    case 'detail-penyewaan':
        require_once 'detail-penyewaan.php';
        break;

    case 'bukti-penyewaan':
        require_once 'bukti-penyewaan.php';
        break;

    case 'laporan-penyewaan':
        require_once 'laporan-penyewaan.php';
        break;

    case 'profil':
        require_once 'profil.php';
        break;

    // =========================
    // HALAMAN DEFAULT
    // =========================
    default:
        require_once 'dashboard.php';
        break;
}

?>