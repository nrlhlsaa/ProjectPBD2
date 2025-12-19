<?php
session_start();
include 'koneksi.php';
include 'header.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['nama_role'] !== 'customer') {
    echo "<div class='alert alert-warning'>Akses terbatas. Silakan login sebagai customer.</div>";
    include 'footer.php'; exit;
}

$idcust = $_SESSION['user']['idcustomer'] ?? null;
if (!$idcust) { echo "<div class='alert alert-info'>Tidak ada data customer</div>"; include 'footer.php'; exit; }

$res = mysqli_query($conn, "SELECT * FROM penjualan WHERE idcustomer = $idcust ORDER BY idpenjualan DESC");
?>
<div class="card p-3">
  <h4>Riwayat Pesanan</h4>
  <table class="table table-sm"><thead><tr><th>#</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
    <tbody><?php while($r=mysqli_fetch_assoc($res)) echo "<tr><td>{$r['idpenjualan']}</td><td>{$r['tgl_penjualan']}</td><td>".number_format($r['grand_total'],2)."</td><td>{$r['status']}</td></tr>"; ?></tbody>
  </table>
</div>
<?php include 'footer.php'; ?>
