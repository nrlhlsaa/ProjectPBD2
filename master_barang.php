<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'header.php';

$satuans = mysqli_query($conn, "SELECT * FROM satuan");

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['tambah'])) {
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $idsatuan = intval($_POST['idsatuan']);
    $stock = intval($_POST['stock']);
    $harga = floatval($_POST['harga']);
    $created = date('Y-m-d H:i:s');
    mysqli_query($conn, "INSERT INTO barang (jenis,nama,status,stock,harga,created_at,idsatuan) VALUES ('$jenis','$nama',1,$stock,$harga,'$created',$idsatuan)");
    header("Location: master_barang.php"); exit;
  }
  if (isset($_POST['update'])) {
    $id = intval($_POST['idbarang']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $idsatuan = intval($_POST['idsatuan']);
    $stock = intval($_POST['stock']);
    $harga = floatval($_POST['harga']);
    mysqli_query($conn, "UPDATE barang SET jenis='$jenis', nama='$nama', idsatuan=$idsatuan, stock=$stock, harga=$harga WHERE idbarang=$id");
    header("Location: master_barang.php"); exit;
  }
}
if (isset($_GET['hapus'])) { $id=intval($_GET['hapus']); mysqli_query($conn, "DELETE FROM barang WHERE idbarang=$id"); header("Location: master_barang.php"); exit; }

$res = mysqli_query($conn, "SELECT b.*, s.nama_satuan FROM barang b LEFT JOIN satuan s ON b.idsatuan=s.idsatuan");
?>
<div class="card p-3">
  <h4>Master Barang</h4>
  <table class="table table-sm"><thead><tr><th>ID</th><th>Jenis</th><th>Nama</th><th>Satuan</th><th>Stock</th><th>Harga</th><th>Aksi</th></tr></thead>
  <tbody><?php while($r=mysqli_fetch_assoc($res)){ ?><tr><td><?=$r['idbarang']?></td><td><?=htmlspecialchars($r['jenis'])?></td><td><?=htmlspecialchars($r['nama'])?></td><td><?=htmlspecialchars($r['nama_satuan'] ?? '-')?></td><td><?=$r['stock']?></td><td><?=$r['harga']?></td><td><a class="btn btn-sm btn-outline-primary" href="master_barang.php?edit=<?=$r['idbarang']?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="master_barang.php?hapus=<?=$r['idbarang']?>" onclick="return confirm('Yakin?')">Hapus</a></td></tr><?php } ?></tbody></table>

<?php if (isset($_GET['edit'])): $id=intval($_GET['edit']); $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM barang WHERE idbarang=$id")); ?>
  <h5>Edit Barang</h5>
  <form method="post">
    <input type="hidden" name="idbarang" value="<?=$row['idbarang']?>">
    <div class="mb-2"><input class="form-control" name="jenis" value="<?=htmlspecialchars($row['jenis'])?>" required></div>
    <div class="mb-2"><input class="form-control" name="nama" value="<?=htmlspecialchars($row['nama'])?>" required></div>
    <div class="mb-2"><select class="form-select" name="idsatuan"><?php mysqli_data_seek($satuans,0); while($s=mysqli_fetch_assoc($satuans)){ ?><option value="<?=$s['idsatuan']?>" <?=($s['idsatuan']==$row['idsatuan'])?'selected':''?>><?=htmlspecialchars($s['nama_satuan'])?></option><?php } ?></select></div>
    <div class="mb-2"><input class="form-control" type="number" name="stock" value="<?=$row['stock']?>" required></div>
    <div class="mb-2"><input class="form-control" type="number" step="0.01" name="harga" value="<?=$row['harga']?>" required></div>
    <button class="btn btn-primary" name="update">Update</button>
  </form>
<?php else: ?>
  <h5>Tambah Barang</h5>
  <form method="post">
    <div class="mb-2"><input class="form-control" name="jenis" placeholder="kode jenis (A/B)"></div>
    <div class="mb-2"><input class="form-control" name="nama" placeholder="Nama barang" required></div>
    <div class="mb-2"><select class="form-select" name="idsatuan"><?php mysqli_data_seek($satuans,0); while($s=mysqli_fetch_assoc($satuans)){ ?><option value="<?=$s['idsatuan']?>"><?=htmlspecialchars($s['nama_satuan'])?></option><?php } ?></select></div>
    <div class="mb-2"><input class="form-control" type="number" name="stock" value="0"></div>
    <div class="mb-2"><input class="form-control" type="number" step="0.01" name="harga" value="0"></div>
    <button class="btn btn-primary" name="tambah">Tambah</button>
  </form>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
