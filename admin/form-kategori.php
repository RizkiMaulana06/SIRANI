<?php
// Memeriksa apakah form digunakan untuk mengedit kategori
$edit = isset($_GET['id']);
$id = $edit ? (int) $_GET['id'] : 0;

// Menyiapkan data kategori kosong
$dataEdit = [
    'nama_kategori' => '',
    'deskripsi' => ''
];

// Mengambil data kategori jika sedang melakukan edit
if ($edit) {

    if ($id <= 0) {
        echo "<script>alert('ID kategori tidak valid!'); window.location.href='./?page=kategori';</script>";
        exit;
    }

    // Menggunakan sql agar tidak terkena warning config.php
    $hasilEdit = $db->sql("
        SELECT *
        FROM kategori
        WHERE id = $id
        LIMIT 1
    ");

    // Memeriksa keberadaan kategori
    if (empty($hasilEdit)) {
        echo "<script>
            alert('Data kategori tidak ditemukan!');
            window.location.href='./?page=kategori';
        </script>";
        exit;
    }

    $dataEdit = $hasilEdit[0];
}

// Memproses formulir ketika tombol Simpan ditekan
if (isset($_POST['csimpan'])) {

    $nama = trim($_POST['tnama'] ?? '');
    $deskripsi = trim($_POST['tdeskripsi'] ?? '');

    // Memastikan nama kategori tidak kosong
    if ($nama == '') {
        echo "<script>alert('Nama kategori harus diisi!');</script>";
    } else {

        if ($edit) {

            // Memperbarui kategori lama
            $hasil = $db->save("kategori", [
                'nama_kategori' => $nama,
                'deskripsi' => $deskripsi
            ], [
                'id' => $id
            ]);

        } else {

            // Menambahkan kategori baru
            $hasil = $db->insert("kategori", [
                'nama_kategori' => $nama,
                'deskripsi' => $deskripsi
            ]);
        }

        // Memeriksa hasil penyimpanan
        if ($hasil) {
            echo "<script>
                alert('Data kategori berhasil disimpan!');
                window.location.href='./?page=kategori';
            </script>";
            exit;
        } else {
            echo "<script>alert('Data kategori gagal disimpan!');</script>";
        }
    }
}
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">
                <?= $edit ? 'Edit Kategori' : 'Tambah Kategori'; ?>
            </h3>
        </div>
    </div>

    <!-- Form kategori -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-10 col-lg-8">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Form Data Kategori</h3>
                        </div>

                        <form method="POST">

                            <div class="card-body">

                                <!-- Nama kategori -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        Nama Kategori
                                    </label>

                                    <input type="text" name="tnama" class="form-control"
                                        placeholder="Masukkan nama kategori"
                                        value="<?= htmlspecialchars($dataEdit['nama_kategori'] ?? ''); ?>" required>
                                </div>

                                <!-- Deskripsi kategori -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        Deskripsi
                                    </label>

                                    <textarea name="tdeskripsi" class="form-control" rows="4"
                                        placeholder="Masukkan deskripsi kategori"><?= htmlspecialchars($dataEdit['deskripsi'] ?? ''); ?></textarea>
                                </div>

                            </div>

                            <div class="card-footer">

                                <button type="submit" name="csimpan" value="1" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Simpan
                                </button>

                                <a href="./?page=kategori" class="btn btn-secondary">
                                    Kembali
                                </a>

                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>
</main>