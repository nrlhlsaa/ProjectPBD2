<?php
// retur.php - opsional, simple header/detail + update stok + kartu stok
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'header.php';

// buat header retur (pilih penerimaan)
if (isset($_POST['buat_retur'])) {
    $idp = intval($_POST['idpenerimaan']);
    $tgl = mysqli_real_escape_string($conn, $_POST['tgl_retur']);
    $uid = intval($_SESSION['user']['id']);
    mysqli_query($conn, "INSERT INTO retur (idpenerimaan, tgl_retur, iduser) VALUES ($idp, '$tgl', $uid)");
    $id = mysqli_insert_id($conn);
    header("Location: retur.php?detail=$id"); exit;
}

// tambah detail retur (mengurangi stok)
if (isset($_POST['tambah_detail'])) {
    $idret = intval($_POST['idretur']);
    $idbarang = intval($_POST['idbarang']);
    $jumlah = intval($_POST['jumlah']);
    $harga = floatval($_POST['harga']);
    $subtotal = $jumlah * $harga;
    // pastikan tabel detail_retur ada, kalau belum kamu bisa skip atau buat tabel
    mysqli_query($conn, "INSERT INTO detail_retur (idretur, idbarang, jumlah_retur, harga_retur, subtotal_retur) VALUES ($idret,$idbarang,$jumlah,$harga,$subtotal)");
    mysqli_query($conn, "UPDATE barang SET stock = stock - $jumlah WHERE idbarang=$idbarang");
    mysqli_query($conn, "UPDATE penerimaan SET total = IFNULL(total,0) - $subtotal WHERE idpenerimaan = (SELECT idpenerimaan FROM retur WHERE idretur=$idret)");
    mysqli_query($conn, "INSERT INTO kartu_stok (idbarang, jenis_transaksi, keluar, stock, created_at) VALUES ($idbarang, 'RETUR', $jumlah, (SELECT stock FROM barang WHERE idbarang=$idbarang), NOW())");
    header("Location: retur.php?detail=$idret"); exit;
}

$penerimaan = mysqli_query($conn, "SELECT * FROM penerimaan ORDER BY idpenerimaan DESC");
if (isset($_GET['detail'])) {
    $id = intval($_GET['detail']);
    $details = mysqli_query($conn, "SELECT dr.*, b.nama FROM detail_retur dr LEFT JOIN barang b ON dr.idbarang=b.idbarang WHERE dr.idretur=$id");
}
?>
<div class="card p-3">
  <h4>Retur (opsional lengkap)</h4>
  <?php if (!isset($_GET['detail'])): ?>
    <form method="post" class="row g-2">
      <div class="col-md-6"><label>Pilih Penerimaan</label>
        <select class="form-select" name="idpenerimaan"><?php while($p=mysqli_fetch_assoc($penerimaan)) echo "<option value='{$p['idpenerimaan']}'>#{$p['idpenerimaan']} ({$p['tgl_penerimaan']})</option>"; ?></select></div>
      <div class="col-md-3"><label>Tanggal Retur</label><input class="form-control" type="date" name="tgl_retur" value="<?=date('Y-m-d')?>"></div>
      <div class="col-md-3 align-self-end"><button class="btn btn-danger" name="buat_retur">Buat Retur</button></div>
    </form>
  <?php else: ?>
    <h6>Tambah Detail Retur</h6>
    <form method="post">
      <input type="hidden" name="idretur" value="<?=intval($_GET['detail'])?>">
      <div class="mb-2"><label>Barang</label><select class="form-select" name="idbarang"><?php $br = mysqli_query($conn,"SELECT * FROM barang"); while($b=mysqli_fetch_assoc($br)) echo "<option value='{$b['idbarang']}'>".htmlspecialchars($b['nama'])."</option>"; ?></select></div>
      <div class="mb-2"><label>Jumlah</label><input class="form-control" type="number" name="jumlah" value="1"></div>
      <div class="mb-2"><label>Harga</label><input class="form-control" type="number" name="harga" value="0"></div>
      <button class="btn btn-primary" name="tambah_detail">Tambah Detail</button>
    </form>
    <h6 class="mt-3">Detail Retur</h6>
    <table class="table table-sm"><thead><tr><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
      <?php while($d=mysqli_fetch_assoc($details)) echo "<tr><td>".htmlspecialchars($d['nama'])."</td><td>{$d['jumlah_retur']}</td><td>{$d['harga_retur']}</td><td>{$d['subtotal_retur']}</td></tr>"; ?>
    </tbody></table>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
