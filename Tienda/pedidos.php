<?php
require 'config/db.php';
if(!isset($_SESSION['user'])) die("Debes iniciar sesión");
$usuario_id = $_SESSION['user']['id'];

if(isset($_GET['comprar']) && isset($_SESSION['carrito'])) {
    $total = 0;
    foreach($_SESSION['carrito'] as $pid => $cantidad){
        $prod = $pdo->query("SELECT * FROM productos WHERE id=$pid")->fetch();
        $total += $prod['precio'] * $cantidad;
    }
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id,total) VALUES (?,?)");
    $stmt->execute([$usuario_id,$total]);
    $pedido_id = $pdo->lastInsertId();

    foreach($_SESSION['carrito'] as $pid => $cantidad){
        $prod = $pdo->query("SELECT * FROM productos WHERE id=$pid")->fetch();
        $stmt2 = $pdo->prepare("INSERT INTO detalle_pedido (pedido_id,producto_id,cantidad,precio) VALUES (?,?,?,?)");
        $stmt2->execute([$pedido_id,$pid,$cantidad,$prod['precio']]);
    }

    unset($_SESSION['carrito']);
    header("Location: pedidos.php");
}

include 'includes/header.php';

$pedidos = $pdo->query("SELECT * FROM pedidos WHERE usuario_id=$usuario_id ORDER BY fecha DESC")->fetchAll();
?>

<h2>Mis pedidos</h2>

<?php if(!empty($_SESSION['carrito'])): ?>
    <a href="pedidos.php?comprar=1" class="btn btn-success mb-3">Finalizar compra</a>
<?php endif; ?>

<table class="table">
    <thead>
        <tr><th>ID</th><th>Total</th><th>Estado</th><th>Fecha</th></tr>
    </thead>
    <tbody>
        <?php foreach($pedidos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['total'] ?> €</td>
            <td><?= $p['estado'] ?></td>
            <td><?= $p['fecha'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>