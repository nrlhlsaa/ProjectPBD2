<?php
session_start();
include 'koneksi.php';
include 'header.php';

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// ambil semua pesanan customer
$pesanan = mysqli_query($conn, "
    SELECT p.*, u.username
    FROM pesanan_header p
    JOIN user u ON u.iduser = p.idcustomer
    ORDER BY idpesanan DESC
");
?>

<div class="card p-4">
    <h3>Daftar Pesanan Customer</h3>
    <hr>

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success">Status pesanan berhasil diperbarui.</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Customer</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
                <th>Detail</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($p = mysqli_fetch_assoc($pesanan)): ?>
            <tr>
                <td>#<?= $p['idpesanan'] ?></td>
                <td><?= $p['username'] ?></td>
                <td><?= $p['tanggal'] ?></td>
                <td>Rp <?= number_format($p['total'], 0, ',', '.') ?></td>

                <td>
                    <?= $p['status'] ?>
                </td>

                <td>
                    <form method="post" action="update_status_pesanan.php" class="d-flex">
                        <input type="hidden" name="idpesanan" value="<?= $p['idpesanan'] ?>">

                        <select name="status" class="form-select form-select-sm">
                            <option <?= $p['status']=='Pending'?'selected':'' ?>>Pending</option>
                            <option <?= $p['status']=='Diproses'?'selected':'' ?>>Diproses</option>
                            <option <?= $p['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                        </select>

                        <button class="btn btn-success btn-sm ms-2">Update</button>
                    </form>
                </td>

                <td>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detail<?= $p['idpesanan'] ?>">Lihat</button>
                </td>
            </tr>

            <!-- DETAIL PESANAN -->
            <tr class="collapse" id="detail<?= $p['idpesanan'] ?>">
                <td colspan="7">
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
                            WHERE idpesanan = '{$p['idpesanan']}'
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
