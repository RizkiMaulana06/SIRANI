<?php
// Mengambil ID pengumuman dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Menyiapkan data kosong untuk formulir
$data = [
    'judul' => '',
    'isipengumuman' => '',
    'gambar' => ''
];

// Mengambil data lama jika sedang melakukan edit
if ($id > 0) {

    // Menggunakan sql agar tidak terkena warning dari config.php
    $hasil = $db->sql("
        SELECT *
        FROM pengumuman
        WHERE id = $id
        LIMIT 1
    ");

    // Memeriksa apakah data ditemukan
    if (empty($hasil)) {
        echo "<script>
            alert('Data pengumuman tidak ditemukan!');
            window.location.assign('./?page=pengumuman');
        </script>";
        exit;
    }

    $data = $hasil[0];
}

// Memproses formulir ketika tombol Simpan ditekan
if (isset($_POST['csimpan'])) {

    // Mengambil data dari formulir
    $tjudul = trim($_POST['tjudul'] ?? '');
    $tisi = trim($_POST['tisi'] ?? '');
    $waktu = date("Y-m-d H:i:s");

    // Memastikan judul dan isi tidak kosong
    if ($tjudul == '' || $tisi == '') {
        echo "<script>alert('Judul dan isi pengumuman wajib diisi!');</script>";
    } else {

        // Mempertahankan gambar lama jika tidak ada gambar baru
        $namafile = $data['gambar'];

        // Memeriksa apakah pengguna mengunggah gambar baru
        if (
            isset($_FILES['tfile']) &&
            $_FILES['tfile']['error'] === UPLOAD_ERR_OK
        ) {

            $tfile = $_FILES['tfile'];

            // Memeriksa format gambar
            $ekstensi = strtolower(pathinfo($tfile['name'], PATHINFO_EXTENSION));
            $formatDiizinkan = ['jpg', 'jpeg', 'png'];

            if (!in_array($ekstensi, $formatDiizinkan)) {
                echo "<script>alert('Format gambar harus JPG, JPEG, atau PNG!');</script>";
            } else {

                // Membuat nama file unik
                $namafile = uniqid('pengumuman_') . '.' . $ekstensi;

                // Menentukan folder penyimpanan gambar
                $folder = "../assets/img2/";

                // Membuat folder jika belum tersedia
                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                // Memindahkan gambar ke folder penyimpanan
                if (move_uploaded_file($tfile['tmp_name'], $folder . $namafile)) {

                    // Menghapus gambar lama jika ada
                    if (!empty($data['gambar']) && file_exists($folder . $data['gambar'])) {
                        unlink($folder . $data['gambar']);
                    }

                } else {
                    $namafile = $data['gambar'];
                }
            }
        }

        // Menyiapkan data pengumuman
        $dataSimpan = [
            'judul' => $tjudul,
            'isipengumuman' => $tisi,
            'waktu' => $waktu,
            'gambar' => $namafile
        ];

        // Menambahkan pengumuman baru
        if ($id <= 0) {

            $db->insert("pengumuman", $dataSimpan);

        } else {

            // Memperbarui pengumuman lama
            $db->save("pengumuman", $dataSimpan, [
                'id' => $id
            ]);
        }

        // Kembali ke halaman daftar pengumuman
        echo "<script>
            alert('Pengumuman berhasil disimpan!');
            window.location.assign('./?page=pengumuman');
        </script>";
        exit;
    }
}
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>
                <?= $id > 0 ? 'Edit Pengumuman' : 'Tambah Pengumuman'; ?>
            </h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-10 col-lg-8">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Formulir Pengumuman
                            </h3>
                        </div>

                        <div class="card-body">

                            <form action="" method="post" enctype="multipart/form-data">

                                <!-- Judul pengumuman -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        Judul Pengumuman
                                    </label>

                                    <input type="text" name="tjudul" class="form-control"
                                        value="<?= htmlspecialchars($data['judul'] ?? ''); ?>" required>
                                </div>

                                <!-- Isi pengumuman -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        Isi Pengumuman
                                    </label>

                                    <textarea name="tisi" class="form-control" rows="6"
                                        required><?= htmlspecialchars($data['isipengumuman'] ?? ''); ?></textarea>
                                </div>

                                <!-- Gambar pengumuman -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        Lampiran Gambar
                                    </label>

                                    <?php if (!empty($data['gambar'])): ?>
                                        <div class="mb-2">
                                            <img src="../assets/img2/<?= htmlspecialchars($data['gambar']); ?>"
                                                alt="Gambar Pengumuman" style="max-width: 200px; height: auto;"
                                                class="img-thumbnail">
                                            <p class="text-muted small">
                                                Gambar saat ini
                                            </p>
                                        </div>
                                    <?php endif; ?>

                                    <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png">

                                    <small class="text-muted">
                                        Format JPG, JPEG, PNG.
                                    </small>
                                </div>

                                <!-- Tombol -->
                                <div class="d-flex gap-2">
                                    <button type="submit" name="csimpan" value="1" class="btn btn-success">
                                        <i class="bi bi-save"></i>
                                        Simpan
                                    </button>

                                    <a href="./?page=pengumuman" class="btn btn-secondary">
                                        Kembali
                                    </a>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>