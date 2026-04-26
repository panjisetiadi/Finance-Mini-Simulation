<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data dari form
    $kontrak_no = trim($_POST['kontrak_no'] ?? '');
    $client_name = trim($_POST['client_name'] ?? '');
    $otr = (float) ($_POST['otr'] ?? 0);
    $dp_persen = (float) ($_POST['dp_persen'] ?? 0);
    $tenor = (int) ($_POST['tenor'] ?? 0);

    // Validasi input
    if (
        empty($kontrak_no) ||
        empty($client_name) ||
        $otr <= 0 ||
        $dp_persen < 0 ||
        $tenor <= 0
    ) {
        die("Data input tidak lengkap atau tenor tidak valid.");
    }

    // Hitung DP dan pokok utang
    $dp_nominal = $otr * ($dp_persen / 100);
    $pokok_utang = $otr - $dp_nominal;

    // Tentukan bunga berdasarkan tenor
    if ($tenor < 12) {
        $bunga = 0.12;
    } elseif ($tenor <= 24) {
        $bunga = 0.14;
    } else {
        $bunga = 0.165;
    }

    // Hitung total
    $total_bunga = $pokok_utang * $bunga;
    $total_hutang = $pokok_utang + $total_bunga;
    $angsuran_per_bulan = $total_hutang / $tenor;

    // Simpan ke tabel kontrak
    $insert_kontrak = mysqli_query($conn, "
        INSERT INTO kontrak (
            kontrak_no,
            client_name,
            otr,
            dp,
            tenor,
            pokok_utang,
            angsuran_per_bulan
        ) VALUES (
            '$kontrak_no',
            '$client_name',
            '$otr',
            '$dp_nominal',
            '$tenor',
            '$pokok_utang',
            '$angsuran_per_bulan'
        )
    ");

    if (!$insert_kontrak) {
        die("Gagal menyimpan kontrak: " . mysqli_error($conn));
    }

    // Generate jadwal angsuran
    $tanggal_awal = date('Y-m-25');

    for ($i = 1; $i <= $tenor; $i++) {
        $jatuh_tempo = date(
            'Y-m-d',
            strtotime("+$i month", strtotime($tanggal_awal))
        );

        $insert_jadwal = mysqli_query($conn, "
            INSERT INTO jadwal_angsuran (
                kontrak_no,
                angsuran_ke,
                angsuran_per_bulan,
                tanggal_jatuh_tempo
            ) VALUES (
                '$kontrak_no',
                '$i',
                '$angsuran_per_bulan',
                '$jatuh_tempo'
            )
        ");

        if (!$insert_jadwal) {
            die("Gagal menyimpan jadwal: " . mysqli_error($conn));
        }
    }

    // Redirect ke halaman jadwal
    header("Location: schedule.php?kontrak_no=" . urlencode($kontrak_no));
    exit;
}
?>