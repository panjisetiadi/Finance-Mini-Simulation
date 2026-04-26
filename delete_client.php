<?php
include 'config.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $get = mysqli_query($conn, "
        SELECT kontrak_no
        FROM kontrak
        WHERE id = '$id'
    ");

    $data = mysqli_fetch_assoc($get);

    if ($data) {
        $kontrak_no = $data['kontrak_no'];

        mysqli_query($conn, "
            DELETE FROM jadwal_angsuran
            WHERE kontrak_no = '$kontrak_no'
        ");

        mysqli_query($conn, "
            DELETE FROM kontrak
            WHERE id = '$id'
        ");
    }
}

header("Location: index.php");
exit;
?>