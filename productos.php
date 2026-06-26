<?php
// No poner session_start() aquí porque ya está en header.php
include __DIR__ . '/includes/conexion.php';
include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="text-center mb-5">
        <h1 class="display-5">Nuestros Productos</h1>
        <div class="divider" style="width: 80px; height: 3px; background: var(--color-dorado); margin: 20px auto;">
        </div>
        <p class="text-muted">Elige tus buñuelos favoritos y disfruta del sabor tradicional nicaragüense</p>
        <small class="text-muted"><i class="fas fa-money-bill-wave"></i> Todos los precios en Córdobas (NIO)</small>
    </div>

    <!-- Buscador -->
    <div class="row mb-4">
        <div class="col-md-6 mx-auto">
            <div class="input-group">
                <input type="text" id="buscarProducto" class="form-control" placeholder="Buscar producto...">
                <button class="btn btn-classic" onclick="filtrarProductos()">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4" id="productosContainer">
        <?php
        $sql = "SELECT * FROM productos ORDER BY nombre";
        $resultado = $conexion->query($sql);

        while ($producto = $resultado->fetch_assoc()):
            ?>
            <div class="col-md-3 producto-item" data-nombre="<?php echo strtolower($producto['nombre']); ?>">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-cookie-bite" style="font-size: 3rem; color: var(--color-dorado);"></i>
                        </div>
                        <h5 class="card-title"><?php echo $producto['nombre']; ?></h5>
                        <p class="card-text small"><?php echo $producto['descripcion']; ?></p>
                        <div class="precio">
                            <?php echo formatMoney($producto['precio']); ?>
                        </div>
                        <div class="stock-info mb-2">
                            <?php if ($producto['stock'] > 0): ?>
                                <small class="text-success">
                                    <i class="fas fa-check-circle"></i> Disponible
                                </small>
                            <?php else: ?>
                                <small class="text-danger">
                                    <i class="fas fa-times-circle"></i> Agotado
                                </small>
                            <?php endif; ?>
                        </div>

                        <?php if ($producto['stock'] > 0): ?>
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                <input type="hidden" name="agregar" value="1">
                                <div class="d-flex gap-2">
                                    <input type="number" name="cantidad" value="1" min="1"
                                        max="<?php echo $producto['stock']; ?>" class="form-control text-center"
                                        style="width: 70px;">
                                    <button type="submit" class="btn btn-classic flex-grow-1">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="fas fa-times-circle"></i> No disponible
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <!-- Categorías -->
    <div class="mb-4">
        <div class="btn-group w-100">
            <a href="?categoria=todos" class="btn btn-outline-classic">Todos</a>
            <a href="?categoria=bunuelos" class="btn btn-outline-classic">Buñuelos</a>
            <a href="?categoria=combos" class="btn btn-outline-classic">Combos</a>
            <a href="?categoria=salsas" class="btn btn-outline-classic">Salsas</a>
        </div>
    </div>
</div>

<script>
    function filtrarProductos() {
        const busqueda = document.getElementById('buscarProducto').value.toLowerCase();
        const productos = document.querySelectorAll('.producto-item');

        productos.forEach(producto => {
            const nombre = producto.getAttribute('data-nombre');
            if (nombre.includes(busqueda)) {
                producto.style.display = 'block';
            } else {
                producto.style.display = 'none';
            }
        });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>