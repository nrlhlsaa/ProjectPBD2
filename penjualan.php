<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'header.php';

$barang = mysqli_query($conn, "SELECT * FROM barang");

if (isset($_POST['buat_header'])) {
  $iduser = intval($_SESSION['user']['id']);
  $tgl = mysqli_real_escape_string($conn, $_POST['tgl_penjualan']);
  mysqli_query($conn, "INSERT INTO penjualan (tgl_penjualan,iduser,total) VALUES ('$tgl',$iduser,0)");
  $id = mysqli_insert_id($conn);
  header("Location: penjualan.php?new=$id"); exit;
}

if (isset($_POST['tambah_detail'])) {
  $idpen = intval($_POST['idpenjualan']);
  $idbarang = intval($_POST['idbarang']);
  $jumlah = intval($_POST['jumlah']);
  $harga = floatval($_POST['harga_satuan']);
  $subtotal = $jumlah * $harga;
  mysqli_query($conn, "INSERT INTO detail_penjualan (idpenjualan,idbarang,jumlah,harga_satuan,subtotal) VALUES ($idpen,$idbarang,$jumlah,$harga,$subtotal)");
  mysqli_query($conn, "UPDATE penjualan SET total = IFNULL(total,0) + $subtotal WHERE idpenjualan=$idpen");
  mysqli_query($conn, "UPDATE barang SET stock = stock - $jumlah WHERE idbarang=$idbarang");
  mysqli_query($conn, "INSERT INTO kartu_stok (idbarang,jenis_transaksi,keluar,stock,created_at) VALUES ($idbarang,'J',$jumlah,(SELECT stock FROM barang WHERE idbarang=$idbarang), NOW())");
  header("Location: penjualan.php?new=$idpen"); exit;
}
?>
<div class="card p-3">
  <h4>Penjualan</h4>
  <?php if (!isset($_GET['new'])): ?>
  <form method="post" class="row g-2">
    <div class="col-md-4"><label>Tanggal</label><input class="form-control" type="date" name="tgl_penjualan" value="<?=date('Y-m-d')?>"></div>
    <div class="col-md-8 align-self-end"><button class="btn btn-primary" name="buat_header">Buat Penjualan</button></div>
  </form>
  <?php else:
    $id = intval($_GET['new']);
    $details = mysqli_query($conn, "SELECT dp.*, b.nama FROM detail_penjualan dp LEFT JOIN barang b ON dp.idbarang=b.idbarang WHERE dp.idpenjualan=$id");
  ?>
    <h6>Tambah Item ke Penjualan #<?=$id?></h6>
    <form method="post" class="row g-2">
      <input type="hidden" name="idpenjualan" value="<?=$id?>">
      <div class="col-md-6"><select class="form-select" name="idbarang"><?php mysqli_data_seek($barang,0); while($b=mysqli_fetch_assoc($barang)) echo "<option value='{$b['idbarang']}'>".htmlspecialchars($b['nama'])." (stok {$b['stock']})</option>"; ?></select></div>
      <div class="col-md-2"><input class="form-control" name="jumlah" type="number" value="1"></div>
      <div class="col-md-2"><input class="form-control" name="harga_satuan" type="number" value="0"></div>
      <div class="col-md-2"><button class="btn btn-success" name="tambah_detail">Tambah</button></div>
    </form>
    <h6 class="mt-3">Detail saat ini</h6>
    <table class="table table-sm"><thead><tr><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
      <?php while($d=mysqli_fetch_assoc($details)) echo "<tr><td>".htmlspecialchars($d['nama'])."</td><td>{$d['jumlah']}</td><td>{$d['harga_satuan']}</td><td>{$d['subtotal']}</td></tr>"; ?>
    </tbody></table>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
