<?php
// Mengambil data barang beserta nama kategorinya
$dataBarang = $db->sql("
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori ON barang.kategori_id = kategori.id
    ORDER BY barang.id DESC
");
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Barang</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item active">Data Barang</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi halaman -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Daftar Barang Persewaan</h3>

                    <div class="card-tools">
                        <a href="./?page=tambah-barang" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Barang
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="50">No.</th>
                                <th width="100">Foto</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                                <th>Harga Sewa</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($dataBarang)) { ?>

                                <?php $no = 1; ?>
                                <?php foreach ($dataBarang as $barang) { ?>

                                    <tr>
                                        <td><?php echo $no++; ?></td>

                                        <td class="text-center">
                                            <?php if (
                                                !empty($barang['foto']) &&
                                                file_exists('../assets/img2/barang/' . basename($barang['foto']))
                                            ) { ?>

                                                <img src="../assets/img2/barang/<?php echo rawurlencode(basename($barang['foto'])); ?>"
                                                    alt="Foto barang" width="75" height="60" style="object-fit: cover;">

                                            <?php } else { ?>
                                                <span class="text-muted">Tidak ada foto</span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($barang['nama_barang']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($barang['nama_kategori'] ?? '-'); ?>
                                        </td>

                                        <td><?php echo (int) $barang['stok']; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($barang['kondisi']); ?>
                                        </td>

                                        <td>
                                            Rp <?php echo number_format((float) $barang['harga_sewa'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <a href="./?page=edit-barang&id=<?php echo (int) $barang['id']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                                Edit
                                            </a>

                                            <a href="./?page=hapus-barang&id=<?php echo (int) $barang['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="8" class="text-center">
                                        Belum ada data barang.
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>

</main>