<?php
session_start();
include 'koneksi.php';

// Blokir jika bukan customer
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'customer') {
    header("Location: index.php");
    exit;
}

include 'header.php';

// Ambil data barang dari view (lebih rapi)
$q = mysqli_query($conn, "SELECT * FROM v_barang ORDER BY nama_barang");
?>

<div class="card p-4">
    <h3>Daftar Barang</h3>
    <p class="text-muted">Semua barang yang tersedia di toko</p>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Satuan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php while($b = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $b['idbarang'] ?></td>
                    <td><?= $b['nama_barang'] ?></td>
                    <td><?= $b['jenis'] ?></td>
                    <td><?= $b['stock'] ?></td>
                    <td>Rp <?= number_format($b['harga']) ?></td>
                    <td><?= $b['nama_satuan'] ?></td>
                    <td>
                        <?php
                            echo ($b['status'] == 1)
                                ? "<span class='badge bg-success'>Tersedia</span>"
                                : "<span class='badge bg-danger'>Kosong</span>";
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
