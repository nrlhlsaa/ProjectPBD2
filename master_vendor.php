<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['nama_role']!=='admin') header("Location: login.php");
include 'header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_vendor']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    mysqli_query($conn, "INSERT INTO vendor (nama_vendor,status,alamat,kontak) VALUES ('$nama',1,'$alamat','$kontak')");
    header("Location: master_vendor.php"); exit;
  }
  if (isset($_POST['update'])) {
    $id=intval($_POST['idvendor']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_vendor']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    mysqli_query($conn, "UPDATE vendor SET nama_vendor='$nama', alamat='$alamat', kontak='$kontak' WHERE idvendor=$id");
    header("Location: master_vendor.php"); exit;
  }
}
if (isset($_GET['hapus'])) { $id=intval($_GET['hapus']); mysqli_query($conn, "DELETE FROM vendor WHERE idvendor=$id"); header("Location: master_vendor.php"); exit; }

$res = mysqli_query($conn, "SELECT * FROM vendor");
?>
<div class="card p-3">
  <h4>Master Vendor</h4>
  <table class="table table-sm"><thead><tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Kontak</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody><?php while($r=mysqli_fetch_assoc($res)){ ?><tr><td><?=$r['idvendor']?></td><td><?=htmlspecialchars($r['nama_vendor'])?></td><td><?=htmlspecialchars($r['alamat'])?></td><td><?=htmlspecialchars($r['kontak'])?></td><td><?=($r['status']==1)?'Aktif':'Tidak Aktif'?></td><td><a class="btn btn-sm btn-outline-primary" href="master_vendor.php?edit=<?=$r['idvendor']?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="master_vendor.php?hapus=<?=$r['idvendor']?>" onclick="return confirm('Yakin?')">Hapus</a></td></tr><?php } ?></tbody></table>

<?php if (isset($_GET['edit'])): $id=intval($_GET['edit']); $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM vendor WHERE idvendor=$id")); ?>
  <h5>Edit</h5>
  <form method="post"><input type="hidden" name="idvendor" value="<?=$row['idvendor']?>"><div class="mb-2"><input class="form-control" name="nama_vendor" value="<?=htmlspecialchars($row['nama_vendor'])?>"></div><div class="mb-2"><input class="form-control" name="alamat" value="<?=htmlspecialchars($row['alamat'])?>"></div><div class="mb-2"><input class="form-control" name="kontak" value="<?=htmlspecialchars($row['kontak'])?>"></div><button class="btn btn-primary" name="update">Update</button></form>
<?php else: ?>
  <h5>Tambah</h5>
  <form method="post"><div class="mb-2"><input class="form-control" name="nama_vendor" placeholder="Nama vendor"></div><div class="mb-2"><input class="form-control" name="alamat" placeholder="Alamat"></div><div class="mb-2"><input class="form-control" name="kontak" placeholder="Kontak"></div><button class="btn btn-primary" name="tambah">Tambah</button></form>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
