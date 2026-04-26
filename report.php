<?php
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$tanggal_acuan = $_GET['tanggal_acuan'] ?? date('Y-m-d');
$client_name = trim($_GET['client_name'] ?? '');

// Query report dengan LEFT JOIN supaya client tetap tampil
$sql = "
    SELECT 
        j.kontrak_no,
        COALESCE(k.client_name, 'Client Tidak Ditemukan') AS client_name,
        j.angsuran_ke,
        j.angsuran_per_bulan,
        j.tanggal_jatuh_tempo,
        DATEDIFF('$tanggal_acuan', j.tanggal_jatuh_tempo) AS hari_keterlambatan,
        ROUND(
            j.angsuran_per_bulan * 0.001 *
            DATEDIFF('$tanggal_acuan', j.tanggal_jatuh_tempo),
            0
        ) AS total_denda
    FROM jadwal_angsuran j
    LEFT JOIN kontrak k
        ON TRIM(j.kontrak_no) = TRIM(k.kontrak_no)
    WHERE j.tanggal_jatuh_tempo < '$tanggal_acuan'
      AND j.payment_status = 'UNPAID'
";

if (!empty($client_name)) {
  $sql .= " AND k.client_name LIKE '%$client_name%'";
}

$sql .= " ORDER BY j.tanggal_jatuh_tempo ASC";

$query = mysqli_query($conn, $sql);

if (!$query) {
  die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Denda Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f7fa;">

  <!-- NAVBAR SAMA UNTUK SEMUA HALAMAN -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Finance App</a>

      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="index.php">Dashboard</a>
        <a class="nav-link" href="simulation.php">Simulasi</a>
        <a class="nav-link active" href="report.php">Denda Report</a>
      </div>
    </div>
  </nav>

  <div class="container py-4">

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-header bg-white">
        <h4 class="mb-0">Denda Report</h4>
      </div>

      <div class="card-body">

        <!-- FILTER -->
        <form method="GET" class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label">Nama Client</label>
            <input type="text" name="client_name" class="form-control" value="<?= htmlspecialchars($client_name) ?>"
              placeholder="Cari nama client">
          </div>

          <div class="col-md-4">
            <label class="form-label">Tanggal Acuan</label>
            <input type="date" name="tanggal_acuan" class="form-control" value="<?= $tanggal_acuan ?>">
          </div>

          <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary w-100">
              Filter Report
            </button>
          </div>
        </form>

        <!-- TABLE -->
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>No Kontrak</th>
                <th>Client</th>
                <th>Angsuran Ke</th>
                <th>Jatuh Tempo</th>
                <th>Hari Telat</th>
                <th>Total Denda</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($query) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                  <tr>
                    <td><?= htmlspecialchars($row['kontrak_no']) ?></td>
                    <td><?= htmlspecialchars($row['client_name']) ?></td>
                    <td><?= $row['angsuran_ke'] ?></td>
                    <td><?= $row['tanggal_jatuh_tempo'] ?></td>
                    <td><?= $row['hari_keterlambatan'] ?></td>
                    <td>
                      Rp <?= number_format($row['total_denda'], 0, ',', '.') ?>
                    </td>
                  </tr>
                <?php } ?>
              <?php } else { ?>
                <tr>
                  <td colspan="6" class="text-center text-muted">
                    Tidak ada data report
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>

</body>

</html>