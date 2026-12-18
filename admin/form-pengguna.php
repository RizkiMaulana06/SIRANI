<?php
// Menentukan apakah form digunakan untuk tambah atau edit
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$edit = ($id > 0);

// Mengambil ID Admin yang sedang login
$idAdmin = (int)($_SESSION['id'] ?? 0);

// Mengambil data pengguna jika sedang mengedit
$dataEdit = null;

if ($edit) {
 // Mengambil data pengguna berdasarkan ID tanpa menggunakan fungsi get()
$hasilEdit = $db->sql("
    SELECT * FROM users
    WHERE id = $id
    LIMIT 1
");

// Mengambil satu baris data pengguna
$dataEdit = !empty($hasilEdit) ? $hasilEdit[0] : null;

    // Jika ID pengguna tidak ditemukan
    if (!$dataEdit) {
        echo "<div class='alert alert-danger'>Data pengguna tidak ditemukan.</div>";
        return;
    }
}

// Menyiapkan pesan kesalahan
$error = "";

// Memproses data ketika tombol simpan ditekan
if (isset($_POST['csimpan'])) {

    // Mengambil data dari form
    $nama = trim($_POST['tnama'] ?? '');
    $user = trim($_POST['tuser'] ?? '');
    $pass = trim($_POST['tpass'] ?? '');
    $email = trim($_POST['temail'] ?? '');
    $no_hp = trim($_POST['tno_hp'] ?? '');
    $role = trim($_POST['trole'] ?? '');

    // Daftar role yang diperbolehkan
    $daftarRole = ['admin', 'pengurus', 'pelanggan'];

    // Validasi data
    if ($nama == "" || $user == "" || $email == "" || $no_hp == "") {
        $error = "Semua data wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (!in_array($role, $daftarRole, true)) {
        $error = "Role pengguna tidak valid.";
    } elseif (!$edit && $pass == "") {
        $error = "Password wajib diisi untuk pengguna baru.";
    } elseif (strlen($pass) > 0 && strlen($pass) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {

        // Mencegah Admin mengubah role akun miliknya sendiri
        if ($edit && $id == $idAdmin) {
            $role = $dataEdit['role'];
        }

        // Memeriksa username agar tidak ada yang sama
        $semuaPengguna = $db->show("users");
        $usernameAda = false;

        foreach ($semuaPengguna as $p) {
            if (
                strtolower($p['user']) == strtolower($user) &&
                (!$edit || (int)$p['id'] != $id)
            ) {
                $usernameAda = true;
                break;
            }
        }

        if ($usernameAda) {
            $error = "Username sudah digunakan. Silakan gunakan username lain.";
        } else {

            // Menyiapkan data pengguna
            $dataSimpan = [
                'nama' => $nama,
                'user' => $user,
                'email' => $email,
                'no_hp' => $no_hp,
                'role' => $role
            ];

            if ($edit) {

                // Mengubah password hanya jika kolom diisi
                if ($pass != "") {
                    $dataSimpan['pass'] = md5($pass);
                }

                // Memperbarui data pengguna
                $hasil = $db->save(
                    "users",
                    $dataSimpan,
                    ['id' => $id]
                );

            } else {

                // Mengenkripsi password menggunakan MD5
                $dataSimpan['pass'] = md5($pass);

                // Menambahkan pengguna baru
                $hasil = $db->insert("users", $dataSimpan);
            }

            // Jika penyimpanan berhasil
            if ($hasil) {
                echo "<script>
                    alert('Data pengguna berhasil disimpan.');
                    window.location.href='./?page=pengguna';
                </script>";
                exit;
            } else {
                $error = "Data pengguna gagal disimpan.";
            }
        }
    }
}

// Mengambil nilai awal form
$namaForm = $_POST['tnama'] ?? ($dataEdit['nama'] ?? '');
$userForm = $_POST['tuser'] ?? ($dataEdit['user'] ?? '');
$emailForm = $_POST['temail'] ?? ($dataEdit['email'] ?? '');
$hpForm = $_POST['tno_hp'] ?? ($dataEdit['no_hp'] ?? '');
$roleForm = $_POST['trole'] ?? ($dataEdit['role'] ?? 'pelanggan');

// Mengamankan teks sebelum ditampilkan
$aman = function ($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
};
?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>
                <?= $edit ? 'Edit Pengguna' : 'Tambah Pengguna'; ?>
            </h3>
        </div>
    </div>

    <!-- Form pengguna -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        <?= $edit ? 'Form Edit Pengguna' : 'Form Tambah Pengguna'; ?>
                    </h3>
                </div>

                <form method="POST">

                    <div class="card-body">

                        <!-- Pesan kesalahan -->
                        <?php if ($error != "") : ?>
                            <div class="alert alert-danger">
                                <?= $aman($error); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Nama lengkap -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                name="tnama"
                                class="form-control"
                                value="<?= $aman($namaForm); ?>"
                                required>
                        </div>

                        <!-- Username -->
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input
                                type="text"
                                name="tuser"
                                class="form-control"
                                value="<?= $aman($userForm); ?>"
                                required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">
                                Password
                                <?php if ($edit) : ?>
                                    <small class="text-muted">
                                        (Kosongkan jika tidak ingin mengubah password)
                                    </small>
                                <?php endif; ?>
                            </label>

                            <input
                                type="password"
                                name="tpass"
                                class="form-control"
                                <?= $edit ? '' : 'required'; ?>
                                minlength="6">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="temail"
                                class="form-control"
                                value="<?= $aman($emailForm); ?>"
                                required>
                        </div>

                        <!-- Nomor HP -->
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input
                                type="text"
                                name="tno_hp"
                                class="form-control"
                                value="<?= $aman($hpForm); ?>"
                                required>
                        </div>

                        <!-- Role pengguna -->
                        <div class="mb-3">
                            <label class="form-label">Role Pengguna</label>

                            <select
                                name="trole"
                                class="form-select"
                                required
                                <?= ($edit && $id == $idAdmin) ? 'disabled' : ''; ?>>

                                <option value="admin"
                                    <?= $roleForm == 'admin' ? 'selected' : ''; ?>>
                                    Admin
                                </option>

                                <option value="pengurus"
                                    <?= $roleForm == 'pengurus' ? 'selected' : ''; ?>>
                                    Pengurus
                                </option>

                                <option value="pelanggan"
                                    <?= $roleForm == 'pelanggan' ? 'selected' : ''; ?>>
                                    Pelanggan
                                </option>

                            </select>

                            <?php if ($edit && $id == $idAdmin) : ?>
                                <small class="text-muted">
                                    Role akun yang sedang digunakan tidak dapat diubah.
                                </small>
                                <input type="hidden" name="trole" value="<?= $aman($roleForm); ?>">
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- Tombol form -->
                    <div class="card-footer">

                        <button
                            type="submit"
                            name="csimpan"
                            class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            Simpan
                        </button>

                        <a href="./?page=pengguna" class="btn btn-secondary">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</main>
