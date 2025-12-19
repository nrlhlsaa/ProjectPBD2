<?php
session_start();
include 'koneksi.php';

$idcustomer = $_SESSION['user']['iduser'];

// ambil keranjang
$keranjang = mysqli_query($conn, "
    SELECT k.*, b.harga
    FROM keranjang_customer k
    JOIN barang b ON b.idbarang = k.idbarang
    WHERE k.idcustomer = '$idcustomer'
");

// hitung total
$total = 0;
while ($k = mysqli_fetch_assoc($keranjang)) {
    $total += $k['qty'] * $k['harga'];
}

// buat pesanan header
mysqli_query($conn, "
    INSERT INTO pesanan_header(idcustomer,total)
    VALUES('$idcustomer','$total')
");

$idpesanan = mysqli_insert_id($conn);

// simpan detail
mysqli_data_seek($keranjang, 0);
while ($k = mysqli_fetch_assoc($keranjang)) {
    $qty  = $k['qty'];
    $harga = $k['harga'];
    $sub = $qty * $harga;
    $idbarang = $k['idbarang'];

    mysqli_query($conn, "
        INSERT INTO pesanan_detail(idpesanan,idbarang,qty,harga,subtotal)
        VALUES('$idpesanan','$idbarang','$qty','$harga','$sub')
    ");

    // kurangi stock
    mysqli_query($conn, "
        UPDATE barang SET stock = stock - $qty
        WHERE idbarang = '$idbarang'
    ");
}

// kosongkan keranjang
mysqli_query($conn, "
    DELETE FROM keranjang_customer
    WHERE idcustomer='$idcustomer'
");

header("Location: pesanan_saya.php?done=1");
exit;
?>
