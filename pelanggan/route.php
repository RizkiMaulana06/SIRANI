<?php
$p = $_GET['page'] ?? '';

switch ($p) {

    case 'beranda':
        require_once 'dashboard.php';
        break;

    case 'katalog':
        require_once 'katalog.php';
        break;

    case 'riwayat-penyewaan':
        require_once 'riwayat-penyewaan.php';
        break;

    case 'pengumuman':
        require_once 'pengumuman.php';
        break;

    case 'form-sewa':
        require_once 'form-sewa.php';
        break;

    case 'detail-penyewaan':
        require_once 'detail-penyewaan.php';
        break;

    case 'pembayaran':
        require_once 'pembayaran.php';
        break;

    case 'proses-pembayaran':
        require_once 'proses-pembayaran.php';
        break;

    case 'bukti-penyewaan':
        require_once 'bukti-penyewaan.php';
        break;

    case 'profil':
        require_once 'profil.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}