<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Cek parameter
if (!isset($_GET['table']) || !isset($_GET['id']) || !isset($_GET['status'])) {
    die("Parameter tidak lengkap!");
}

$table = $_GET['table'];       // contoh: barang, vendor, satuan
$id    = intval($_GET['id']);  // id record
$st    = intval($_GET['status']); // 1 atau 0

// Validasi tabel yang boleh di-update
$allowed = ['barang', 'vendor', 'satuan', 'margin_penjualan', 'user'];

if (!in_array($table, $allowed)) {
    die("Tabel tidak diperbolehkan!");
}

// Nama primary key disesuaikan
$primary_key = [
    'barang' => 'idbarang',
    'vendor' => 'idvendor',
    'satuan' => 'idsatuan',
    'margin_penjualan' => 'idmargin_penjualan',
    'user' => 'iduser'
];

$pk = $primary_key[$table];

// Eksekusi update
$q = mysqli_query($conn,
    "UPDATE $table SET status=$st WHERE $pk=$id"
);

if ($q) {
    header("Location: master_".$table.".php?msg=updated");
} else {
    echo "Gagal update status";
}
