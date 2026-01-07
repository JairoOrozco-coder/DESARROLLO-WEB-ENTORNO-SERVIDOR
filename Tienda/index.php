<?php
include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-3">
        <div class="p-3 mb-3 border rounded" style="border-color: #8B0000; background-color:#fff;">
            <h5 class="mb-3 text-dark">Categorías</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item" style="border-color:#8B0000;">Categoría 1</li>
                <li class="list-group-item" style="border-color:#8B0000;">Categoría 2</li>
            </ul>
        </div>
    </div>

    <div class="col-md-9">
        <h3 class="mb-3 text-dark">Catálogo de Productos</h3>
        <div class="row g-3">
            <?php for($i=1; $i<=6; $i++): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="https://via.placeholder.com/300x180?text=Producto+<?= $i ?>" class="card-img-top">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title text-dark">Producto <?= $i ?></h5>
                            <p class="card-text text-muted">Descripción breve</p>
                        </div>
                        <div>
                            <p class="fw-bold" style="color: #8B0000;">Precio: <?= 10*$i ?> €</p>
                            <a href="carrito.php?id=<?= $i ?>" class="btn btn-accent w-100">Añadir al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>