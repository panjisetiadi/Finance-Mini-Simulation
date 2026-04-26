<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Kredit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Finance App</a>
    <div class="navbar-nav ms-auto">no
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link active" href="simulation.php">Simulasi</a>
      <a class="nav-link" href="report.php">Denda Report</a>
    </div>
  </div>
</nav>
<div class="container py-5">
    <div class="card shadow rounded-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Simulasi Kredit</h4>
        </div>
        <div class="card-body">
            <form action="process.php" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">No Kontrak</label>
                    <input type="text" name="kontrak_no" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Client</label>
                    <input type="text" name="client_name" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">OTR</label>
                    <input type="number" name="otr" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">DP (%)</label>
                    <input type="number" name="dp_persen" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tenor (bulan)</label>
                    <input type="number" name="tenor" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Hitung Simulasi</button>
</html>