<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['nama_role']!=='admin') header("Location: login.php");
include 'header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_satuan']);
    $status = 1;
    mysqli_query($conn, "INSERT INTO satuan (nama_satuan,status) VALUES ('$nama',$status)");
    header("Location: master_satuan.php"); exit;
  }
  if (isset($_POST['update'])) {
    $id=intval($_POST['idsatuan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_satuan']);
    mysqli_query($conn, "UPDATE satuan SET nama_satuan='$nama' WHERE idsatuan=$id");
    header("Location: master_satuan.php"); exit;
  }
}
if (isset($_GET['hapus'])) {
  $id=intval($_GET['hapus']);
  mysqli_query($conn, "DELETE FROM satuan WHERE idsatuan=$id");
  header("Location: master_satuan.php"); exit;
}

$res = mysqli_query($conn, "SELECT * FROM satuan");
?>
<div class="card p-3">
  <h4>Master Satuan</h4>
  <table class="table table-sm"><thead><tr><th>ID</th><th>Nama</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody><?php while($r=mysqli_fetch_assoc($res)){ ?><tr><td><?=$r['idsatuan']?></td><td><?=htmlspecialchars($r['nama_satuan'])?></td><td><?=($r['status']==1)?'Aktif':'Tidak Aktif'?></td><td><a class="btn btn-sm btn-outline-primary" href="master_satuan.php?edit=<?=$r['idsatuan']?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="master_satuan.php?hapus=<?=$r['idsatuan']?>" onclick="return confirm('Yakin?')">Hapus</a></td></tr><?php } ?></tbody></table>

<?php if (isset($_GET['edit'])): $id=intval($_GET['edit']); $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM satuan WHERE idsatuan=$id")); ?>
  <h5>Edit</h5>
  <form method="post"><input type="hidden" name="idsatuan" value="<?=$row['idsatuan']?>"><div class="mb-2"><input class="form-control" name="nama_satuan" value="<?=htmlspecialchars($row['nama_satuan'])?>"></div><button class="btn btn-primary" name="update">Update</button></form>
<?php else: ?>
  <h5>Tambah</h5>
  <form method="post"><div class="mb-2"><input class="form-control" name="nama_satuan" placeholder="Nama satuan"></div><button class="btn btn-primary" name="tambah">Tambah</button></form>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
