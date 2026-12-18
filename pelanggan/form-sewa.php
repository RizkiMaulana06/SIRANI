<?php
// Mengambil ID barang dari URL
$idBarang = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data barang dan kategorinya
$dataBarang = $db->sql("
    SELECT
        barang.*,
        kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori ON barang.kategori_id = kategori.id
    WHERE barang.id = $idBarang
");

// Memeriksa apakah barang tersedia
if (empty($dataBarang)):
    ?>

    <div class="app-content p-3">
        <div class="alert alert-danger">
            Barang tidak ditemukan.
        </div>
        <a href="./?page=katalog" class="btn btn-secondary">
            Kembali ke Katalog
        </a>
    </div>

    <?php
    return;
endif;

$b = $dataBarang[0];

// Memastikan stok masih tersedia
if ((int) $b['stok'] <= 0):
    ?>

    <div class="app-content p-3">
        <div class="alert alert-warning">
            Maaf, barang ini sedang tidak tersedia.
        </div>
        <a href="./?page=katalog" class="btn btn-secondary">
            Kembali ke Katalog
        </a>
    </div>

    <?php return; endif; ?>

<main class="app-main">

    <!-- Judul halaman -->
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Form Penyewaan</h3>
            <p class="text-muted">
                Lengkapi data untuk mengajukan penyewaan barang.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <form action="proses-sewa.php" method="POST">

                <input type="hidden" name="barang_id" value="<?= (int) $b['id']; ?>">

                <!-- Informasi barang -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            Informasi Barang
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <?php if (!empty($b['foto'])): ?>

                                    <img src="../assets/img2/barang/<?= rawurlencode(basename($b['foto'])); ?>"
                                        class="img-fluid rounded" style="width:100%; height:220px; object-fit:cover;"
                                        alt="Foto barang">

                                <?php else: ?>

                                    <div class="bg-light rounded d-flex
                                                align-items-center justify-content-center" style="height:220px;">
                                        <i class="bi bi-image fs-1 text-muted"></i>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="col-md-8">

                                <h4 class="fw-bold">
                                    <?= htmlspecialchars($b['nama_barang']); ?>
                                </h4>

                                <p class="text-muted mb-2">
                                    <?= htmlspecialchars($b['nama_kategori'] ?? '-'); ?>
                                </p>

                                <p>
                                    <?= nl2br(htmlspecialchars($b['deskripsi'] ?? '')); ?>
                                </p>

                                <p class="mb-2">
                                    Kondisi:
                                    <strong>
                                        <?= htmlspecialchars($b['kondisi']); ?>
                                    </strong>
                                </p>

                                <p class="mb-2">
                                    Stok tersedia:
                                    <strong>
                                        <?= (int) $b['stok']; ?> unit
                                    </strong>
                                </p>

                                <!-- Informasi ketersediaan berdasarkan tanggal -->
                                <div id="infoKetersediaan" class="alert alert-secondary mt-3">
                                    <i class="bi bi-calendar-check me-1"></i>
                                    Pilih tanggal mulai dan selesai untuk memeriksa ketersediaan.
                                </div>

                                <h4 class="text-success fw-bold">
                                    Rp <?= number_format(
                                        (float) $b['harga_sewa'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                    <small class="text-muted fs-6">
                                        / hari
                                    </small>
                                </h4>

                            </div>

                        </div>

                    </div>
                </div>

                <!-- Form data penyewaan -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            Data Penyewaan
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Jumlah Barang
                                </label>

                                <input type="number" name="jumlah" id="jumlah" class="form-control" min="1"
                                    max="<?= (int) $b['stok']; ?>" value="1" required>

                                <small class="text-muted">
                                    Maksimal <?= (int) $b['stok']; ?> unit.
                                </small>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Tanggal Mulai
                                </label>

                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                    min="<?= date('Y-m-d'); ?>" required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Tanggal Selesai
                                </label>

                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                    min="<?= date('Y-m-d'); ?>" required>

                                <small class="text-muted">
                                    Tanggal selesai tidak dihitung sebagai hari sewa.
                                </small>

                            </div>

                            <div class="col-12 mb-3">

                                <label class="form-label">
                                    Catatan Tambahan
                                </label>

                                <textarea name="catatan" class="form-control" rows="3"
                                    placeholder="Tambahkan catatan jika diperlukan..."></textarea>

                            </div>

                            <!-- Pilihan metode pembayaran -->
                            <div class="col-12 mb-3">

                                <label class="form-label fw-semibold">
                                    Metode Pembayaran
                                </label>

                                <div class="row">

                                    <!-- Transfer Bank -->
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check border rounded p-3">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                id="transfer" value="transfer" required>

                                            <label class="form-check-label" for="transfer">
                                                <i class="bi bi-bank me-2"></i>
                                                Transfer Bank
                                            </label>
                                        </div>
                                    </div>

                                    <!-- QRIS -->
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check border rounded p-3">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                id="qris" value="qris" required>

                                            <label class="form-check-label" for="qris">
                                                <i class="bi bi-qr-code me-2"></i>
                                                QRIS
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                <small class="text-muted">
                                    Pembayaran harus dilakukan maksimal 24 jam setelah pengajuan.
                                </small>

                            </div>

                        </div>

                    </div>
                </div>

                <!-- Perhitungan biaya -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            Ringkasan Biaya
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="row mb-2">
                            <div class="col-6">Harga per hari</div>
                            <div class="col-6 text-end">
                                Rp <?= number_format(
                                    (float) $b['harga_sewa'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6">Jumlah barang</div>
                            <div class="col-6 text-end" id="tampilJumlah">
                                1 unit
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6">Durasi sewa</div>
                            <div class="col-6 text-end" id="tampilDurasi">
                                0 hari
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-6">
                                <strong>Total Biaya</strong>
                            </div>

                            <div class="col-6 text-end">
                                <h4 class="fw-bold text-success" id="totalBiaya">
                                    Rp 0
                                </h4>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tombol -->
                <div class="mb-4">

                    <button type="submit" class="btn btn-success" id="tombolAjukan">
                        <i class="bi bi-send me-1"></i>
                        Ajukan Penyewaan
                    </button>

                    <a href="./?page=katalog" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>
</main>

<!-- Menghitung total biaya secara otomatis -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const harga = <?= (float) $b['harga_sewa']; ?>;

        const jumlah = document.getElementById('jumlah');
        const mulai = document.getElementById('tanggal_mulai');
        const selesai = document.getElementById('tanggal_selesai');

        const tampilJumlah = document.getElementById('tampilJumlah');
        const tampilDurasi = document.getElementById('tampilDurasi');
        const totalBiaya = document.getElementById('totalBiaya');
        const tombol = document.getElementById('tombolAjukan');
        // Menyiapkan pemeriksaan ketersediaan barang
        const infoKetersediaan = document.getElementById('infoKetersediaan');

        let stokTanggalTersedia = null;
        let nomorPemeriksaan = 0;

        // Memeriksa stok berdasarkan tanggal yang dipilih
        async function cekKetersediaan() {

            const pemeriksaanSaatIni = ++nomorPemeriksaan;

            const mulaiValue = mulai.value;
            const selesaiValue = selesai.value;

            stokTanggalTersedia = null;

            if (!mulaiValue || !selesaiValue || selesaiValue <= mulaiValue) {
                infoKetersediaan.className = 'alert alert-secondary mt-3';
                infoKetersediaan.textContent =
                    'Pilih tanggal mulai dan selesai untuk memeriksa ketersediaan.';

                hitungTotal();
                return;
            }


            infoKetersediaan.className = 'alert alert-info mt-3';
            infoKetersediaan.textContent = 'Sedang memeriksa ketersediaan barang...';

            tombol.disabled = true;

            try {

                const url = 'cek-ketersediaan.php'
                    + '?barang_id=<?= (int) $b['id']; ?>'
                    + '&tanggal_mulai=' + encodeURIComponent(mulaiValue)
                    + '&tanggal_selesai=' + encodeURIComponent(selesaiValue);

                const response = await fetch(url);
                const hasil = await response.json();

                // Mengabaikan hasil pemeriksaan lama
                if (pemeriksaanSaatIni !== nomorPemeriksaan) {
                    return;
                }

                if (!hasil.success) {
                    infoKetersediaan.className = 'alert alert-danger mt-3';
                    infoKetersediaan.textContent = hasil.message;
                    stokTanggalTersedia = 0;
                } else {

                    stokTanggalTersedia = hasil.stok_tersedia;

                    if (hasil.stok_tersedia > 0) {
                        infoKetersediaan.className = 'alert alert-success mt-3';

                        infoKetersediaan.textContent =
                            'Tersedia ' + hasil.stok_tersedia +
                            ' dari ' + hasil.stok_total + ' unit untuk tanggal tersebut.';
                    } else {
                        infoKetersediaan.className = 'alert alert-danger mt-3';
                        infoKetersediaan.textContent = hasil.message;
                    }
                }

            } catch (error) {

                stokTanggalTersedia = null;

                infoKetersediaan.className = 'alert alert-danger mt-3';
                infoKetersediaan.textContent =
                    'Gagal memeriksa ketersediaan. Silakan coba kembali.';

            }

            hitungTotal();
        }

        function hitungTotal() {

            const qty = parseInt(jumlah.value) || 0;

            tampilJumlah.textContent = qty + ' unit';

            if (!mulai.value || !selesai.value) {
                tampilDurasi.textContent = '0 hari';
                totalBiaya.textContent = 'Rp 0';
                tombol.disabled = true;
                return;
            }

            const t1 = new Date(mulai.value + 'T00:00:00');
            const t2 = new Date(selesai.value + 'T00:00:00');

            const durasi = Math.round((t2 - t1) / 86400000);

            if (durasi <= 0 || qty <= 0 || qty > <?= (int) $b['stok']; ?>) {
                tampilDurasi.textContent = 'Tanggal tidak valid';
                totalBiaya.textContent = 'Rp 0';
                tombol.disabled = true;
                return;
            }

            const total = harga * qty * durasi;

            tampilDurasi.textContent = durasi + ' hari';

            totalBiaya.textContent = 'Rp ' +
                total.toLocaleString('id-ID');

            // Tombol hanya aktif jika stok pada tanggal tersebut mencukupi
            tombol.disabled =
                stokTanggalTersedia === null ||
                stokTanggalTersedia <= 0 ||
                qty > stokTanggalTersedia;
        }

        jumlah.addEventListener('input', hitungTotal);
        mulai.addEventListener('change', function () {
            selesai.min = mulai.value;
            cekKetersediaan();
        });

        selesai.addEventListener('change', cekKetersediaan);

        jumlah.addEventListener('input', hitungTotal);

        hitungTotal();
    });
</script>