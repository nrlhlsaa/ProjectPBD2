<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

if ($_SESSION['user']['role'] == 'customer') {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';
include 'header.php';

$res = mysqli_query($conn, "SHOW FULL TABLES WHERE Table_type='VIEW'");
?>

<div class="card p-4">
  <h4>Daftar View</h4>
  <table class="table table-bordered">
    <thead>
      <tr><th>Nama View</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php while($v=mysqli_fetch_array($res)): ?>
        <tr>
          <td><?=$v[0]?></td>
          <td><a href="isi_view_data.php?view=<?=$v[0]?>" class="btn btn-primary btn-sm">Lihat</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
