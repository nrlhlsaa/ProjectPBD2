<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ProjectPBD2</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand text-primary" href="index.php">ProjectPBD2</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">

        <?php if(isset($_SESSION['user'])): ?>

          <!-- Dashboard -->
          <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>

          <!-- Views hanya untuk admin, user, vendor -->
          <?php if($_SESSION['user']['role'] != 'customer'): ?>
            <li class="nav-item"><a class="nav-link" href="view_data.php">Views</a></li>
          <?php endif; ?>

        <?php endif; ?>
      </ul>

      <ul class="navbar-nav">
        <?php if(isset($_SESSION['user'])): ?>
          <li class="nav-item">
              <span class="nav-link">
                <?=htmlspecialchars($_SESSION['user']['username'])?> 
                (<?=htmlspecialchars($_SESSION['user']['role'])?>)
              </span>
          </li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>

        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>

    </div>
  </div>
</nav>

<div class="container my-4">
