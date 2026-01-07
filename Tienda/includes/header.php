<?php
if(session_status() === PHP_SESSION_NONE) session_start();
$base_url = "http://localhost/Tienda/"; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tienda Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #F8F9FA; }
.navbar { background-color: #343A40; border-bottom: 3px solid #8B0000; }
.navbar-brand, .nav-link { color: #FFFFFF !important; }
.nav-link:hover { color: #ffcccc !important; }

.btn-accent, .btn-primary, .btn-success {
    background-color: #8B0000 !important;
    border-color: #8B0000 !important;
    color: #fff !important;
}

.btn-accent:hover, .btn-primary:hover, .btn-success:hover {
    background-color: #660000 !important;
    border-color: #660000 !important;
}

.card {
    border: 2px solid #8B0000 !important;
    border-radius: 12px;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="<?= $base_url ?>index.php">Tienda Online</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user'])): ?>
          <li class="nav-item"><span class="nav-link"><?= $_SESSION['user']['nombre'] ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>auth/logout.php">Salir</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>pedidos.php">Mis pedidos</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>auth/register.php">Registro</a></li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>carrito.php">
                🛒 Carrito (<?= isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0 ?>)
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">