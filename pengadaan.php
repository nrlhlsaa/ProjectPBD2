<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'header.php';

$vendors = mysqli_query($conn, "SELECT * FROM vendor");
$barang = mysqli_query($conn, "SELECT * FROM barang");

if (isset($_POST['buat_header'])) {
  $idvendor = intval($_POST['idvendor']);
  $tgl = mysqli_real_escape_string($conn, $_POST['tgl_pengadaan']);
  mysqli_query($conn, "INSERT INTO pengadaan (tgl_pengadaan,idvendor,total) VALUES ('$tgl',$idvendor,0)");
  $id = mysqli_insert_id($conn);
  header("Location: pengadaan.php?new=$id"); exit;
}

if (isset($_POST['tambah_detail'])) {
  $idpeng = intval($_POST['idpengadaan']);
  $idbarang = intval($_POST['idbarang']);
  $jumlah = intval($_POST['jumlah']);
  $harga = floatval($_POST['harga_satuan']);
  $subtotal = $jumlah * $harga;
  mysqli_query($conn, "INSERT INTO detail_pengadaan (idpengadaan,idbarang,jumlah,harga_satuan,subtotal) VALUES ($idpeng,$idbarang,$jumlah,$harga,$subtotal)");
  mysqli_query($conn, "UPDATE pengadaan SET total = IFNULL(total,0) + $subtotal WHERE idpengadaan=$idpeng");
  header("Location: pengadaan.php?new=$idpeng"); exit;
}
?>
<div class="card p-3">
  <h4>Pengadaan</h4>
  <?php if (!isset($_GET['new'])): ?>
  <form method="post" class="row g-2">
    <div class="col-md-4"><label class="form-label">Vendor</label><select class="form-select" name="idvendor"><?php while($v=mysqli_fetch_assoc($vendors)) echo "<option value='{$v['idvendor']}'>".htmlspecialchars($v['nama_vendor'])."</option>"; ?></select></div>
    <div class="col-md-4"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="tgl_pengadaan" value="<?=date('Y-m-d')?>"></div>
    <div class="col-md-4 align-self-end"><button class="btn btn-primary" name="buat_header">Buat Pengadaan</button></div>
  </form>
  <?php else:
    $id = intval($_GET['new']);
    $details = mysqli_query($conn, "SELECT dp.*, b.nama FROM detail_pengadaan dp LEFT JOIN barang b ON dp.idbarang=b.idbarang WHERE dp.idpengadaan=$id");
  ?>
    <h6>Tambah Item ke Pengadaan #<?=$id?></h6>
    <form method="post" class="row g-2">
      <input type="hidden" name="idpengadaan" value="<?=$id?>">
      <div class="col-md-5"><select class="form-select" name="idbarang"><?php mysqli_data_seek($barang,0); while($b=mysqli_fetch_assoc($barang)) echo "<option value='{$b['idbarang']}'>".htmlspecialchars($b['nama'])."</option>"; ?></select></div>
      <div class="col-md-2"><input class="form-control" name="jumlah" type="number" value="1"></div>
      <div class="col-md-3"><input class="form-control" name="harga_satuan" type="number" value="0"></div>
      <div class="col-md-2"><button class="btn btn-success" name="tambah_detail">Tambah</button></div>
    </form>
    <h6 class="mt-3">Detail saat ini</h6>
    <table class="table table-sm"><thead><tr><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
      <?php while($d=mysqli_fetch_assoc($details)) echo "<tr><td>".htmlspecialchars($d['nama'])."</td><td>{$d['jumlah']}</td><td>{$d['harga_satuan']}</td><td>{$d['subtotal']}</td></tr>"; ?>
    </tbody></table>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
