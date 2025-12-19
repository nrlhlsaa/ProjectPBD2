<?php
session_start();
include 'koneksi.php';
include 'header.php';

// init cart in session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // format: [idbarang => qty]

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = intval($_POST['idbarang']);
    $qty = max(1, intval($_POST['qty']));
    if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty;
    else $_SESSION['cart'][$id] = $qty;
    echo "<div class='alert alert-success'>Barang ditambahkan ke keranjang</div>";
}

$res = mysqli_query($conn, "SELECT b.idbarang, b.nama, b.stock, b.harga, s.nama_satuan FROM barang b LEFT JOIN satuan s ON b.idsatuan=s.idsatuan WHERE b.status=1");
?>
<div class="card p-3">
  <h4>Shop - Daftar Barang</h4>
  <div class="row">
    <?php while($r=mysqli_fetch_assoc($res)): ?>
      <div class="col-md-4 mb-3">
        <div class="card p-2">
          <h6><?=htmlspecialchars($r['nama'])?></h6>
          <div>Harga: <?=number_format($r['harga'],2)?></div>
          <div>Stok: <?=$r['stock']?> <?=htmlspecialchars($r['nama_satuan'] ?? '')?></div>
          <form method="post" class="mt-2">
            <input type="hidden" name="idbarang" value="<?=$r['idbarang']?>">
            <div class="input-group">
              <input type="number" name="qty" value="1" min="1" class="form-control" style="max-width:80px">
              <button class="btn btn-primary" name="add_to_cart">Add</button>
            </div>
          </form>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <a class="btn btn-success" href="cart.php">Lihat Keranjang (<?=array_sum($_SESSION['cart'])?>)</a>
</div>
<?php include 'footer.php'; ?>
