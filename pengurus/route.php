<?php

// Mengambil pilihan halaman dari URL
$p = $_GET['page'] ?? '';

switch ($p) {
	case 'beranda':
		require_once 'dashboard.php';
		break;

	case 'pengumuman':
		require_once 'pengumuman.php';
		break;

	case 'tambah-pengumuman':
		require_once 'form-pengumuman.php';
		break;

	case 'hapus-pengumuman':
		require_once 'del-pengumuman.php';
		break;

	case 'kategori':
		require_once 'kategori.php';
		break;

	case 'tambah-kategori':
		require_once 'form-kategori.php';
		break;

	case 'edit-kategori':
		require_once 'form-kategori.php';
		break;

	case 'hapus-kategori':
		require_once 'del-kategori.php';
		break;

	case 'barang':
		require_once 'barang.php';
		break;

	case 'tambah-barang':
		require_once 'form-barang.php';
		break;

	case 'edit-barang':
		require_once 'form-barang.php';
		break;

	case 'hapus-barang':
		require_once 'del-barang.php';
		break;

	// Mengelola data penyewaan
	case 'penyewaan':
		require_once 'penyewaan.php';
		break;

	// Melihat detail transaksi penyewaan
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

	default:
		require_once 'dashboard.php';
		break;
}

?>