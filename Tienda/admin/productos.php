<?php
require '../config/db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'admin') die("Acceso denegado");

if(isset($_POST['crear'])) {
    $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria_id, activo) VALUES (?,?,?,?,1)");
    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $_POST['categoria_id']
    ]);
}

if(isset($_POST['editar'])) {
    $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria_id=? WHERE id=?");
    $stmt->execute([
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $_POST['categoria_id'],
        $_POST['id']
    ]);
}

if(isset($_POST['borrar'])) {
    $stmt = $pdo->prepare("UPDATE productos SET activo=0 WHERE id=?");
    $stmt->execute([$_POST['id']]);
}

include '../includes/header.php';

$productos = $pdo->query("SELECT * FROM productos")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<h2>Panel de Productos</h2>

<h4>Crear producto</h4>
<form method="post" class="mb-3">
    <input name="nombre" placeholder="Nombre" class="form-control mb-1">
    <textarea name="descripcion" placeholder="Descripción" class="form-control mb-1"></textarea>
    <input name="precio" placeholder="Precio" class="form-control mb-1">
    <select name="categoria_id" class="form-control mb-1">
        <?php foreach($categorias as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
        <?php endforeach; ?>
    </select>
    <button name="crear" class="btn btn-success">Crear</button>
</form>

<h4>Productos existentes</h4>
<table class="table">
    <thead>
        <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Activo</th><th>Acciones</th></tr>
    </thead>
    <tbody>
        <?php foreach($productos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['nombre'] ?></td>
            <td><?= $p['precio'] ?> €</td>
            <td><?= $p['activo'] ? "Sí" : "No" ?></td>
            <td>
                <form method="post" style="display:inline">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button name="borrar" class="btn btn-danger btn-sm">Baja</button>
                </form>
                <button class="btn btn-primary btn-sm" onclick="editar(<?= $p['id'] ?>,'<?= $p['nombre'] ?>','<?= $p['descripcion'] ?>','<?= $p['precio'] ?>','<?= $p['categoria_id'] ?>')">Editar</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div id="editarForm" style="display:none;">
    <h4>Editar producto</h4>
    <form method="post">
        <input type="hidden" name="id" id="edit_id">
        <input name="nombre" id="edit_nombre" class="form-control mb-1">
        <textarea name="descripcion" id="edit_descripcion" class="form-control mb-1"></textarea>
        <input name="precio" id="edit_precio" class="form-control mb-1">
        <select name="categoria_id" id="edit_categoria" class="form-control mb-1">
            <?php foreach($categorias as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <button name="editar" class="btn btn-primary">Guardar cambios</button>
    </form>
</div>

<script>
function editar(id,nombre,desc,precio,categoria){
    document.getElementById('editarForm').style.display='block';
    document.getElementById('edit_id').value=id;
    document.getElementById('edit_nombre').value=nombre;
    document.getElementById('edit_descripcion').value=desc;
    document.getElementById('edit_precio').value=precio;
    document.getElementById('edit_categoria').value=categoria;
}
</script>

<?php include '../includes/footer.php'; ?>