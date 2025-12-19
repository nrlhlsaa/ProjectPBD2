<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['nama_role']!=='admin') header("Location: login.php");
include 'header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $idrole = intval($_POST['idrole']);
    mysqli_query($conn, "INSERT INTO user (username,password,idrole) VALUES ('$username','$password',$idrole)");
    header("Location: master_user.php"); exit;
  }
  if (isset($_POST['update'])) {
    $id = intval($_POST['iduser']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $idrole = intval($_POST['idrole']);
    mysqli_query($conn, "UPDATE user SET username='$username', password='$password', idrole=$idrole WHERE iduser=$id");
    header("Location: master_user.php"); exit;
  }
}
if (isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  mysqli_query($conn, "DELETE FROM user WHERE iduser=$id");
  header("Location: master_user.php"); exit;
}

$users = mysqli_query($conn, "SELECT u.iduser, u.username, r.nama_role FROM user u LEFT JOIN role r ON u.idrole=r.idrole");
$roles = mysqli_query($conn, "SELECT * FROM role");
?>
<div class="card p-3">
  <h4>Manajemen User</h4>
  <table class="table table-sm">
    <thead><tr><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php while($u=mysqli_fetch_assoc($users)): ?>
      <tr>
        <td><?=$u['iduser']?></td>
        <td><?=htmlspecialchars($u['username'])?></td>
        <td><?=htmlspecialchars($u['nama_role'] ?? '-')?></td>
        <td>
          <a class="btn btn-sm btn-outline-primary" href="master_user.php?edit=<?=$u['iduser']?>">Edit</a>
          <a class="btn btn-sm btn-outline-danger" href="master_user.php?hapus=<?=$u['iduser']?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <?php if (isset($_GET['edit'])):
    $id = intval($_GET['edit']);
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM user WHERE iduser=$id"));
  ?>
    <h5>Edit User</h5>
    <form method="post">
      <input type="hidden" name="iduser" value="<?=$row['iduser']?>">
      <div class="mb-2"><input class="form-control" name="username" value="<?=htmlspecialchars($row['username'])?>" required></div>
      <div class="mb-2"><input class="form-control" name="password" value="<?=htmlspecialchars($row['password'])?>" required></div>
      <div class="mb-2">
        <select class="form-select" name="idrole" required>
          <?php mysqli_data_seek($roles,0); while($r=mysqli_fetch_assoc($roles)) echo "<option value='{$r['idrole']}' ".($r['idrole']==$row['idrole']?'selected':'').">".htmlspecialchars($r['nama_role'])."</option>"; ?>
        </select>
      </div>
      <button class="btn btn-primary" name="update">Update</button>
    </form>
  <?php else: ?>
    <h5>Tambah User</h5>
    <form method="post">
      <div class="mb-2"><input class="form-control" name="username" placeholder="username" required></div>
      <div class="mb-2"><input class="form-control" name="password" placeholder="password" required></div>
      <div class="mb-2">
        <select class="form-select" name="idrole" required>
          <?php mysqli_data_seek($roles,0); while($r=mysqli_fetch_assoc($roles)) echo "<option value='{$r['idrole']}'>".htmlspecialchars($r['nama_role'])."</option>"; ?>
        </select>
      </div>
      <button class="btn btn-primary" name="tambah">Tambah</button>
    </form>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
