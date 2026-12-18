<?php
// Mengambil seluruh data kategori dari database
$dataKategori = $db->show("kategori");
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Kategori</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item active">Kategori</li>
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
                    <h3 class="card-title">Daftar Kategori Barang</h3>

                    <div class="card-tools">
                        <a href="./?page=tambah-kategori" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Kategori
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="60">No.</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($dataKategori)) { ?>

                                <?php $no = 1; ?>
                                <?php foreach ($dataKategori as $kategori) { ?>

                                    <tr>
                                        <td><?php echo $no++; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($kategori['deskripsi'] ?? ''); ?>
                                        </td>

                                        <td>
                                            <a href="./?page=edit-kategori&id=<?php echo $kategori['id']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                                Edit
                                            </a>

                                            <a href="./?page=hapus-kategori&id=<?php echo $kategori['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="4" class="text-center">
                                        Belum ada data kategori.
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