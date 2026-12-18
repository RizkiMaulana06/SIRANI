<?php
// Memeriksa apakah form digunakan untuk mengedit barang
$edit = isset($_GET['id']) && (int)$_GET['id'] > 0;
$id = $edit ? (int)$_GET['id'] : 0;

$dataEdit = null;

// Mengambil data barang yang akan diedit
if ($edit) {
    $hasilBarang = $db->sql("
        SELECT *
        FROM barang
        WHERE id = $id
        LIMIT 1
    ");

    if (empty($hasilBarang)) {
        echo "<script>
            alert('Data barang tidak ditemukan!');
            window.location.href='./?page=barang';
        </script>";
        exit;
    }

    $dataEdit = $hasilBarang[0];
}

// Mengambil daftar kategori
$dataKategori = $db->show("kategori");

// Memproses form ketika tombol simpan ditekan
if (isset($_POST['csimpan'])) {

    // Mengambil data dari formulir
    $nama = trim($_POST['tnama'] ?? '');
    $kategori = (int)($_POST['tkategori'] ?? 0);
    $deskripsi = trim($_POST['tdeskripsi'] ?? '');
    $stok = (int)($_POST['tstok'] ?? 0);
    $kondisi = trim($_POST['tkondisi'] ?? '');
    $harga = (float)($_POST['tharga'] ?? 0);

    // Memeriksa kategori di database
    $hasilKategori = $db->sql("
        SELECT id
        FROM kategori
        WHERE id = $kategori
        LIMIT 1
    ");

    $kategoriValid = !empty($hasilKategori);

    // Memeriksa kelengkapan data
    if (
        $nama === '' ||
        !$kategoriValid ||
        $stok < 0 ||
        $harga < 0 ||
        $kondisi === ''
    ) {
        echo "<script>
            alert('Periksa kembali data barang yang diisi!');
        </script>";
    } else {

        // Mempertahankan foto lama jika tidak ada foto baru
        $foto = $dataEdit['foto'] ?? '';
        $folderFoto = '../assets/img2/barang/';

        // Memastikan folder foto tersedia
        if (!is_dir($folderFoto)) {
            mkdir($folderFoto, 0755, true);
        }

        $fotoValid = true;

        // Memeriksa apakah pengguna mengunggah foto baru
        if (
            isset($_FILES['tfoto']) &&
            $_FILES['tfoto']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            // Memeriksa kesalahan upload
            if ($_FILES['tfoto']['error'] !== UPLOAD_ERR_OK) {
                echo "<script>alert('Foto gagal diunggah!');</script>";
                $fotoValid = false;

            } elseif ($_FILES['tfoto']['size'] > 2 * 1024 * 1024) {
                echo "<script>alert('Ukuran foto maksimal 2 MB!');</script>";
                $fotoValid = false;

            } else {

                // Memeriksa jenis file berdasarkan isi file
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['tfoto']['tmp_name']);

                $jenisFoto = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($jenisFoto[$mime])) {
                    echo "<script>alert('Foto harus JPG, PNG, atau WEBP!');</script>";
                    $fotoValid = false;

                } else {

                    // Membuat nama foto unik
                    $namaFoto = uniqid('barang_', true) . '.' . $jenisFoto[$mime];

                    // Memindahkan foto ke folder tujuan
                    if (move_uploaded_file(
                        $_FILES['tfoto']['tmp_name'],
                        $folderFoto . $namaFoto
                    )) {

                        // Menyimpan nama foto baru
                        $foto = $namaFoto;

                    } else {
                        echo "<script>alert('Foto tidak dapat disimpan!');</script>";
                        $fotoValid = false;
                    }
                }
            }
        }

        // Menyimpan data barang jika foto valid
        if ($fotoValid) {

            $dataSimpan = [
                'kategori_id' => $kategori,
                'nama_barang' => $nama,
                'deskripsi' => $deskripsi,
                'stok' => $stok,
                'kondisi' => $kondisi,
                'foto' => $foto,
                'harga_sewa' => $harga
            ];

            if ($edit) {
                // Memperbarui data barang
                $hasil = $db->save(
                    "barang",
                    $dataSimpan,
                    ['id' => $id]
                );
            } else {
                // Menambahkan barang baru
                $hasil = $db->insert("barang", $dataSimpan);
            }

            // Memeriksa hasil penyimpanan
            if ($hasil !== false) {

                // Menghapus foto lama setelah data berhasil diperbarui
                if (
                    $edit &&
                    !empty($dataEdit['foto']) &&
                    $foto !== $dataEdit['foto']
                ) {
                    $fotoLama = $folderFoto . basename($dataEdit['foto']);

                    if (is_file($fotoLama)) {
                        unlink($fotoLama);
                    }
                }

                echo "<script>
                    alert('Data barang berhasil disimpan!');
                    window.location.href='./?page=barang';
                </script>";
                exit;

            } else {
                echo "<script>alert('Data barang gagal disimpan!');</script>";
            }
        }
    }
}
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">
                        <?= $edit ? 'Edit Barang' : 'Tambah Barang'; ?>
                    </h3>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item">
                            <a href="./?page=barang">Barang</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <?= $edit ? 'Edit' : 'Tambah'; ?>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Form barang -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Form Data Barang</h3>
                </div>

                <form method="POST" enctype="multipart/form-data">

                    <div class="card-body">

                        <!-- Nama barang -->
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input
                                type="text"
                                name="tnama"
                                class="form-control"
                                value="<?= htmlspecialchars($dataEdit['nama_barang'] ?? ''); ?>"
                                required
                            >
                        </div>

                        <!-- Kategori barang -->
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>

                            <select name="tkategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>

                                <?php foreach ($dataKategori as $kategoriData) { ?>
                                    <option
                                        value="<?= (int)$kategoriData['id']; ?>"
                                        <?= (($dataEdit['kategori_id'] ?? '') == $kategoriData['id']) ? 'selected' : ''; ?>
                                    >
                                        <?= htmlspecialchars($kategoriData['nama_kategori']); ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <!-- Deskripsi barang -->
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea
                                name="tdeskripsi"
                                class="form-control"
                                rows="3"
                            ><?= htmlspecialchars($dataEdit['deskripsi'] ?? ''); ?></textarea>
                        </div>

                        <!-- Stok barang -->
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input
                                type="number"
                                name="tstok"
                                class="form-control"
                                min="0"
                                value="<?= htmlspecialchars((string)($dataEdit['stok'] ?? '0')); ?>"
                                required
                            >
                        </div>

                        <!-- Kondisi barang -->
                        <div class="mb-3">
                            <label class="form-label">Kondisi Barang</label>

                            <select name="tkondisi" class="form-select" required>
                                <option value="">-- Pilih Kondisi --</option>

                                <?php
                                $pilihanKondisi = [
                                    'Baik',
                                    'Rusak Ringan',
                                    'Rusak Berat'
                                ];

                                foreach ($pilihanKondisi as $pilihan) {
                                ?>
                                    <option
                                        value="<?= $pilihan; ?>"
                                        <?= (($dataEdit['kondisi'] ?? '') == $pilihan) ? 'selected' : ''; ?>
                                    >
                                        <?= $pilihan; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <!-- Harga sewa -->
                        <div class="mb-3">
                            <label class="form-label">Harga Sewa (Rp)</label>
                            <input
                                type="number"
                                name="tharga"
                                class="form-control"
                                min="0"
                                step="0.01"
                                value="<?= htmlspecialchars((string)($dataEdit['harga_sewa'] ?? '0')); ?>"
                                required
                            >
                        </div>

                        <!-- Foto barang -->
                        <div class="mb-3">
                            <label class="form-label">Foto Barang</label>

                            <input
                                type="file"
                                name="tfoto"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small class="text-muted">
                                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        <!-- Foto lama -->
                        <?php if (!empty($dataEdit['foto'])) { ?>
                            <div class="mb-3">
                                <label class="form-label">Foto Saat Ini</label>
                                <br>

                                <img
                                    src="../assets/img2/barang/<?= rawurlencode(basename($dataEdit['foto'])); ?>"
                                    width="150"
                                    alt="Foto barang saat ini"
                                >
                            </div>
                        <?php } ?>

                    </div>

                    <div class="card-footer">

                        <button
                            type="submit"
                            name="csimpan"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-save"></i>
                            Simpan
                        </button>

                        <a href="./?page=barang" class="btn btn-secondary">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</main>
