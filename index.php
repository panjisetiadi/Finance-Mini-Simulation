<?php
include 'config.php';

// Summary cards
$total_kontrak = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM kontrak")
)['total'];

$total_outstanding = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(pokok_utang),0) AS total FROM kontrak")
)['total'];

$total_angsuran = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(angsuran_per_bulan),0) AS total FROM kontrak")
)['total'];

// Client list
$clients = mysqli_query($conn, "
    SELECT id, kontrak_no, client_name, angsuran_per_bulan
    FROM kontrak
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f7fa;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Finance App</a>

            <div class="d-flex gap-2">
                <a href="simulation.php" class="btn btn-primary btn-sm">
                    + Simulasi Baru
                </a>
                <a href="report.php" class="btn btn-outline-light btn-sm">
                    Report
                </a>
            </div>
        </div>
        <?php if (isset($_GET['deleted'])) { ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4" role="alert">
                <strong>Berhasil!</strong> Client berhasil dihapus.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php } ?>
    </nav>
    

    <div class="container py-4">

        <!-- Header -->
        <div class="mb-4">
            <h3 class="fw-bold">Dashboard</h3>
            <p class="text-muted mb-0">
                Ringkasan kontrak dan data client
            </p>
        </div>

        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <small class="text-muted">Total Contract</small>
                        <h3 class="mb-0 fw-bold">
                            <?= $total_kontrak ?>
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <small class="text-muted">Outstanding</small>
                        <h3 class="mb-0 fw-bold">
                            Rp <?= number_format($total_outstanding, 0, ',', '.') ?>
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <small class="text-muted">Total Installment</small>
                        <h3 class="mb-0 fw-bold">
                            Rp <?= number_format($total_angsuran, 0, ',', '.') ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client Table -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Client List</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No Kontrak</th>
                                <th>Client Name</th>
                                <th>Total Angsuran</th>
                                <th width="220">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($clients)) { ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($row['kontrak_no']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['client_name']) ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format($row['angsuran_per_bulan'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="schedule.php?kontrak_no=<?= urlencode($row['kontrak_no']) ?>"
                                                class="btn btn-outline-primary btn-sm">
                                                Detail
                                            </a>

                                            <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal<?= $row['id'] ?>">
                                                Delete
                                            </button>
                                            <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content rounded-4 border-0 shadow">

                                                        <div class="modal-header border-0">
                                                            <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <p class="mb-1">
                                                                Apakah Anda yakin ingin menghapus client
                                                                <strong><?= htmlspecialchars($row['client_name']) ?></strong>?
                                                            </p>
                                                            <small class="text-muted">
                                                                Semua data jadwal angsuran juga akan terhapus.
                                                            </small>
                                                        </div>

                                                        <div class="modal-footer border-0">
                                                            <button type="button"
                                                                class="btn btn-outline-secondary rounded-pill px-4"
                                                                data-bs-dismiss="modal">
                                                                Batal
                                                            </button>

                                                            <a href="delete_client.php?id=<?= $row['id'] ?>"
                                                                class="btn btn-danger rounded-pill px-4">
                                                                Hapus
                                                            </a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>