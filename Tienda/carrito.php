<?php
require 'config/db.php';
if(!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1;
    header("Location: carrito.php");
    exit;
}

if(isset($_POST['eliminar'])) {
    unset($_SESSION['carrito'][$_POST['id']]);
}

include 'includes/header.php';

$total = 0;
?>

<h3 class="text-secondary">Tu Carrito</h3>

<?php if(empty($_SESSION['carrito'])): ?>
    <p class="text-muted">El carrito está vacío.</p>
<?php else: ?>
<table class="table table-hover align-middle">
    <thead class="table-secondary">
        <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach($_SESSION['carrito'] as $pid => $cantidad):
        $p = $pdo->query("SELECT * FROM productos WHERE id=$pid")->fetch();
        $subtotal = $p['precio'] * $cantidad;
        $total += $subtotal;
    ?>
        <tr>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= $p['precio'] ?> €</td>
            <td><?= $cantidad ?></td>
            <td><?= $subtotal ?> €</td>
            <td>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $pid ?>">
                    <button name="eliminar" class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p class="fw-bold">Total: <?= $total ?> €</p>

<?php if(isset($_SESSION['user'])): ?>
<form method="post" action="pedidos.php">
    <input type="hidden" name="confirmar_pago" value="1">
    <button class="btn btn-accent">Pagar ahora (simulado)</button>
</form>
<?php else: ?>
<p class="text-muted">Inicia sesión para finalizar tu compra.</p>
<?php endif; ?>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>