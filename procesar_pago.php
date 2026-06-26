<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/auth.php';
requiereLogin();
include 'includes/conexion.php';

// Verificar carrito
if(empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit();
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero_tarjeta = $_POST['numero_tarjeta'];
    $fecha_exp = $_POST['fecha_exp'];
    $cvv = $_POST['cvv'];
    $nombre_titular = $_POST['nombre_titular'];
    
    // Validación simple de tarjeta (simulada)
    if(strlen($numero_tarjeta) >= 15 && strlen($cvv) == 3) {
        // Simular pago exitoso
        $exito = true;
    } else {
        $error = "Datos de tarjeta inválidos. Verifica el número y CVV.";
    }
    
    if($exito) {
        // Guardar pedido con usuario_id
        $usuario = obtenerUsuario($conexion);
        
        // Calcular total
        $total = 0;
        foreach($_SESSION['carrito'] as $id => $cantidad) {
            $result = $conexion->query("SELECT precio FROM productos WHERE id = $id");
            $producto = $result->fetch_assoc();
            $total += $producto['precio'] * $cantidad;
        }
        
        // Agregar costo de envío si aplica
        if($total < 350) {
            $total += 35;
        }
        
        // Guardar pedido
        $stmt = $conexion->prepare("
            INSERT INTO pedidos (usuario_id, nombre_cliente, email, telefono, barrio, direccion, total, estado) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmado')
        ");
        $stmt->bind_param("isssssd", 
            $usuario['id'], 
            $usuario['nombre'], 
            $usuario['email'], 
            $usuario['telefono'], 
            $_POST['barrio'], 
            $_POST['direccion'], 
            $total
        );
        $stmt->execute();
        $pedido_id = $conexion->insert_id;
        
        // Guardar detalles
        foreach($_SESSION['carrito'] as $id => $cantidad) {
            $result = $conexion->query("SELECT precio FROM productos WHERE id = $id");
            $producto = $result->fetch_assoc();
            
            $stmt_detalle = $conexion->prepare("
                INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt_detalle->bind_param("iiid", $pedido_id, $id, $cantidad, $producto['precio']);
            $stmt_detalle->execute();
            
            // Actualizar stock
            $conexion->query("UPDATE productos SET stock = stock - $cantidad WHERE id = $id");
        }
        
        // Vaciar carrito
        unset($_SESSION['carrito']);
        
        // Redirigir a confirmación
        header("Location: confirmacion_pedido.php?id=$pedido_id");
        exit();
    }
}

// Obtener datos del usuario para precargar
$usuario = obtenerUsuario($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pago - Buñuelos Doña Elena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <style>
        .tarjeta-preview {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            border-radius: 15px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1 class="mb-4"><i class="fas fa-credit-card"></i> Proceso de Pago</h1>
        
        <div class="row">
            <div class="col-md-6">
                <div class="tarjeta-preview">
                    <i class="fab fa-cc-visa fa-2x"></i>
                    <i class="fab fa-cc-mastercard fa-2x ms-2"></i>
                    <div class="mt-3">
                        <p class="mb-0">**** **** **** 1234</p>
                        <small>Válida hasta: MM/AA</small>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h5>Datos de la tarjeta (Simulado)</h5>
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Número de tarjeta *</label>
                                <input type="text" name="numero_tarjeta" class="form-control" placeholder="4242 4242 4242 4242" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Fecha expiración *</label>
                                    <input type="text" name="fecha_exp" class="form-control" placeholder="MM/AA" required>
                                </div>
                                <div class="col-md-6">
                                    <label>CVV *</label>
                                    <input type="text" name="cvv" class="form-control" placeholder="123" required>
                                </div>
                            </div>
                            <div class="mb-3 mt-3">
                                <label>Nombre del titular *</label>
                                <input type="text" name="nombre_titular" class="form-control" value="<?php echo $usuario['nombre']; ?>" required>
                            </div>
                            
                            <hr>
                            <h6>Dirección de entrega</h6>
                            <div class="mb-3">
                                <label>Barrio/Zona *</label>
                                <select name="barrio" class="form-control" required>
                                    <option value="Centro">Centro de Managua</option>
                                    <option value="Carretera Masaya">Carretera Masaya</option>
                                    <option value="Carretera Norte">Carretera Norte</option>
                                    <option value="Ciudad Sandino">Ciudad Sandino</option>
                                    <option value="Distrito V">Distrito V</option>
                                    <option value="Villa Fontana">Villa Fontana</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Dirección exacta *</label>
                                <textarea name="direccion" class="form-control" rows="2" required><?php echo $usuario['direccion'] ?? ''; ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-lock"></i> Pagar ahora
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Resumen del pedido</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $total = 0;
                        foreach($_SESSION['carrito'] as $id => $cantidad):
                            $result = $conexion->query("SELECT * FROM productos WHERE id = $id");
                            $producto = $result->fetch_assoc();
                            $subtotal = $producto['precio'] * $cantidad;
                            $total += $subtotal;
                        ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo $producto['nombre']; ?> x<?php echo $cantidad; ?></span>
                            <span><?php echo formatMoney($subtotal); ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Subtotal:</strong>
                            <span><?php echo formatMoney($total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <strong>Envío:</strong>
                            <span><?php echo $total < 350 ? formatMoney(35) : 'Gratis'; ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong class="h5">Total a pagar:</strong>
                            <strong class="h5 text-danger"><?php echo $total < 350 ? formatMoney($total + 35) : formatMoney($total); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>