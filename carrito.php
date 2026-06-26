<?php
// Iniciar sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/includes/conexion.php';

// PROCESAR AGREGAR PRODUCTO AL CARRITO
if(isset($_POST['agregar']) && isset($_POST['producto_id'])) {
    $producto_id = (int)$_POST['producto_id'];
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
    
    // Validar que el producto existe
    $check = $conexion->query("SELECT id, stock FROM productos WHERE id = $producto_id");
    if($check && $check->num_rows > 0) {
        $producto = $check->fetch_assoc();
        
        // Validar stock
        if($cantidad > $producto['stock']) {
            $cantidad = $producto['stock'];
        }
        
        // Inicializar carrito si no existe
        if(!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        
        // Agregar o actualizar producto
        if(isset($_SESSION['carrito'][$producto_id])) {
            $_SESSION['carrito'][$producto_id] += $cantidad;
            // No exceder el stock
            if($_SESSION['carrito'][$producto_id] > $producto['stock']) {
                $_SESSION['carrito'][$producto_id] = $producto['stock'];
            }
        } else {
            $_SESSION['carrito'][$producto_id] = $cantidad;
        }
        
        // Redirigir para evitar reenvío del formulario
        header("Location: carrito.php?agregado=1");
        exit();
    }
}

// ELIMINAR PRODUCTO DEL CARRITO
if(isset($_GET['eliminar'])) {
    $producto_id = (int)$_GET['eliminar'];
    if(isset($_SESSION['carrito'][$producto_id])) {
        unset($_SESSION['carrito'][$producto_id]);
    }
    header("Location: carrito.php");
    exit();
}

// VACIAR CARRITO COMPLETO
if(isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php");
    exit();
}

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="display-5 mb-4">
        <i class="fas fa-shopping-cart"></i> Mi Carrito
    </h1>

    <?php if(isset($_GET['agregado'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> ¡Producto agregado al carrito exitosamente!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(empty($_SESSION['carrito']) || count($_SESSION['carrito']) == 0): ?>
        <div class="alert alert-info text-center p-5">
            <i class="fas fa-shopping-basket" style="font-size: 4rem;"></i>
            <h3 class="mt-3">Tu carrito está vacío</h3>
            <p>¡Anímate y prueba nuestros deliciosos buñuelos!</p>
            <a href="productos.php" class="btn btn-classic mt-3">
                <i class="fas fa-bread-slice"></i> Ver productos
            </a>
        </div>
    <?php else: ?>
    
    <div class="table-responsive">
        <table class="table table-classic">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach($_SESSION['carrito'] as $id => $cantidad):
                    $sql = "SELECT * FROM productos WHERE id = $id";
                    $resultado = $conexion->query($sql);
                    if($resultado && $resultado->num_rows > 0):
                        $producto = $resultado->fetch_assoc();
                        $subtotal = $producto['precio'] * $cantidad;
                        $total += $subtotal;
                ?>
                <tr>
                    <td>
                        <strong><?php echo $producto['nombre']; ?></strong><br>
                        <small class="text-muted"><?php echo $producto['descripcion']; ?></small>
                    </
                    <td>
                        <form method="POST" action="actualizar_carrito.php">
                            <input type="hidden" name="producto_id" value="<?php echo $id; ?>">
                            <input type="number" name="cantidad" value="<?php echo $cantidad; ?>" min="1" max="<?php echo $producto['stock']; ?>" class="form-control" style="width: 80px;" onchange="this.form.submit()">
                        </form>
                    </
                    <td><?php echo formatMoney($producto['precio']); ?></
                    <td class="text-danger fw-bold"><?php echo formatMoney($subtotal); ?></
                    <td>
                        <a href="carrito.php?eliminar=<?php echo $id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </
                </tr>
                <?php 
                    endif;
                endforeach; 
                ?>
                <tr class="table-active">
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2">
                        <h4 class="text-danger m-0"><?php echo formatMoney($total); ?></h4>
                    </
                </tr>
                <tr>
                    <td colspan="5" class="text-end">
                        <a href="carrito.php?vaciar=1" class="btn btn-sm btn-secondary" onclick="return confirm('¿Vaciar todo el carrito?')">
                            <i class="fas fa-trash-alt"></i> Vaciar carrito
                        </a>
                    </
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="row mt-4">
        <!-- Columna del botón de pago -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5><i class="fas fa-credit-card"></i> Finalizar Compra</h5>
                    
                    <?php if(isset($_SESSION['usuario_id'])): ?>
                        <a href="procesar_pago.php" class="btn btn-success w-100">
                            <i class="fas fa-credit-card"></i> Proceder al Pago
                        </a>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i> 
                            <a href="login.php">Inicia sesión</a> o <a href="registro.php">regístrate</a> para completar tu compra.
                        </div>
                        <a href="login.php" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión para Pagar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Columna de información importante -->
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h5><i class="fas fa-info-circle"></i> Información importante</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success"></i> Envíos en Managua dentro de 1-2 horas</li>
                        <li><i class="fas fa-check-circle text-success"></i> Envíos gratis en pedidos mayores a C$ 350</li>
                        <li><i class="fas fa-check-circle text-success"></i> Aceptamos Córdobas en efectivo y tarjetas</li>
                        <li><i class="fas fa-check-circle text-success"></i> Productos recién hechos cada mañana</li>
                    </ul>
                    <hr>
                    <div class="text-center">
                        <i class="fas fa-money-bill-wave fa-2x mx-2"></i>
                        <i class="fab fa-cc-visa fa-2x mx-2"></i>
                        <i class="fab fa-cc-mastercard fa-2x mx-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>