<?php
// Mengambil ID pelanggan dan penyewaan
$idPelanggan = (int)($_SESSION['id'] ?? 0);
$idPenyewaan = (int)($_GET['id'] ?? 0);

// Mengambil data penyewaan milik pelanggan
$dataSewa = $db->sql("
    SELECT *
    FROM penyewaan
    WHERE id = $idPenyewaan
    AND user_id = $idPelanggan
");

// Memastikan penyewaan ditemukan
if (empty($dataSewa)) {
    echo '<div class="alert alert-danger">
        Data penyewaan tidak ditemukan.
    </div>';
    return;
}

$sewa = $dataSewa[0];

// Mengambil data pembayaran
$dataPembayaran = $db->sql("
    SELECT *
    FROM pembayaran
    WHERE penyewaan_id = $idPenyewaan
");

if (empty($dataPembayaran)) {
    echo '<div class="alert alert-danger">
        Data pembayaran tidak ditemukan.
    </div>';
    return;
}

$bayar = $dataPembayaran[0];

// Mengambil konfigurasi rekening dan QRIS
require_once '../config-pembayaran.php';

// Menghitung sisa waktu pembayaran
$batasWaktu = strtotime($sewa['batas_pembayaran']);
$sisaWaktu = $batasWaktu - time();

// Memeriksa status pembayaran
$statusBayar = $bayar['status_pembayaran'];
?>

<div class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Pembayaran Penyewaan</h3>
            <p class="text-muted">
                Selesaikan pembayaran untuk pengajuan penyewaan Anda.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- Informasi tagihan -->
            <div class="card mb-3">

                <div class="card-header">
                    <h5 class="mb-0">Informasi Tagihan</h5>
                </div>

                <div class="card-body">

                    <div class="row mb-2">
                        <div class="col-5">Kode Sewa</div>
                        <div class="col-7 fw-semibold">
                            <?= htmlspecialchars($sewa['kode_sewa']); ?>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-5">Tanggal Pengajuan</div>
                        <div class="col-7">
                            <?= htmlspecialchars($sewa['tanggal_pengajuan']); ?>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-5">Total Pembayaran</div>
                        <div class="col-7 fw-bold text-success">
                            Rp <?= number_format(
                                (float)$bayar['jumlah_bayar'],
                                0, ',', '.'
                            ); ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-5">Metode Pembayaran</div>
                        <div class="col-7">
                            <?= $bayar['metode_pembayaran'] == 'transfer'
                                ? 'Transfer Bank'
                                : 'QRIS'; ?>
                        </div>
                    </div>

                </div>
            </div>

            <?php if ($statusBayar == 'lunas') : ?>

                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    Pembayaran sudah lunas.
                </div>

            <?php elseif ($statusBayar == 'menunggu_verifikasi') : ?>

                <div class="alert alert-info">
                    <i class="bi bi-clock-history me-2"></i>
                    Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi pengurus.
                </div>

            <?php elseif ($sisaWaktu <= 0) : ?>

                <div class="alert alert-danger">
                    Batas pembayaran telah berakhir.
                    Silakan periksa status penyewaan pada riwayat.
                </div>

            <?php elseif (
                in_array($statusBayar, ['belum_bayar', 'ditolak'], true)
            ) : ?>

                <!-- Batas waktu -->
                <div class="card mb-3">
                    <div class="card-body text-center">

                        <h6 class="text-muted">Batas Waktu Pembayaran</h6>

                        <h3 class="fw-bold text-danger" id="hitungMundur">
                            Menghitung waktu...
                        </h3>

                        <small class="text-muted">
                            Pembayaran harus diselesaikan dalam 24 jam.
                        </small>

                    </div>
                </div>

                <!-- Informasi pembayaran -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h5 class="mb-0">Informasi Pembayaran</h5>
                    </div>

                    <div class="card-body">

                        <?php if ($bayar['metode_pembayaran'] == 'transfer') : ?>

                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-bank me-2"></i>
                                Transfer Bank
                            </h6>

                            <div class="alert alert-light border">

                                <p class="mb-2">
                                    Bank:
                                    <strong>
                                        <?= htmlspecialchars($rekeningPembayaran['bank']); ?>
                                    </strong>
                                </p>

                                <p class="mb-2">
                                    Nomor Rekening:
                                    <strong>
                                        <?= htmlspecialchars($rekeningPembayaran['nomor_rekening']); ?>
                                    </strong>
                                </p>

                                <p class="mb-0">
                                    Atas Nama:
                                    <strong>
                                        <?= htmlspecialchars($rekeningPembayaran['atas_nama']); ?>
                                    </strong>
                                </p>

                            </div>

                        <?php else : ?>

                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-qr-code me-2"></i>
                                Pembayaran QRIS
                            </h6>

                            <div class="text-center">

                                <img
                                src="../assets/img2/pembayaran/QR.jpeg"
                                alt="QRIS SIRANI"
                                class="img-fluid"
                                style="max-width: 300px; height: auto;"
                                >

                                <p class="text-muted mt-2">
                                    Silakan pindai kode QRIS untuk melakukan pembayaran.
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>
                </div>

                <!-- Form unggah bukti pembayaran -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h5 class="mb-0">Unggah Bukti Pembayaran</h5>
                    </div>

                    <div class="card-body">

                        <?php if ($statusBayar == 'ditolak') : ?>

    <div class="alert alert-danger">
        <h6 class="fw-bold">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Pembayaran Ditolak
        </h6>

        <p class="mb-2">
            Bukti pembayaran sebelumnya belum dapat diterima.
        </p>

        <strong>Alasan Penolakan:</strong>

        <div class="mt-1">
            <?= !empty($bayar['catatan'])
                ? nl2br(htmlspecialchars($bayar['catatan']))
                : 'Pengurus belum memberikan alasan penolakan.'; ?>
        </div>

        <hr>

        <p class="mb-0">
            Silakan perbaiki pembayaran dan unggah kembali bukti pembayaran
            sebelum batas waktu berakhir.
        </p>
    </div>

<?php endif; ?>
                        <form
                            action="proses-pembayaran.php"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            <input
                                type="hidden"
                                name="penyewaan_id"
                                value="<?= $idPenyewaan; ?>"
                            >

                            <div class="mb-3">

                                <label class="form-label">
                                    Foto Bukti Pembayaran
                                </label>

                                <input
                                    type="file"
                                    name="bukti_pembayaran"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png"
                                    required
                                >

                                <small class="text-muted">
                                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                </small>

                            </div>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-upload me-1"></i>
                                Kirim Bukti Pembayaran
                            </button>

                        </form>

                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php if (
    $sisaWaktu > 0 &&
    in_array($statusBayar, ['belum_bayar', 'ditolak'], true)
) : ?>

<script>
// Menghitung mundur batas pembayaran
const batasWaktu = <?= $batasWaktu; ?> * 1000;

function hitungMundur() {

    const sekarang = new Date().getTime();
    const selisih = batasWaktu - sekarang;

    if (selisih <= 0) {
        document.getElementById('hitungMundur').textContent =
            'Waktu pembayaran habis';

        location.reload();
        return;
    }

    const jam = Math.floor(selisih / 3600000);
    const menit = Math.floor((selisih % 3600000) / 60000);
    const detik = Math.floor((selisih % 60000) / 1000);

    document.getElementById('hitungMundur').textContent =
        jam + ' jam ' + menit + ' menit ' + detik + ' detik';
}

hitungMundur();
setInterval(hitungMundur, 1000);
</script>

<?php endif; ?>