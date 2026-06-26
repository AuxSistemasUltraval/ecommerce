<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include '../includes/conexion.php';

$id = $_GET['id'];
$pedido = $conexion->query("SELECT * FROM pedidos WHERE id = $id")->fetch_assoc();

if(!$pedido) {
    header("Location: pedidos_admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Pedido #<?php echo $id; ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
        }
        .btn-print {
            background: #5E3A1C;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h3>Pedido #<?php echo $id; ?></h3>
                <small>Fecha: <?php echo $pedido['fecha']; ?></small>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Información del cliente</h5>
                        <p>
                            <strong>Nombre:</strong> <?php echo $pedido['nombre_cliente']; ?><br>
                            <strong>Email:</strong> <?php echo $pedido['email']; ?><br>
                            <strong>Teléfono:</strong> <?php echo $pedido['telefono']; ?><br>
                            <strong>Barrio/Zona:</strong> <?php echo $pedido['barrio']; ?><br>
                            <strong>Dirección:</strong> <?php echo $pedido['direccion']; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Información del pedido</h5>
                        <p>
                            <strong>Estado:</strong> 
                            <span class="badge bg-<?php 
                                echo $pedido['estado'] == 'pendiente' ? 'warning' : 
                                    ($pedido['estado'] == 'confirmado' ? 'info' :
                                    ($pedido['estado'] == 'en_preparacion' ? 'primary' :
                                    ($pedido['estado'] == 'enviado' ? 'success' :
                                    ($pedido['estado'] == 'entregado' ? 'success' : 'danger'))));
                            ?>">
                                <?php echo $pedido['estado']; ?>
                            </span><br>
                            <strong>Total:</strong> <?php echo formatMoney($pedido['total']); ?>
                        </p>
                    </div>
                </div>
                
                <h5 class="mt-4">Productos</h5>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $detalles = $conexion->query("
                            SELECT dp.*, p.nombre 
                            FROM detalle_pedido dp 
                            JOIN productos p ON dp.producto_id = p.id 
                            WHERE dp.pedido_id = $id
                        ");
                        while($det = $detalles->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $det['nombre']; ?></td>
                            <td><?php echo $det['cantidad']; ?></
                            <td><?php echo formatMoney($det['precio_unitario']); ?></
                            <td><?php echo formatMoney($det['cantidad'] * $det['precio_unitario']); ?></
                        </tr>
                        <?php endwhile; ?>
                        <tr class="table-active">
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td><strong><?php echo formatMoney($pedido['total']); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="text-end">
                    <button onclick="window.print()" class="btn btn-print">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                    <a href="pedidos_admin.php" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>