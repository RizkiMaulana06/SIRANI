<?php
// Mengambil ID barang dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {

    // Mengambil data barang sebelum dihapus
    $dataBarang = $db->get("barang", ['id' => $id]);

    if ($dataBarang) {

        // Menghapus data barang dari database
        $hasil = $db->del("barang", ['id' => $id]);

        if ($hasil) {

            // Menghapus file foto barang jika ada
            $foto = $dataBarang['foto'] ?? '';
            $lokasiFoto = '../assets/img/barang/' . basename($foto);

            if ($foto != '' && is_file($lokasiFoto)) {
                unlink($lokasiFoto);
            }

            echo "<script>
                alert('Data barang berhasil dihapus!');
                window.location.href='./?page=barang';
            </script>";

        } else {

            echo "<script>
                alert('Data barang gagal dihapus!');
                window.location.href='./?page=barang';
            </script>";

        }

    } else {

        echo "<script>
            alert('Data barang tidak ditemukan!');
            window.location.href='./?page=barang';
        </script>";

    }

} else {

    echo "<script>
        alert('ID barang tidak valid!');
        window.location.href='./?page=barang';
    </script>";

}
?>