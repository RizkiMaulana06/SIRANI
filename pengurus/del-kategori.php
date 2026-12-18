<?php
// Mengambil ID kategori dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {

    // Memeriksa apakah kategori sudah digunakan oleh data barang
    $cek = $db->sql(
        "SELECT COUNT(*) AS total FROM barang WHERE kategori_id = $id"
    );

    $jumlahBarang = $cek[0]['total'] ?? 0;

    if ($jumlahBarang > 0) {

        echo "<script>
            alert('Kategori tidak dapat dihapus karena masih digunakan oleh data barang!');
            window.location.href='./?page=kategori';
        </script>";

    } else {

        // Menghapus kategori jika tidak digunakan
        $hasil = $db->del("kategori", ['id' => $id]);

        if ($hasil) {
            echo "<script>
                alert('Kategori berhasil dihapus!');
                window.location.href='./?page=kategori';
            </script>";
        } else {
            echo "<script>
                alert('Kategori gagal dihapus!');
                window.location.href='./?page=kategori';
            </script>";
        }
    }

} else {

    echo "<script>
        alert('ID kategori tidak valid!');
        window.location.href='./?page=kategori';
    </script>";

}
?>