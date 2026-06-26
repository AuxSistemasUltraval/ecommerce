<?php
// No poner session_start() aquí porque ya está en header.php
include __DIR__ . '/includes/conexion.php';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section Managua -->
<div class="hero-section">
    <div class="container text-center text-white">
        <h1>Más de 35 años de tradición nicaragüense</h1>
        <p class="lead mb-4">La receta original de la abuela Elena, hecha con amor y el mejor queso de Nicaragua</p>
        <a href="productos.php" class="btn btn-classic btn-lg">
            <i class="fas fa-shopping-bag"></i> Ver nuestro menú
        </a>
    </div>
</div>

<!-- Productos Destacados -->
<div class="container">
    <div class="text-center mb-5">
        <h2 class="display-5">Nuestros Especiales</h2>
        <div class="divider" style="width: 80px; height: 3px; background: var(--color-dorado); margin: 20px auto;"></div>
        <p class="text-muted">Los favoritos de Managua</p>
    </div>

    <div class="row g-4">
        <?php
        $sql = "SELECT * FROM productos WHERE destacado = 1 LIMIT 4";
        $resultado = $conexion->query($sql);
        
        if($resultado && $resultado->num_rows > 0):
            while($producto = $resultado->fetch_assoc()):
        ?>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-cookie-bite" style="font-size: 3rem; color: var(--color-dorado);"></i>
                    <h5 class="card-title mt-3"><?php echo $producto['nombre']; ?></h5>
                    <p class="card-text"><?php echo $producto['descripcion']; ?></p>
                    <div class="precio">
                        <?php echo formatMoney($producto['precio']); ?>
                        <small>/unidad</small>
                    </div>
                    <?php if($producto['stock'] > 0): ?>
                    <form method="POST" action="carrito.php">
                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                        <input type="hidden" name="agregar" value="1">
                        <div class="input-group mb-3">
                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>" class="form-control text-center" style="max-width: 80px; margin: 0 auto;">
                            <button type="submit" class="btn btn-classic w-100">
                                <i class="fas fa-cart-plus"></i> Agregar
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="fas fa-times-circle"></i> Agotado
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php 
            endwhile;
        else:
        ?>
        <div class="col-12 text-center">
            <p>No hay productos destacados aún. Agrega algunos desde el panel de administración.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5">
        <a href="productos.php" class="btn btn-outline-classic">
            Ver todos los productos <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Características -->
<div class="features-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-mortar-pestle"></i>
                    </div>
                    <h4>Receta Tradicional</h4>
                    <p>Preparados con la receta familiar nicaragüense que ha pasado de generación en generación</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-cheese"></i>
                    </div>
                    <h4>Queso Nicaragüense</h4>
                    <p>Usamos solo queso campesino de Chontales y Boaco, de la mejor calidad</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <h4>Envíos a toda Managua</h4>
                    <p>Entregas rápidas en toda la capital. Envíos gratis en pedidos mayores a C$ 350</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>