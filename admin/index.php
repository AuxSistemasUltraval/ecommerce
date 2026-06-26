<?php
session_start();

// Verificar autenticación
if(!isset($_SESSION['admin'])) {
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pass'])) {
        if($_POST['pass'] == 'admin123') {
            $_SESSION['admin'] = true;
            header("Location: index.php");
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    }
    // Mostrar login
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login Admin - Buñuelos Doña Elena</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: linear-gradient(135deg, #5E3A1C 0%, #8B2C2C 100%);
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .login-card {
                background: white;
                border-radius: 15px;
                padding: 40px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                width: 100%;
                max-width: 400px;
            }
            .login-card h2 {
                color: #8B2C2C;
                text-align: center;
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <div class="login-card">
            <h2>🔐 Panel Administrador</h2>
            <h5 class="text-center mb-4">Buñuelos Doña Elena - Managua</h5>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="pass" class="form-control" required autofocus>
                    <div class="form-text">Contraseña: <strong>admin123</strong></div>
                </div>
                <button type="submit" class="btn btn-danger w-100">Acceder</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Si está autenticado, mostrar panel
include '../includes/conexion.php';

// Obtener estadísticas con manejo de errores
$total_productos = $conexion->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$total_pedidos = $conexion->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'];
$pedidos_hoy = $conexion->query("SELECT COUNT(*) as total FROM pedidos WHERE DATE(fecha) = CURDATE()")->fetch_assoc()['total'];

// Calcular ventas hoy (sin filtrar por estado si la columna no existe)
$ventas_hoy = 0;
$query_ventas = $conexion->query("SELECT SUM(total) as total FROM pedidos WHERE DATE(fecha) = CURDATE()");
if($query_ventas) {
    $ventas_hoy = $query_ventas->fetch_assoc()['total'] ?? 0;
}

$stock_bajo = $conexion->query("SELECT COUNT(*) as total FROM productos WHERE stock < 10")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Buñuelos Doña Elena</title>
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
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 2.5rem;
            color: #D4A373;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <h5><i class="fas fa-utensils"></i> Buñuelos</h5>
                    <small>Doña Elena - Managua</small>
                </div>
                <hr class="bg-light">
                <a href="index.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="productos_admin.php">
                    <i class="fas fa-cookie-bite"></i> Productos
                </a>
                <a href="pedidos_admin.php">
                    <i class="fas fa-shopping-cart"></i> Pedidos
                </a>
                <a href="agregar_producto.php">
                    <i class="fas fa-plus-circle"></i> Agregar Producto
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
                    <div>
                        <span class="badge bg-danger">Managua, Nicaragua</span>
                        <span class="badge bg-warning text-dark"><?php echo date('d/m/Y H:i'); ?></span>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Total Productos</h6>
                                    <h3><?php echo $total_productos; ?></h3>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-cookie-bite"></i>
                                </div>
                            </div>
                            <small class="text-success">
                                <i class="fas fa-check-circle"></i> Activos
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Total Pedidos</h6>
                                    <h3><?php echo $total_pedidos; ?></h3>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                            </div>
                            <small class="text-info">
                                <i class="fas fa-clock"></i> Histórico
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Pedidos Hoy</h6>
                                    <h3><?php echo $pedidos_hoy; ?></h3>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                            <small class="text-primary">
                                <i class="fas fa-chart-line"></i> En proceso
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Ventas Hoy</h6>
                                    <h3><?php echo formatMoney($ventas_hoy ?? 0); ?></h3>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                            </div>
                            <small class="text-success">
                                <i class="fas fa-trending-up"></i> En Córdobas
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Alertas -->
                <?php if($stock_bajo > 0): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>¡Atención!</strong> Hay <?php echo $stock_bajo; ?> productos con stock bajo (menos de 10 unidades).
                    <a href="productos_admin.php" class="alert-link">Revisar inventario</a>
                </div>
                <?php endif; ?>
                
                <!-- Últimos pedidos -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Últimos Pedidos - Managua</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $ultimos_pedidos = $conexion->query("
                            SELECT * FROM pedidos 
                            ORDER BY fecha DESC 
                            LIMIT 10
                        ");
                        ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Teléfono</th>
                                        <th>Barrio/Zona</th>
                                        <th>Total</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($ultimos_pedidos && $ultimos_pedidos->num_rows > 0): ?>
                                    <?php while($pedido = $ultimos_pedidos->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $pedido['id']; ?></
                                        <td><?php echo $pedido['nombre_cliente']; ?></
                                        <td><?php echo $pedido['telefono']; ?></
                                        <td><?php echo $pedido['barrio'] ?? 'N/A'; ?></
                                        <td><?php echo formatMoney($pedido['total']); ?></
                                        <td><?php echo date('d/m H:i', strtotime($pedido['fecha'])); ?></
                                        <td>
                                            <a href="ver_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No hay pedidos registrados aún</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>