<?php
session_start();
include 'koneksi.php';

if (isset($_POST['username'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);

    $q = mysqli_query($conn, "
        SELECT user.*, role.nama_role 
        FROM user 
        LEFT JOIN role ON role.idrole = user.idrole
        WHERE username='$u' AND password='$p'
    ");

    if (mysqli_num_rows($q) == 1) {
        $data = mysqli_fetch_assoc($q);

        $_SESSION['user'] = [
            "iduser"   => $data['iduser'],
            "username" => $data['username'],
            "idrole"   => $data['idrole'],
            "role"     => strtolower($data['nama_role'])   // admin / user / vendor / customer
        ];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!doctype html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card p-4 shadow">
<h4 class="text-center">Login</h4>

<?php if(isset($error)): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post">
  <label>Username</label>
  <input name="username" class="form-control mb-2" required>

  <label>Password</label>
  <input name="password" type="password" class="form-control mb-3" required>

  <button class="btn btn-primary w-100">Masuk</button>
</form>

</div>
</div>
</div>
</div>

</body>
</html>
