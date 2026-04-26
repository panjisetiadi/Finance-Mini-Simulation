<?php
include 'config.php';

$id = $_GET['id'] ?? 0;
$kontrak_no = $_GET['kontrak_no'] ?? '';

if ($id > 0) {
    mysqli_query($conn, "
        UPDATE jadwal_angsuran
        SET payment_status = 'PAID'
        WHERE id = '$id'
    ");
}

header("Location: schedule.php?kontrak_no=" . urlencode($kontrak_no) . "&success=1");
exit;
?>