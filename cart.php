<?php
session_start();
include 'koneksi.php';
include 'header.php';

$cart = $_SESSION['cart'] ?? [];

if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id=>$q) {
        $id = intval($id);
        $q = max(0,intval($q));
        if ($q<=0) unset($cart[$id]);
        else $cart[$id] = $q;
    }
    $_SESSION['cart'] = $cart;
    echo "<div class='alert alert-success'>Keranjang diperbarui</div>";
}

$items = [];
$total = 0;
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $qr = mysqli_query($conn, "SELECT idbarang,nama,harga,stock FROM barang WHERE idbarang IN ($ids)");
    while($r=mysqli_fetch_assoc($qr)) {
        $r['qty'] = $cart[$r['idbarang']];
        $r['subtotal'] = $r['qty'] * $r['harga'];
        $total += $r['subtotal'];
        $items[] = $r;
    }
}
?>
<div class="card p-3">
  <h4>Keranjang Belanja</h4>
  <?php if (!$items): ?>
    <div class="alert alert-info">Keranjang kosong. <a href="shop.php">Belanja sekarang</a></div>
  <?php else: ?>
    <form method="post">
      <table class="table table-sm">
        <thead><tr><th>Nama</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
          <?php foreach($items as $it): ?>
            <tr>
              <td><?=htmlspecialchars($it['nama'])?></td>
              <td><input type="number" name="qty[<?=$it['idbarang']?>]" value="<?=$it['qty']?>" min="0" style="width:80px"></td>
              <td><?=number_format($it['harga'],2)?></td>
              <td><?=number_format($it['subtotal'],2)?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="mb-2">Subtotal: <strong><?=number_format($total,2)?></strong></div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" name="update">Update Keranjang</button>
        <a class="btn btn-success" href="checkout.php">Checkout</a>
      </div>
    </form>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
