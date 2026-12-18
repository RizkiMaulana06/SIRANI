<?php
// Mengambil seluruh data pengguna dari database
$dataPengguna = $db->show("users");

// Mengambil ID Admin yang sedang login
$idAdmin = (int) ($_SESSION['id'] ?? 0);

// Menyiapkan penghitung jumlah pengguna berdasarkan role
$totalPengguna = 0;
$totalPengurus = 0;
$totalPelanggan = 0;

// Menghitung jumlah setiap jenis pengguna
if (!empty($dataPengguna)) {
    foreach ($dataPengguna as $p) {
        $totalPengguna++;

        if (($p['role'] ?? '') === 'pengurus') {
            $totalPengurus++;
        } elseif (($p['role'] ?? '') === 'pelanggan') {
            $totalPelanggan++;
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
                    <h3 class="mb-0">Data Pengguna</h3>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">SIRANI</li>
                        <li class="breadcrumb-item active">Data Pengguna</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Isi halaman -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- Ringkasan pengguna -->
            <div class="row mb-3">

                <!-- Total pengguna -->
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card border-primary h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Total Pengguna</h6>
                                    <h3 class="text-primary mb-0">
                                        <?= $totalPengguna; ?>
                                    </h3>
                                </div>
                                <i class="bi bi-people-fill fs-1 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total pengurus -->
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card border-success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Jumlah Pengurus</h6>
                                    <h3 class="text-success mb-0">
                                        <?= $totalPengurus; ?>
                                    </h3>
                                </div>
                                <i class="bi bi-person-badge-fill fs-1 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total pelanggan -->
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card border-info h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Jumlah Pelanggan</h6>
                                    <h3 class="text-info mb-0">
                                        <?= $totalPelanggan; ?>
                                    </h3>
                                </div>
                                <i class="bi bi-person-fill fs-1 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel pengguna -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        Daftar Akun SIRANI
                    </h3>

                    <div class="card-tools">
                        <a href="./?page=tambah-pengguna" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Pengguna
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped table-hover">

                        <thead>
                            <tr>
                                <th width="50">No.</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Role</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($dataPengguna)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($dataPengguna as $p): ?>

                                    <?php
                                    // Menentukan warna badge berdasarkan role
                                    if ($p['role'] === 'admin') {
                                        $warna = 'danger';
                                    } elseif ($p['role'] === 'pengurus') {
                                        $warna = 'success';
                                    } else {
                                        $warna = 'primary';
                                    }
                                    ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($p['nama'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($p['user'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($p['email'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($p['no_hp'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <span class="badge text-bg-<?= $warna; ?>">
                                                <?= ucfirst(htmlspecialchars($p['role'] ?? '-')); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <!-- Tombol edit pengguna -->
                                            <a href="./?page=edit-pengguna&id=<?= (int) $p['id']; ?>"
                                                class="btn btn-warning btn-sm" title="Edit Pengguna">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- Tombol hapus pengguna -->
                                            <?php if ((int) $p['id'] !== $idAdmin): ?>

                                                <a href="./?page=hapus-pengguna&id=<?= (int) $p['id']; ?>"
                                                    class="btn btn-danger btn-sm" title="Hapus Pengguna"
                                                    onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>

                                            <?php else: ?>

                                                <button type="button" class="btn btn-secondary btn-sm" disabled
                                                    title="Tidak dapat menghapus akun sendiri">
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada data pengguna.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>

</main>