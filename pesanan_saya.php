<?php
session_start();
include 'koneksi.php';
include 'header.php';

if ($_SESSION['user']['role'] != 'customer') {
    header("Location: index.php");
    exit;
}

$idcustomer = $_SESSION['user']['iduser'];

// ambil semua pesanan milik customer
$pesanan = mysqli_query($conn, "
    SELECT *
    FROM pesanan_header
    WHERE idcustomer = '$idcustomer'
    ORDER BY idpesanan DESC
");

?>

<div class="card p-4">
    <h3>Pesanan Saya</h3>
    <hr>

    <?php if (isset($_GET['done'])): ?>
        <div class="alert alert-success">Pesanan berhasil dibuat!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Detail Barang</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($p = mysqli_fetch_assoc($pesanan)): ?>
            <tr>
                <td>#<?= $p['idpesanan'] ?></td>
                <td><?= $p['tanggal'] ?></td>
                <td>Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
                <td><b><?= $p['status'] ?></b></td>
                <td>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#d<?= $p['idpesanan'] ?>">
                        Lihat
                    </button>
                </td>
            </tr>

            <!-- Detail Barang -->
            <tr class="collapse" id="d<?= $p['idpesanan'] ?>">
                <td colspan="5">
                    <table class="table table-sm table-striped">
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
                            $detail = mysqli_query($conn, "
                                SELECT d.*, b.nama
                                FROM pesanan_detail d
                                JOIN barang b ON b.idbarang = d.idbarang
                                WHERE d.idpesanan = '{$p['idpesanan']}'
                            ");

                            while ($d = mysqli_fetch_assoc($detail)):
                        ?>
                            <tr>
                                <td><?= $d['nama'] ?></td>
                                <td><?= $d['qty'] ?></td>
                                <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </td>
            </tr>

        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
