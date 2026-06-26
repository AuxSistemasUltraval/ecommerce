<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/includes/conexion.php';

// Verificar que el carrito no esté vacío
if(empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $barrio = $_POST['barrio'];
    $direccion = $_POST['direccion'];
    
    // Validar campos
    if(empty($nombre) || empty($email) || empty($telefono) || empty($barrio) || empty($direccion)) {
        header("Location: carrito.php?error=1");
        exit();
    }
    
    // Calcular total
    $total = 0;
    $productos_carrito = [];
    
    foreach($_SESSION['carrito'] as $id => $cantidad) {
        $sql = "SELECT id, nombre, precio, stock FROM productos WHERE id = $id";
        $resultado = $conexion->query($sql);
        if($resultado && $resultado->num_rows > 0) {
            $producto = $resultado->fetch_assoc();
            $total += $producto['precio'] * $cantidad;
            $productos_carrito[] = [
                'id' => $id,
                'cantidad' => $cantidad,
                'precio' => $producto['precio'],
                'nombre' => $producto['nombre']
            ];
        }
    }
    
    // Calcular costo de envío (si aplica)
    $costo_envio = 0;
    if($total < 350) {
        $costo_envio = 35;
        $total += $costo_envio;
    }
    
    // Insertar pedido (sin incluir municipio si no existe la columna)
    // Primero verificar qué columnas existen
    $columns = [];
    $values = [];
    $types = "";
    $params = [];
    
    // Columnas base que siempre existen
    $columns = ['nombre_cliente', 'email', 'telefono', 'barrio', 'direccion', 'total'];
    $values = ['?', '?', '?', '?', '?', '?'];
    $params = [$nombre, $email, $telefono, $barrio, $direccion, $total];
    $types = "sssssd";
    
    // Verificar si existe columna municipio
    $check = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'municipio'");
    if($check->num_rows > 0) {
        $columns[] = 'municipio';
        $values[] = '?';
        $params[] = 'Managua';
        $types .= "s";
    }
    
    // Verificar si existe columna estado
    $check = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'estado'");
    if($check->num_rows > 0) {
        $columns[] = 'estado';
        $values[] = '?';
        $params[] = 'pendiente';
        $types .= "s";
    }
    
    $sql = "INSERT INTO pedidos (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $values) . ")";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if(!$stmt->execute()) {
        die("Error al guardar pedido: " . $conexion->error);
    }
    
    $pedido_id = $conexion->insert_id;
    
    // Guardar detalles del pedido
    foreach($productos_carrito as $item) {
        $sql_detalle = "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) 
                        VALUES (?, ?, ?, ?)";
        $stmt_detalle = $conexion->prepare($sql_detalle);
        $stmt_detalle->bind_param("iiid", $pedido_id, $item['id'], $item['cantidad'], $item['precio']);
        $stmt_detalle->execute();
        
        // Actualizar stock
        $nuevo_stock = $item['stock'] - $item['cantidad'];
        $conexion->query("UPDATE productos SET stock = $nuevo_stock WHERE id = {$item['id']}");
    }
    
    // Vaciar carrito
    unset($_SESSION['carrito']);
    
    // Mostrar confirmación
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="container">
        <div class="alert alert-success text-center p-5" style="background: #d4edda; border-radius: 15px;">
            <i class="fas fa-check-circle" style="font-size: 5rem; color: #28a745;"></i>
            <h2 class="mt-3">¡Pedido Realizado con Éxito!</h2>
            <p class="lead">Gracias por tu compra, <strong><?php echo htmlspecialchars($nombre); ?></strong>.</p>
            <div class="card mt-4" style="max-width: 400px; margin: 0 auto;">
                <div class="card-body">
                    <h5>Detalle del pedido</h5>
                    <p><strong>Número de pedido:</strong> #<?php echo $pedido_id; ?></p>
                    <p><strong>Total a pagar:</strong> <?php echo formatMoney($total); ?></p>
                    <?php if($costo_envio > 0): ?>
                        <p><small>* Incluye envío: <?php echo formatMoney($costo_envio); ?></small></p>
                    <?php endif; ?>
                    <p><strong>Dirección:</strong> <?php echo htmlspecialchars($barrio . ', ' . $direccion); ?></p>
                    <hr>
                    <p><i class="fas fa-clock"></i> Tiempo estimado de entrega: 1-2 horas</p>
                    <p><i class="fab fa-whatsapp"></i> Te contactaremos al <?php echo htmlspecialchars($telefono); ?></p>
                </div>
            </div>
            <div class="mt-4">
                <a href="index.php" class="btn btn-classic">
                    <i class="fas fa-home"></i> Volver al Inicio
                </a>
                <a href="productos.php" class="btn btn-outline-classic">
                    <i class="fas fa-shopping-bag"></i> Seguir comprando
                </a>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit();
}
?>