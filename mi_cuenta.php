<?php
include 'includes/auth.php';
requiereLogin();
include 'includes/conexion.php';

$usuario = obtenerUsuario($conexion);

// Verificar si el usuario existe
if(!$usuario) {
    // Si no hay usuario, cerrar sesión
    session_destroy();
    header("Location: login.php");
    exit();
}

// Verificar si existe la columna usuario_id en pedidos
$check_column = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'usuario_id'");
$tiene_usuario_id = ($check_column && $check_column->num_rows > 0);

// Obtener pedidos del usuario
if($tiene_usuario_id) {
    $pedidos = $conexion->query("
        SELECT * FROM pedidos 
        WHERE usuario_id = " . intval($_SESSION['usuario_id']) . " 
        ORDER BY fecha DESC
    ");
} else {
    $pedidos = null;
}

include 'includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <i class="fas fa-user-circle" style="font-size: 4rem; color: #D4A373;"></i>
                    <h4 class="mt-2"><?php echo isset($usuario['nombre']) ? htmlspecialchars($usuario['nombre']) : 'Usuario'; ?></h4>
                    <p><?php echo isset($usuario['email']) ? htmlspecialchars($usuario['email']) : 'Sin email'; ?></p>
                    <hr>
                    <a href="logout.php" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Mis Pedidos</h5>
                </div>
                <div class="card-body">
                    <?php if(!$tiene_usuario_id): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            La base de datos necesita una actualización para guardar pedidos por usuario.
                            <a href="fix_pedidos_usuario.php" class="alert-link">Haz clic aquí para reparar</a>
                        </div>
                    <?php elseif($pedidos && $pedidos->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th># Pedido</th>
                                        <th>Fecha</th>
                                        <th>Dirección</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($p = $pedidos->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></
                                        <td><?php echo date('d/m/Y H:i', strtotime($p['fecha'])); ?></
                                        <td><?php echo isset($p['barrio']) ? htmlspecialchars($p['barrio']) : 'N/A'; ?>, <?php echo substr(htmlspecialchars($p['direccion']), 0, 30); ?>...</
                                        <td><?php echo formatMoney($p['total']); ?></
                                        <td>
                                            <?php
                                            $colores = [
                                                'pendiente' => 'warning',
                                                'confirmado' => 'info',
                                                'en_preparacion' => 'primary',
                                                'enviado' => 'success',
                                                'entregado' => 'success',
                                                'cancelado' => 'danger'
                                            ];
                                            $color = isset($colores[$p['estado']]) ? $colores[$p['estado']] : 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $color; ?>"><?php echo isset($p['estado']) ? $p['estado'] : 'pendiente'; ?></span>
                                        </
                                        <td>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#pedidoModal<?php echo $p['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </
                                    </tr>
                                    
                                    <!-- Modal Detalle Pedido -->
                                    <div class="modal fade" id="pedidoModal<?php echo $p['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Pedido #<?php echo $p['id']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h6>Productos:</h6>
                                                    <?php
                                                    $detalles = $conexion->query("
                                                        SELECT dp.*, p.nombre 
                                                        FROM detalle_pedido dp 
                                                        JOIN productos p ON dp.producto_id = p.id 
                                                        WHERE dp.pedido_id = {$p['id']}
                                                    ");
                                                    if($detalles && $detalles->num_rows > 0):
                                                    ?>
                                                    <ul class="list-group mb-3">
                                                        <?php while($det = $detalles->fetch_assoc()): ?>
                                                        <li class="list-group-item d-flex justify-content-between">
                                                            <span><?php echo htmlspecialchars($det['nombre']); ?> x<?php echo $det['cantidad']; ?></span>
                                                            <span><?php echo formatMoney($det['cantidad'] * $det['precio_unitario']); ?></span>
                                                        </li>
                                                        <?php endwhile; ?>
                                                    </ul>
                                                    <?php else: ?>
                                                        <p class="text-muted">No hay detalles disponibles</p>
                                                    <?php endif; ?>
                                                    <p><strong>Total:</strong> <?php echo formatMoney($p['total']); ?></p>
                                                    <p><strong>Dirección:</strong> <?php echo htmlspecialchars($p['direccion']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="mt-3">No tienes pedidos aún.</p>
                            <a href="productos.php" class="btn btn-classic">Realizar mi primer pedido</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>