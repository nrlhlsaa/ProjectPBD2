<?php
session_start();
include 'koneksi.php';
include 'header.php';

// ambil data
$pengadaans = mysqli_query($conn, "SELECT * FROM pengadaan ORDER BY idpengadaan DESC");
$barang = mysqli_query($conn, "SELECT * FROM barang");

// === BUAT HEADER PENERIMAAN ===
if (isset($_POST['buat_header'])) {
    $idpeng = intval($_POST['idpengadaan']);
    $tgl = mysqli_real_escape_string($conn, $_POST['tgl_penerimaan']);

    mysqli_query($conn, "
        INSERT INTO penerimaan (tgl_penerimaan, idvendor, total)
        VALUES (
            '$tgl',
            (SELECT idvendor FROM pengadaan WHERE idpengadaan = $idpeng),
            0
        )
    ");

    $id = mysqli_insert_id($conn);
    header("Location: penerimaan.php?new=$id");
    exit;
}

// === TAMBAH DETAIL PENERIMAAN ===
if (isset($_POST['tambah_detail'])) {
    $idpen = intval($_POST['idpenerimaan']);
    $idbarang = intval($_POST['idbarang']);
    $jumlah = intval($_POST['jumlah_terima']);
    $harga = floatval($_POST['harga_satuan_terima']);
    $subtotal = $jumlah * $harga;

    // insert detail
    mysqli_query($conn, "
        INSERT INTO detail_penerimaan (idpenerimaan, idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
        VALUES ($idpen, $idbarang, $jumlah, $harga, $subtotal)
    ");

    // update total penerimaan
    mysqli_query($conn, "
        UPDATE penerimaan SET total = IFNULL(total,0) + $subtotal
        WHERE idpenerimaan = $idpen
    ");

    // update stok barang
    mysqli_query($conn, "
        UPDATE barang SET stock = stock + $jumlah
        WHERE idbarang = $idbarang
    ");

    // insert kartu stok
    mysqli_query($conn, "
        INSERT INTO kartu_stok (idbarang, jenis_transaksi, masuk, stock, created_at)
        VALUES (
            $idbarang,
            'R',
            $jumlah,
            (SELECT stock FROM barang WHERE idbarang = $idbarang),
            NOW()
        )
    ");

    header("Location: penerimaan.php?new=$idpen");
    exit;
}
?>

<div class="card p-3">
    <h4>Penerimaan Barang</h4>

    <?php if (!isset($_GET['new'])): ?>

        <!-- form pilih pengadaan -->
        <form method="post" class="row g-2">
            <div class="col-md-6">
                <label>Pengadaan</label>
                <select class="form-select" name="idpengadaan">
                    <?php while ($p = mysqli_fetch_assoc($pengadaans)): ?>
                        <option value="<?= $p['idpengadaan'] ?>">
                            #<?= $p['idpengadaan'] ?> (<?= $p['tgl_pengadaan'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label>Tanggal</label>
                <input class="form-control" type="date" name="tgl_penerimaan" value="<?= date('Y-m-d') ?>">
            </div>

            <div class="col-md-3 align-self-end">
                <button class="btn btn-primary" name="buat_header">Buat Penerimaan</button>
            </div>
        </form>

    <?php else: 
        $id = intval($_GET['new']);
        $details = mysqli_query($conn, "
            SELECT dp.*, b.nama 
            FROM detail_penerimaan dp
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpenerimaan = $id
        ");
    ?>

        <!-- form tambah detail -->
        <h6>Tambah Item ke Penerimaan #<?= $id ?></h6>

        <form method="post" class="row g-2">
            <input type="hidden" name="idpenerimaan" value="<?= $id ?>">

            <div class="col-md-5">
                <label>Barang</label>
                <select class="form-select" name="idbarang">
                    <?php mysqli_data_seek($barang, 0); ?>
                    <?php while ($b = mysqli_fetch_assoc($barang)): ?>
                        <option value="<?= $b['idbarang'] ?>">
                            <?= htmlspecialchars($b['nama']) ?> (stok <?= $b['stock'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label>Jumlah</label>
                <input class="form-control" name="jumlah_terima" type="number" value="1">
            </div>

            <div class="col-md-3">
                <label>Harga Satuan</label>
                <input class="form-control" name="harga_satuan_terima" type="number" value="0">
            </div>

            <div class="col-md-2 align-self-end">
                <button class="btn btn-success" name="tambah_detail">Tambah</button>
            </div>
        </form>

        <!-- detail -->
        <h6 class="mt-3">Detail Penerimaan</h6>

        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = mysqli_fetch_assoc($details)): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= $d['jumlah_terima'] ?></td>
                        <td><?= $d['harga_satuan_terima'] ?></td>
                        <td><?= $d['sub_total_terima'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
