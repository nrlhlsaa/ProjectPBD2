<?php
session_start();
include 'koneksi.php';
include 'header.php';

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// AMAN: jika kolom status belum ada, anggap pending
$pesanan = mysqli_query($conn, "
    SELECT 
        p.idpesanan,
        p.tanggal,
        p.total,
        IFNULL(p.status, 0) AS status,
        u.username AS customer
    FROM pesanan_header p
    LEFT JOIN user u ON u.iduser = p.idcustomer
    ORDER BY p.idpesanan DESC
");

?>

<div class='card p-4'>
    <h3>Daftar Pesanan Customer</h3>
    <hr>

    <table class='table table-bordered'>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($p = mysqli_fetch_assoc($pesanan)): ?>

            <?php
                $status_txt = ["Pending", "Diproses", "Selesai"];
                $status_label = $status_txt[$p['status']];
            ?>

            <tr>
                <td>#<?= $p['idpesanan']; ?></td>
                <td><?= $p['customer']; ?></td>
                <td><?= $p['tanggal']; ?></td>
                <td>Rp <?= number_format($p['total'], 0, ',', '.'); ?></td>
                <td><?= $status_label; ?></td>

                <td>
                    <a class="btn btn-sm btn-primary" href="detail_pesanan.php?id=<?= $p['idpesanan']; ?>">
                        Detail
                    </a>

                    <?php if ($p['status'] < 2): ?>
                        <a class="btn btn-sm btn-success"
                           href="update_status_pesanan.php?id=<?= $p['idpesanan']; ?>&status=<?= $p['status']+1 ?>">
                           Update Status
                        </a>
                    <?php endif; ?>
                </td>
            </tr>

        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
