<?php
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
$password = mysqli_real_escape_string($conn, $_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo "<script>alert('Masukkan username & password'); location='login.php';</script>";
    exit;
}

$sql = "SELECT u.iduser, u.username, u.idrole, r.nama_role
        FROM user u
        LEFT JOIN role r ON u.idrole = r.idrole
        WHERE u.username = ? AND u.password = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if ($res && mysqli_num_rows($res) === 1) {
    $r = mysqli_fetch_assoc($res);
    // simpan session
    $_SESSION['user'] = [
        'id' => $r['iduser'],
        'username' => $r['username'],
        'idrole' => $r['idrole'],
        'nama_role' => $r['nama_role']
    ];
    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Login gagal. Periksa username/password');location='login.php';</script>";
    exit;
}
