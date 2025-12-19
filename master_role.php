<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['nama_role']!=='admin') header("Location: login.php");
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_role']);
    mysqli_query($conn, "INSERT INTO role (nama_role) VALUES ('$nama')");
    header("Location: master_role.php"); exit;
  }
  if (isset($_POST['update'])) {
    $id = intval($_POST['idrole']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_role']);
    mysqli_query($conn, "UPDATE role SET nama_role='$nama' WHERE idrole=$id");
    header("Location: master_role.php"); exit;
  }
}
if (isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  mysqli_query($conn, "DELETE FROM role WHERE idrole=$id");
  header("Location: master_role.php"); exit;
}

$res = mysqli_query($conn, "SELECT * FROM role");
?>
<div class="card p-3">
  <h4>Manajemen Role</h4>
  <table class="table table-sm">
    <thead><tr><th>ID</th><th>Nama Role</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php while($r = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?=$r['idrole']?></td>
        <td><?=htmlspecialchars($r['nama_role'])?></td>
        <td>
          <a class="btn btn-sm btn-outline-primary" href="master_role.php?edit=<?=$r['idrole']?>">Edit</a>
          <a class="btn btn-sm btn-outline-danger" href="master_role.php?hapus=<?=$r['idrole']?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <?php if (isset($_GET['edit'])):
    $id = intval($_GET['edit']);
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM role WHERE idrole=$id"));
  ?>
    <h5>Edit Role</h5>
    <form method="post">
      <input type="hidden" name="idrole" value="<?=$row['idrole']?>">
      <div class="mb-2"><input class="form-control" name="nama_role" value="<?=htmlspecialchars($row['nama_role'])?>" required></div>
      <button class="btn btn-primary" name="update">Update</button>
    </form>
  <?php else: ?>
    <h5>Tambah Role</h5>
    <form method="post">
      <div class="mb-2"><input class="form-control" name="nama_role" placeholder="Nama role" required></div>
      <button class="btn btn-primary" name="tambah">Tambah</button>
    </form>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
