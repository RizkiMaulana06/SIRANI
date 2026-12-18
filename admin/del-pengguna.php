<?php
// Memulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan hanya Admin yang dapat menghapus pengguna
if (
    !isset($_SESSION['admin']) ||
    $_SESSION['admin'] !== true
) {
    header("Location: ../");
    exit;
}

// Mengambil ID pengguna dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Memastikan ID valid
if ($id <= 0) {
    echo "<script>
        alert('ID pengguna tidak valid.');
        window.location.href='./?page=pengguna';
    </script>";
    exit;
}

// Mencegah Admin menghapus akun yang sedang digunakan
if (
    isset($_SESSION['id']) &&
    (int) $_SESSION['id'] === $id
) {
    echo "<script>
        alert('Akun yang sedang digunakan tidak dapat dihapus.');
        window.location.href='./?page=pengguna';
    </script>";
    exit;
}

// Mengambil data pengguna tanpa menggunakan fungsi get()
$dataPengguna = $db->sql("
    SELECT * FROM users
    WHERE id = $id
    LIMIT 1
");

// Memastikan data pengguna tersedia
if (empty($dataPengguna)) {
    echo "<script>
        alert('Data pengguna tidak ditemukan.');
        window.location.href='./?page=pengguna';
    </script>";
    exit;
}

// Menghapus data pengguna
try {

    $hasil = $db->del("users", ['id' => $id]);

    if ($hasil) {
        echo "<script>
            alert('Pengguna berhasil dihapus.');
            window.location.href='./?page=pengguna';
        </script>";
    } else {
        echo "<script>
            alert('Pengguna gagal dihapus.');
            window.location.href='./?page=pengguna';
        </script>";
    }

} catch (Throwable $e) {

    // Menangani kegagalan penghapusan
    echo "<script>
        alert('Pengguna tidak dapat dihapus. Akun mungkin masih digunakan dalam transaksi penyewaan.');
        window.location.href='./?page=pengguna';
    </script>";
}

exit;
?>