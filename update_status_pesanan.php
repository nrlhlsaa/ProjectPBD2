<?php
session_start();
include 'koneksi.php';

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_POST['idpesanan'];
$status = $_POST['status'];

mysqli_query($conn, "
    UPDATE pesanan_header
    SET status='$status'
    WHERE idpesanan='$id'
");

header("Location: admin_pesanan.php?ok=1");
exit;
?>
