<?php
// Memulai session
session_start();

// Memastikan hanya pelanggan yang login dapat memproses profil
if (
    !isset($_SESSION['pelanggan']) ||
    $_SESSION['pelanggan'] !== true ||
    ($_SESSION['role'] ?? '') !== 'pelanggan'
) {
    header("Location: ../");
    exit;
}

// Mengatur zona waktu
date_default_timezone_set("Asia/Jakarta");

// Memanggil koneksi database
require_once '../config.php';
$db = new Database();

// Mengambil ID pelanggan
$id = (int) ($_SESSION['id'] ?? 0);

// Mengambil data dari formulir
$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['user'] ?? '');

$passwordLama = $_POST['password_lama'] ?? '';
$passwordBaru = $_POST['password_baru'] ?? '';
$konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

// Fungsi untuk kembali ke halaman profil dengan pesan
function kembaliProfil($pesan)
{
    $_SESSION['pesan_profil'] = $pesan;
    header("Location: ./?page=profil");
    exit;
}

// Memeriksa data wajib
if ($id <= 0 || $nama === '' || $username === '') {
    kembaliProfil("Nama dan username wajib diisi.");
}

// Mengambil data akun
$dataUser = $db->sql("
    SELECT *
    FROM users
    WHERE id = $id
    LIMIT 1
");

if (empty($dataUser)) {
    kembaliProfil("Data akun tidak ditemukan.");
}

// Memeriksa apakah username sudah digunakan akun lain
$usernameAman = addslashes($username);

$cekUsername = $db->sql("
    SELECT id
    FROM users
    WHERE user = '$usernameAman'
    AND id != $id
    LIMIT 1
");

if (!empty($cekUsername)) {
    kembaliProfil("Username sudah digunakan oleh akun lain.");
}

// Menyiapkan data yang akan diperbarui
$perubahan = [
    'nama' => $nama,
    'user' => $username
];

// Memeriksa perubahan password
if (
    $passwordLama !== '' ||
    $passwordBaru !== '' ||
    $konfirmasiPassword !== ''
) {
    if ($passwordLama === '' || $passwordBaru === '' || $konfirmasiPassword === '') {
        kembaliProfil("Isi semua bagian password untuk menggantinya.");
    }

    if (md5($passwordLama) !== $dataUser[0]['pass']) {
        kembaliProfil("Password lama tidak sesuai.");
    }

    if ($passwordBaru !== $konfirmasiPassword) {
        kembaliProfil("Konfirmasi password baru tidak cocok.");
    }

    if (strlen($passwordBaru) < 6) {
        kembaliProfil("Password baru minimal 6 karakter.");
    }

    // Menyimpan password menggunakan MD5 sesuai sistem login SIRANI
    $perubahan['pass'] = md5($passwordBaru);
}

// Memeriksa unggahan foto profil
if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['foto_profil']['error'] !== UPLOAD_ERR_OK) {
        kembaliProfil("Foto gagal diunggah.");
    }

    if ($_FILES['foto_profil']['size'] > 2 * 1024 * 1024) {
        kembaliProfil("Ukuran foto maksimal 2 MB.");
    }

    // Memeriksa jenis file berdasarkan MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['foto_profil']['tmp_name']);
    finfo_close($finfo);

    $daftarTipe = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($daftarTipe[$mime])) {
        kembaliProfil("Format foto harus JPG, PNG, atau WEBP.");
    }

    // Membuat nama file foto yang unik
    $namaFoto = bin2hex(random_bytes(16)) . '.' . $daftarTipe[$mime];

    $folderFoto = '../assets/img2/profil/';

    if (!is_dir($folderFoto)) {
        mkdir($folderFoto, 0755, true);
    }

    if (
        !move_uploaded_file(
            $_FILES['foto_profil']['tmp_name'],
            $folderFoto . $namaFoto
        )
    ) {
        kembaliProfil("Foto gagal disimpan.");
    }

    $perubahan['foto_profil'] = $namaFoto;
}

// Menyimpan perubahan profil
$hasil = $db->save("users", $perubahan, ['id' => $id]);

if ($hasil) {

    // Memperbarui nama pada session
    $_SESSION['nama'] = $nama;

    // Menghapus foto lama jika pengguna mengunggah foto baru
    if (!empty($perubahan['foto_profil'])) {
        $fotoLama = $dataUser[0]['foto_profil'] ?? '';

        if ($fotoLama !== '') {
            $lokasiFotoLama = '../assets/img2/profil/' . basename($fotoLama);

            if (is_file($lokasiFotoLama)) {
                unlink($lokasiFotoLama);
            }
        }
    }

    kembaliProfil("Profil berhasil diperbarui.");
}

kembaliProfil("Profil gagal diperbarui. Silakan coba lagi.");
