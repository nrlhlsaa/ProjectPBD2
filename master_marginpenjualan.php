<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['nama_role']!=='admin') header("Location: login.php");
include 'header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['tambah'])) {
    $persen = floatval($_POST['persen']);
    $uid = intval($_SESSION['user']['id']);
    mysqli_query($conn, "INSERT INTO margin_penjualan (persen,status,iduser,created_at,updated_at) VALUES ($persen,1,$uid,NOW(),NOW())");
    header("Location: master_marginpenjualan.php"); exit;
  }
  if (isset($_POST['update'])) {
    $id=intval($_POST['idmargin_penjualan']);
    $persen = floatval($_POST['persen']);
    mysqli_query($conn, "UPDATE margin_penjualan SET persen=$persen, updated_at=NOW() WHERE idmargin_penjualan=$id");
    header("Location: master_marginpenjualan.php"); exit;
  }
}
if (isset($_GET['hapus'])) { $id=intval($_GET['hapus']); mysqli_query($conn, "DELETE FROM margin_penjualan WHERE idmargin_penjualan=$id"); header("Location: master_marginpenjualan.php"); exit; }

$res = mysqli_query($conn, "SELECT * FROM margin_penjualan");
?>
<div class="card p-3">
  <h4>Margin Penjualan</h4>
  <table class="table table-sm"><thead><tr><th>ID</th><th>Persen</th><th>Status</th><th>Creator</th><th>Aksi</th></tr></thead>
  <tbody><?php while($r=mysqli_fetch_assoc($res)){ $u = mysqli_fetch_assoc(mysqli_query($conn,"SELECT username FROM user WHERE iduser=".$r['iduser'])); ?><tr><td><?=$r['idmargin_penjualan']?></td><td><?=$r['persen']?>%</td><td><?=($r['status']==1)?'Aktif':'Tidak Aktif'?></td><td><?=htmlspecialchars($u['username'] ?? '-')?></td><td><a class="btn btn-sm btn-outline-primary" href="master_marginpenjualan.php?edit=<?=$r['idmargin_penjualan']?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="master_marginpenjualan.php?hapus=<?=$r['idmargin_penjualan']?>" onclick="return confirm('Yakin?')">Hapus</a></td></tr><?php } ?></tbody></table>

<?php if (isset($_GET['edit'])): $id=intval($_GET['edit']); $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM margin_penjualan WHERE idmargin_penjualan=$id")); ?>
  <h5>Edit</h5>
  <form method="post"><input type="hidden" name="idmargin_penjualan" value="<?=$row['idmargin_penjualan']?>"><div class="mb-2"><input class="form-control" name="persen" value="<?=$row['persen']?>" required></div><button class="btn btn-primary" name="update">Update</button></form>
<?php else: ?>
  <h5>Tambah</h5>
  <form method="post"><div class="mb-2"><input class="form-control" name="persen" placeholder="persen (contoh 10)" required></div><button class="btn btn-primary" name="tambah">Tambah</button></form>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
