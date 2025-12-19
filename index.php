<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['user']['role']; // admin, user, customer

include 'header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>Menu Utama</h5>
            <ul class="list-unstyled">

                <!-- ================= ADMIN ================= -->
                <?php if ($role == 'admin'): ?>

                    <li><strong>Data Master</strong></li>
                    <li><a href="master_role.php">Role</a></li>
                    <li><a href="master_user.php">User</a></li>
                    <li><a href="master_satuan.php">Satuan</a></li>
                    <li><a href="master_vendor.php">Vendor</a></li>
                    <li><a href="master_marginpenjualan.php">Margin Penjualan</a></li>
                    <li><a href="master_barang.php">Barang</a></li>
                    <hr>

                    <li><strong>Transaksi</strong></li>
                    <li><a href="pengadaan.php">Pengadaan</a></li>
                    <li><a href="penerimaan.php">Penerimaan</a></li>
                    <li><a href="penjualan.php">Penjualan</a></li>
                    <li><a href="daftar_pesanan.php">Pesanan Customer</a></li> 
                    <li><a href="trans_retur.php">Retur (Opsional)</a></li>
                    <hr>

                    <li><strong>View Data</strong></li>
                    <li><a href="view_data.php">Lihat Views</a></li>

                <!-- ================= USER / KASIR ================= -->
                <?php elseif ($role == 'user'): ?>

                    <li><strong>Transaksi</strong></li>
                    <li><a href="penjualan.php">Penjualan</a></li>
                    <li><a href="daftar_pesanan.php">Pesanan Customer</a></li>
                    <hr>

                    <li><strong>View Data</strong></li>
                    <li><a href="view_data.php">Lihat Views</a></li>

                <!-- ================= CUSTOMER ================= -->
                <?php elseif ($role == 'customer'): ?>

                    <li><strong>Pembelian</strong></li>
                    <li><a href="pesan_barang.php">Buat Pesanan & Lihat Barang</a></li>
                    <li><a href="pesanan_saya.php">Pesanan Saya</a></li>

                <?php endif; ?>

            </ul>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-3">
            <h4>Selamat datang, <?= htmlspecialchars($_SESSION['user']['username']) ?></h4>
            <p class="text-muted">
                Gunakan menu di kiri sesuai hak akses Anda.
            </p>

            <p><b>Role Anda:</b> <?= ucfirst($role) ?></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
