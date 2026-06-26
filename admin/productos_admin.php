<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include '../includes/conexion.php';

// Procesar eliminación
if(isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conexion->query("DELETE FROM productos WHERE id = $id");
    header("Location: productos_admin.php?msg=eliminado");
    exit();
}

// Procesar destacado
if(isset($_GET['destacar'])) {
    $id = $_GET['destacar'];
    $destacar = $_GET['valor'];
    $conexion->query("UPDATE productos SET destacado = $destacar WHERE id = $id");
    header("Location: productos_admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Admin Buñuelos</title>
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
        .btn-classic {
            background: #5E3A1C;
            color: white;
            border: none;
        }
        .btn-classic:hover {
            background: #8B2C2C;
            color: white;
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
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="productos_admin.php" class="active"><i class="fas fa-cookie-bite"></i> Productos</a>
                <a href="pedidos_admin.php"><i class="fas fa-shopping-cart"></i> Pedidos</a>
                <a href="agregar_producto.php"><i class="fas fa-plus-circle"></i> Agregar Producto</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-cookie-bite"></i> Gestión de Productos</h2>
                    <a href="agregar_producto.php" class="btn btn-classic">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Producto eliminado correctamente
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Precio (C$)</th>
                                        <th>Stock</th>
                                        <th>Destacado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $productos = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
                                    while($p = $productos->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><?php echo $p['id']; ?></td>
                                        <td><?php echo $p['nombre']; ?></td>
                                        <td><?php echo substr($p['descripcion'], 0, 50) . '...'; ?></td>
                                        <td><?php echo formatMoney($p['precio']); ?></td>
                                        <td>
                                            <?php if($p['stock'] < 5): ?>
                                                <span class="badge bg-danger"><?php echo $p['stock']; ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?php echo $p['stock']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($p['destacado']): ?>
                                                <a href="?destacar=<?php echo $p['id']; ?>&valor=0" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-star"></i> Destacado
                                                </a>
                                            <?php else: ?>
                                                <a href="?destacar=<?php echo $p['id']; ?>&valor=1" class="btn btn-sm btn-secondary">
                                                    <i class="far fa-star"></i> No destacado
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="editar_producto.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?eliminar=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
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