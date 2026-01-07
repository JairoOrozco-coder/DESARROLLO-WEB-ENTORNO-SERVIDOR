<?php
require '../config/db.php';
if ($_POST) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre,email,password) VALUES (?,?,?)");
    $stmt->execute([$_POST['nombre'], $_POST['email'], $password]);
    header("Location: login.php");
}
include '../includes/header.php';
?>

<h2>Registro</h2>
<form method="post">
    <input name="nombre" placeholder="Nombre" class="form-control mb-2">
    <input name="email" type="email" placeholder="Email" class="form-control mb-2">
    <input name="password" type="password" placeholder="Contraseña" class="form-control mb-2">
    <button class="btn btn-primary">Registrarse</button>
</form>

<?php include '../includes/footer.php'; ?>