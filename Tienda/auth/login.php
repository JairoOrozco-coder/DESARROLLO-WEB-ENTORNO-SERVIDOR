<?php
require '../config/db.php';
if ($_POST) {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=? AND activo=1");
    $stmt->execute([$_POST['email']]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($_POST['password'], $usuario['password'])) {
        $_SESSION['user'] = $usuario;
        header("Location: ../index.php");
    } else {
        $error = "Usuario o contraseña incorrecta";
    }
}
include '../includes/header.php';
?>

<h2>Login</h2>
<?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>
<form method="post">
    <input name="email" type="email" placeholder="Email" class="form-control mb-2">
    <input name="password" type="password" placeholder="Contraseña" class="form-control mb-2">
    <button class="btn btn-primary">Entrar</button>
</form>

<?php include '../includes/footer.php'; ?>