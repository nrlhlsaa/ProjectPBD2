<?php
session_start();
include 'koneksi.php';

// CEK ROLE WAJIB CUSTOMER
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
    header("Location: index.php");
    exit;
}

$idcustomer = $_SESSION['user']['iduser'];

// Ambil data barang LANGSUNG dari tabel utama (paling aman)
$barang = mysqli_query($conn, "
    SELECT b.idbarang, b.nama, b.jenis, b.stock, b.harga, s.nama_satuan
    FROM barang b
    LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE b.status = 1
    ORDER BY b.nama
");

// Proses tambah ke pesanan
if (isset($_POST['tambah'])) {
    $idbarang = intval($_POST['idbarang']);
    $qty = intval($_POST['qty']);

    // cek stok
    $cek = mysqli_query($conn, "SELECT stock FROM barang WHERE idbarang=$idbarang");
    $d = mysqli_fetch_assoc($cek);

    if ($d['stock'] < $qty) {
        $msg = "Stok tidak cukup!";
    } else {
        // insert ke pesanan customer
        mysqli_query($conn, "
            INSERT INTO pesanan (idcustomer, idbarang, qty, created_at)
            VALUES ($idcustomer, $idbarang, $qty, NOW())
        ");

        // kurangi stok
        mysqli_query($conn, "
            UPDATE barang SET stock = stock - $qty WHERE idbarang=$idbarang
        ");

        $msg = "Pesanan berhasil ditambahkan!";
    }
}

include 'header.php';
?>

<div class="card p-3">
    <h4>Pesan Barang</h4>

    <?php if (!empty($msg)): ?>
    <div class="alert alert-info"><?=$msg?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($b = mysqli_fetch_assoc($barang)): ?>
            <tr>
                <td><?=$b['nama']?></td>
                <td><?=$b['jenis']?></td>
                <td>
                    <?php if ($b['stock'] > 0): ?>
                        <span class="text-success fw-bold">Tersedia (<?=$b['stock']?>)</span>
                    <?php else: ?>
                        <span class="text-danger fw-bold">Kosong</span>
                    <?php endif; ?>
                </td>
                <td>Rp <?=number_format($b['harga'],0,',','.')?></td>
                <td><?=$b['nama_satuan']?></td>

                <td>
                    <?php if ($b['stock'] > 0): ?>
                    <form method="post" class="d-flex gap-1">
                        <input type="hidden" name="idbarang" value="<?=$b['idbarang']?>">
                        <input type="number" class="form-control form-control-sm" 
                               name="qty" min="1" max="<?=$b['stock']?>" value="1" style="width:70px">
                        <button class="btn btn-sm btn-primary" name="tambah">Pesan</button>
                    </form>
                    <?php else: ?>
                        <button class="btn btn-sm btn-secondary" disabled>Tidak Bisa</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
