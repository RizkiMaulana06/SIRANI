<?php
// Mengambil ID pelanggan yang sedang login
$id = (int) ($_SESSION['id'] ?? 0);

// Mengambil data profil pelanggan
$dataProfil = $db->sql("
    SELECT *
    FROM users
    WHERE id = $id
    LIMIT 1
");

if (empty($dataProfil)) {
    echo '<div class="alert alert-danger m-3">Data profil tidak ditemukan.</div>';
    return;
}

$profil = $dataProfil[0];

// Menentukan foto profil
$foto = !empty($profil['foto_profil'])
    ? '../assets/img2/profil/' . basename($profil['foto_profil'])
    : '../assets/img/user.png';
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Profil Saya</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if (!empty($_SESSION['pesan_profil'])): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($_SESSION['pesan_profil']); ?>
                </div>
                <?php unset($_SESSION['pesan_profil']); ?>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8">

                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h5 class="card-title">Informasi Akun</h5>
                        </div>

                        <form action="proses-profil.php" method="POST" enctype="multipart/form-data">

                            <div class="card-body">

                                <div class="text-center mb-4">
                                    <img src="<?= htmlspecialchars($foto); ?>" class="rounded-circle shadow"
                                        style="width:120px;height:120px;object-fit:cover;" alt="Foto Profil">
                                    <div class="mt-2">
                                        <label class="form-label">Foto Profil</label>
                                        <input type="file" name="foto_profil" class="form-control"
                                            accept=".jpg,.jpeg,.png,.webp">
                                        <small class="text-muted">
                                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                        </small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control"
                                        value="<?= htmlspecialchars($profil['nama']); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="user" class="form-control"
                                        value="<?= htmlspecialchars($profil['user']); ?>" required>
                                </div>

                                <hr>

                                <h6>Ganti Password</h6>
                                <small class="text-muted">
                                    Kosongkan bagian password jika tidak ingin menggantinya.
                                </small>

                                <div class="mb-3 mt-3">
                                    <label class="form-label">Password Lama</label>
                                    <input type="password" name="password_lama" class="form-control"
                                        autocomplete="current-password">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="password_baru" class="form-control"
                                        autocomplete="new-password">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="konfirmasi_password" class="form-control"
                                        autocomplete="new-password">
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Simpan Perubahan
                                </button>
                                <a href="./?page=beranda" class="btn btn-secondary">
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