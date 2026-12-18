<?php
// ========================================
// KONFIGURASI PEMBAYARAN SIRANI
// ========================================

// Informasi rekening bank
$rekeningPembayaran = [
    'bank' => 'ISINAMABANKANDA',
    'nomor_rekening' => 'ISIREKENING',
    'atas_nama' => 'ISINAMA'
];

// Lokasi gambar QRIS
$qrisPembayaran = '../assets/img2/pembayaran/QR.jpeg';

// Metode pembayaran yang tersedia
$metodePembayaran = [
    'transfer' => 'Transfer Bank',
    'qris' => 'QRIS'
];
