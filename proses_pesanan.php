<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin','user'])) {
    header("Location: index.php");
    exit;
}

$idpesanan = intval($_GET['id']);

// ambil data pesanan
$p = mysqli_query($conn, "
    SELECT p.*, b.harga, b.idbarang 
    FROM pesanan p
    LEFT JOIN barang b ON b.idbarang = p.idbarang
    WHERE p.idpesanan = $idpesanan
");
$data = mysqli_fetch_assoc($p);

$idbarang = $data['idbarang'];
$qty = $data['qty'];
$harga = $data['harga'];
$subtotal = $qty * $harga;
$ppn = $subtotal * 0.11;
$total_akhir = $subtotal + $ppn;

// 1. buat header penjualan
mysqli_query($conn, "
    INSERT INTO penjualan (tgl_penjualan, iduser, total)
    VALUES (NOW(), ".$_SESSION['user']['iduser'].", $total_akhir)
");

$idpenjualan = mysqli_insert_id($conn);

// 2. insert detail
mysqli_query($conn, "
    INSERT INTO detail_penjualan (idpenjualan, idbarang, jumlah, harga_satuan, subtotal)
    VALUES ($idpenjualan, $idbarang, $qty, $harga, $subtotal)
");

// 3. update stok
mysqli_query($conn, "
    UPDATE barang SET stock = stock - $qty WHERE idbarang = $idbarang
");

// 4. kartu stok
mysqli_query($conn, "
    INSERT INTO kartu_stok (idbarang, jenis_transaksi, keluar, stock, created_at)
    VALUES ($idbarang, 'J', $qty, (SELECT stock FROM barang WHERE idbarang=$idbarang), NOW())
");

// 5. tandai pesanan selesai
mysqli_query($conn, "
    UPDATE pesanan SET status='selesai' WHERE idpesanan=$idpesanan
");

header("Location: daftar_pesanan.php?done=1");
exit;
?>
