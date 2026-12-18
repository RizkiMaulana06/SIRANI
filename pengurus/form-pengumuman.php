<?php
// Mengambil ID pengumuman dari URL
$id = (int) ($_GET['id'] ?? 0);

// Menyiapkan data kosong untuk formulir tambah
$data = [
    'judul' => '',
    'isipengumuman' => '',
    'gambar' => ''
];

// Mengambil data lama jika sedang melakukan edit
if ($id > 0) {
    $hasil = $db->sql("
        SELECT *
        FROM pengumuman
        WHERE id = $id
        LIMIT 1
    ");

    // Memastikan data ditemukan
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

    // Menyiapkan nama gambar lama
    $namafile = $data['gambar'] ?? '';

    // Memeriksa apakah pengguna memilih gambar baru
    if (
        isset($_FILES['tfile']) &&
        $_FILES['tfile']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        // Memeriksa apakah upload berhasil
        if ($_FILES['tfile']['error'] !== UPLOAD_ERR_OK) {
            echo "<script>alert('Gagal mengunggah gambar!');</script>";
        } else {

            $tfile = $_FILES['tfile'];

            // Memeriksa ekstensi gambar
            $ekstensi = strtolower(
                pathinfo($tfile['name'], PATHINFO_EXTENSION)
            );

            $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensiDiizinkan)) {
                echo "<script>alert('Format gambar harus JPG, JPEG, PNG, atau WEBP!');</script>";
            } elseif ($tfile['size'] > 2 * 1024 * 1024) {
                echo "<script>alert('Ukuran gambar maksimal 2 MB!');</script>";
            } else {

                // Membuat nama file baru agar tidak bertabrakan
                $namafile = 'pengumuman_' . uniqid() . '.' . $ekstensi;

                // Menentukan folder penyimpanan gambar
                $folder = "../assets/img2/";

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                // Memindahkan gambar ke folder penyimpanan
                if (
                    !move_uploaded_file(
                        $tfile['tmp_name'],
                        $folder . $namafile
                    )
                ) {
                    echo "<script>alert('Gambar gagal disimpan!');</script>";
                    $namafile = $data['gambar'] ?? '';
                }
            }
        }
    }

    // Menyimpan data jika judul dan isi tidak kosong
    if ($tjudul !== '' && $tisi !== '') {

        // Menyimpan pengumuman baru
        if ($id <= 0) {

            $db->insert("pengumuman", [
                'judul' => $tjudul,
                'isipengumuman' => $tisi,
                'waktu' => $waktu,
                'gambar' => $namafile
            ]);

        } else {

            // Memperbarui pengumuman lama
            $db->save("pengumuman", [
                'judul' => $tjudul,
                'isipengumuman' => $tisi,
                'waktu' => $waktu,
                'gambar' => $namafile
            ], [
                'id' => $id
            ]);
        }

        // Kembali ke halaman pengumuman
        echo "<script>
            alert('Data pengumuman berhasil disimpan!');
            window.location.assign('./?page=pengumuman');
        </script>";
        exit;

    } else {
        echo "<script>alert('Judul dan isi pengumuman wajib diisi!');</script>";
    }
}
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        <?= $id > 0 ? 'Edit Pengumuman' : 'Tambah Pengumuman'; ?>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item">
                            <a href="./?page=pengumuman">Pengumuman</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <?= $id > 0 ? 'Edit' : 'Tambah'; ?>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi halaman -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Formulir Data Pengumuman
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

                                    <textarea name="tisi" class="form-control" rows="5"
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
                                                alt="Gambar pengumuman" style="max-width: 200px; max-height: 150px;">
                                            <p class="text-muted small">
                                                Gambar saat ini
                                            </p>
                                        </div>
                                    <?php endif; ?>

                                    <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png,.webp">

                                    <small class="text-muted">
                                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                    </small>
                                </div>

                                <!-- Tombol -->
                                <div class="d-flex gap-2">
                                    <button type="submit" name="csimpan" class="btn btn-success">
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