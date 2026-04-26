<?php
include 'config.php';

$kontrak_no = $_GET['kontrak_no'] ?? '';

if (empty($kontrak_no)) {
    die("Parameter kontrak_no tidak ditemukan.");
}

// Query data kontrak
$sql_kontrak = "
    SELECT * 
    FROM kontrak 
    WHERE kontrak_no = '$kontrak_no'
";

$result_kontrak = mysqli_query($conn, $sql_kontrak);

if (!$result_kontrak) {
    die("Query error: " . mysqli_error($conn));
}

$kontrak = mysqli_fetch_assoc($result_kontrak);

if (!$kontrak) {
    die("Data kontrak dengan nomor $kontrak_no tidak ditemukan.");
}

// Query jadwal
$sql_jadwal = "
    SELECT * 
    FROM jadwal_angsuran
    WHERE kontrak_no = '$kontrak_no'
    ORDER BY angsuran_ke ASC
";

$result_jadwal = mysqli_query($conn, $sql_jadwal);

if (!$result_jadwal) {
    die("Query jadwal error: " . mysqli_error($conn));
} ?>

<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4" role="alert">
        <strong>Berhasil!</strong> Pembayaran angsuran berhasil dikonfirmasi.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>

<!DOCTYPE html>
<html>

<head>
    <title>Jadwal Angsuran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow rounded-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Jadwal Angsuran</h4>
            </div>

            <div class="card-body">
                <h5>Informasi Kontrak</h5>

                <table class="table table-bordered">
                    <tr>
                        <th>No Kontrak</th>
                        <td><?= htmlspecialchars($kontrak['kontrak_no']) ?></td>
                    </tr>
                    <tr>
                        <th>Nama Client</th>
                        <td><?= htmlspecialchars($kontrak['client_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Pokok Utang</th>
                        <td>Rp <?= number_format($kontrak['pokok_utang'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <th>Angsuran / Bulan</th>
                        <td>Rp <?= number_format($kontrak['angsuran_per_bulan'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <th>Tenor</th>
                        <td><?= $kontrak['tenor'] ?> bulan</td>
                    </tr>
                </table>

                <h5 class="mt-4">Detail Jadwal</h5>

                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Angsuran Ke</th>
                            <th>Tanggal Jatuh Tempo</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($jadwal = mysqli_fetch_assoc($result_jadwal)) { ?>
                            <tr>
                                <td><?= $jadwal['angsuran_ke'] ?></td>
                                <td><?= $jadwal['tanggal_jatuh_tempo'] ?></td>
                                <td>
                                    Rp <?= number_format($jadwal['angsuran_per_bulan'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?php if ($jadwal['payment_status'] == 'PAID') { ?>
                                        <span class="badge rounded-pill px-3 py-2 text-bg-success">
                                            ✓ Paid
                                        </span>
                                    <?php } else { ?>
                                        <span class="badge rounded-pill px-3 py-2 text-bg-warning">
                                            Pending
                                        </span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if ($jadwal['payment_status'] == 'UNPAID') { ?>
                                        <button class="btn btn-success btn-sm rounded-pill px-3" data-bs-toggle="modal"
                                            data-bs-target="#paymentModal<?= $jadwal['id'] ?>">
                                            ✓ Bayar
                                        </button>
                                        <div class="modal fade" id="paymentModal<?= $jadwal['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content rounded-4 border-0 shadow">

                                                    <div class="modal-header border-0">
                                                        <h5 class="modal-title fw-bold">
                                                            Konfirmasi Pembayaran
                                                        </h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <p class="mb-1">
                                                            Apakah Anda yakin ingin mengonfirmasi pembayaran
                                                            <strong>angsuran ke-<?= $jadwal['angsuran_ke'] ?></strong>?
                                                        </p>
                                                    </div>

                                                    <div class="modal-footer border-0">
                                                        <button type="button"
                                                            class="btn btn-outline-secondary rounded-pill px-4"
                                                            data-bs-dismiss="modal">
                                                            Batal
                                                        </button>

                                                        <a href="pay_installment.php?id=<?= $jadwal['id'] ?>&kontrak_no=<?= urlencode($kontrak_no) ?>"
                                                            class="btn btn-success rounded-pill px-4">
                                                            Konfirmasi
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" disabled>
                                            Sudah Dibayar
                                        </button>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>