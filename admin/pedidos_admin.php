<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include '../includes/conexion.php';

// Actualizar estado del pedido
if(isset($_POST['actualizar_estado'])) {
    $pedido_id = $_POST['pedido_id'];
    $estado = $_POST['estado'];
    $conexion->query("UPDATE pedidos SET estado = '$estado' WHERE id = $pedido_id");
    header("Location: pedidos_admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - Admin Buñuelos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
        }
        .sidebar {
            background: #5E3A1C;
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 15px 20px;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #8B2C2C;
            padding-left: 30px;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <h5><i class="fas fa-utensils"></i> Buñuelos</h5>
                    <small>Doña Elena - Managua</small>
                </div>
                <hr class="bg-light">
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="productos_admin.php"><i class="fas fa-cookie-bite"></i> Productos</a>
                <a href="pedidos_admin.php" class="active"><i class="fas fa-shopping-cart"></i> Pedidos</a>
                <a href="agregar_producto.php"><i class="fas fa-plus-circle"></i> Agregar Producto</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
            </div>
            
            <div class="col-md-10 p-4">
                <h2><i class="fas fa-shopping-cart"></i> Gestión de Pedidos - Managua</h2>
                <hr>
                
                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row">
                            <div class="col-md-3">
                                <label>Filtrar por estado</label>
                                <select name="estado" class="form-control" onchange="this.form.submit()">
                                    <option value="">Todos</option>
                                    <option value="pendiente">Pendiente</option>
                                    <option value="confirmado">Confirmado</option>
                                    <option value="en_preparacion">En preparación</option>
                                    <option value="enviado">Enviado</option>
                                    <option value="entregado">Entregado</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Teléfono</th>
                                        <th>Barrio/Zona</th>
                                        <th>Dirección</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $filtro = isset($_GET['estado']) && $_GET['estado'] != '' ? "WHERE estado = '{$_GET['estado']}'" : "";
                                    $pedidos = $conexion->query("SELECT * FROM pedidos $filtro ORDER BY fecha DESC");
                                    
                                    while($p = $pedidos->fetch_assoc()):
                                        $estados = [
                                            'pendiente' => 'warning',
                                            'confirmado' => 'info',
                                            'en_preparacion' => 'primary',
                                            'enviado' => 'success',
                                            'entregado' => 'success',
                                            'cancelado' => 'danger'
                                        ];
                                        $color = $estados[$p['estado']] ?? 'secondary';
                                    ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></
                                        <td><?php echo $p['nombre_cliente']; ?></
                                        <td><?php echo $p['telefono']; ?></
                                        <td><?php echo $p['barrio'] ?: 'N/A'; ?></
                                        <td><?php echo substr($p['direccion'], 0, 30) . '...'; ?></
                                        <td><?php echo formatMoney($p['total']); ?></
                                        <td>
                                            <span class="badge bg-<?php echo $color; ?>">
                                                <?php echo $p['estado']; ?>
                                            </span>
                                        </
                                        <td><?php echo date('d/m/Y H:i', strtotime($p['fecha'])); ?></
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalPedido<?php echo $p['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEstado<?php echo $p['id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </
                                    </tr>
                                    
                                    <!-- Modal Ver Pedido -->
                                    <div class="modal fade" id="modalPedido<?php echo $p['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Pedido #<?php echo $p['id']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h6>Información del cliente</h6>
                                                    <p><strong>Nombre:</strong> <?php echo $p['nombre_cliente']; ?><br>
                                                    <strong>Teléfono:</strong> <?php echo $p['telefono']; ?><br>
                                                    <strong>Email:</strong> <?php echo $p['email']; ?><br>
                                                    <strong>Barrio/Zona:</strong> <?php echo $p['barrio']; ?><br>
                                                    <strong>Dirección:</strong> <?php echo $p['direccion']; ?></p>
                                                    
                                                    <h6>Productos</h6>
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $detalles = $conexion->query("
                                                                SELECT dp.*, p.nombre 
                                                                FROM detalle_pedido dp 
                                                                JOIN productos p ON dp.producto_id = p.id 
                                                                WHERE dp.pedido_id = {$p['id']}
                                                            ");
                                                            while($det = $detalles->fetch_assoc()):
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $det['nombre']; ?></
                                                                <td><?php echo $det['cantidad']; ?></
                                                                <td><?php echo formatMoney($det['precio_unitario']); ?></
                                                                <td><?php echo formatMoney($det['cantidad'] * $det['precio_unitario']); ?></
                                                            </tr>
                                                            <?php endwhile; ?>
                                                            <tr class="table-active">
                                                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                                <td><strong><?php echo formatMoney($p['total']); ?></strong></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Modal Cambiar Estado -->
                                    <div class="modal fade" id="modalEstado<?php echo $p['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning">
                                                    <h5 class="modal-title">Cambiar estado del pedido #<?php echo $p['id']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="pedido_id" value="<?php echo $p['id']; ?>">
                                                        <label>Nuevo estado:</label>
                                                        <select name="estado" class="form-control">
                                                            <option value="pendiente" <?php echo $p['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                                            <option value="confirmado" <?php echo $p['estado'] == 'confirmado' ? 'selected' : ''; ?>>Confirmado</option>
                                                            <option value="en_preparacion" <?php echo $p['estado'] == 'en_preparacion' ? 'selected' : ''; ?>>En preparación</option>
                                                            <option value="enviado" <?php echo $p['estado'] == 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                                                            <option value="entregado" <?php echo $p['estado'] == 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                                                            <option value="cancelado" <?php echo $p['estado'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                                        </select>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" name="actualizar_estado" class="btn btn-primary">Actualizar</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>