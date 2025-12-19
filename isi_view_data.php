<?php
include 'koneksi.php';
include 'header.php';
$view = $_GET['view'] ?? '';
if (!$view) { echo "<div class='alert alert-warning'>Pilih view dari <a href='view_data.php'>daftar view</a></div>"; include 'footer.php'; exit; }
$res = mysqli_query($conn, "SELECT * FROM `$view`");
if (!$res) { echo "<div class='alert alert-danger'>Query error: ".mysqli_error($conn)."</div>"; include 'footer.php'; exit; }
?>
<div class="card p-3">
  <h4>Isi View: <?=htmlspecialchars($view)?></h4>
  <table class="table table-sm"><thead><tr><?php $fields = mysqli_fetch_fields($res); foreach($fields as $f) echo "<th>".htmlspecialchars($f->name)."</th>"; ?></tr></thead>
  <tbody><?php mysqli_data_seek($res,0); while($row=mysqli_fetch_assoc($res)){ echo "<tr>"; foreach($row as $c) echo "<td>".htmlspecialchars($c)."</td>"; echo "</tr>"; } ?></tbody></table>
</div>
<?php include 'footer.php'; ?>
