<?php
session_start();
include 'koneksi.php';

if ($_SESSION['user']['role'] != 'customer') {
    header("Location: login.php");
    exit;
}

$idcustomer = $_SESSION['user']['iduser'];

$data = mysqli_query($conn, "
    SELECT k.*, b.nama, b.harga
    FROM keranjang_customer k
    JOIN barang b ON b.idbarang = k.idbarang
    WHERE k.idcustomer = '$idcustomer'
");

include 'header.php';
?>

<div class="card p-3">
    <h3>Keranjang Belanja</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>

        <?php 
        $grand_total = 0;
        while ($d = mysqli_fetch_assoc($data)):
            $sub = $d['harga'] * $d['qty'];
            $grand_total += $sub;
        ?>
            <tr>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['qty'] ?></td>
                <td>Rp <?= number_format($d['harga'],0,',','.') ?></td>
                <td>Rp <?= number_format($sub,0,',','.') ?></td>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

    <h4>Total: <b>Rp <?= number_format($grand_total,0,',','.') ?></b></h4>

    <form action="checkout.php" method="post">
        <button class="btn btn-success mt-3">Checkout</button>
    </form>
</div>

<?php include 'footer.php'; ?>
