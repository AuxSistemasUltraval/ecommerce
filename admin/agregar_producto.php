<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include '../includes/conexion.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    
    $stmt = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, destacado) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdii", $nombre, $descripcion, $precio, $stock, $destacado);
    
    if($stmt->execute()) {
        header("Location: productos_admin.php?msg=agregado");
    } else {
        $error = "Error al agregar producto";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto - Admin</title>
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
                <a href="productos_admin.php"><i class="fas fa-cookie-bite"></i> Productos</a>
                <a href="pedidos_admin.php"><i class="fas fa-shopping-cart"></i> Pedidos</a>
                <a href="agregar_producto.php" class="active"><i class="fas fa-plus-circle"></i> Agregar Producto</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2><i class="fas fa-plus-circle"></i> Agregar Nuevo Producto</h2>
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <?php if(isset($error)): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>
                                
                                <form method="POST">
                                    <div class="mb-3">
                                        <label>Nombre del Buñuelo *</label>
                                        <input type="text" name="nombre" class="form-control" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label>Descripción *</label>
                                        <textarea name="descripcion" class="form-control" rows="4" required></textarea>
                                        <small class="text-muted">Describe los ingredientes y características</small>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Precio (Córdobas) *</label>
                                                <input type="number" name="precio" class="form-control" step="1" required>
                                                <small>Ej: 18, 22, 28</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Stock disponible *</label>
                                                <input type="number" name="stock" class="form-control" value="10" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" name="destacado" class="form-check-input" id="destacado">
                                        <label class="form-check-label" for="destacado">
                                            Marcar como producto destacado
                                        </label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-classic">
                                        <i class="fas fa-save"></i> Guardar Producto
                                    </button>
                                    <a href="productos_admin.php" class="btn btn-secondary">Cancelar</a>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5><i class="fas fa-info-circle"></i> Consejos</h5>
                                <ul>
                                    <li>Los precios deben ser en <strong>Córdobas (NIO)</strong></li>
                                    <li>Mantén un stock mínimo de 10 unidades por producto</li>
                                    <li>Los productos destacados aparecen en la página principal</li>
                                    <li>Usa descripciones claras y atractivas</li>
                                </ul>
                                <hr>
                                <h6>Precios sugeridos:</h6>
                                <ul>
                                    <li>Buñuelo Clásico: C$ 15-20</li>
                                    <li>Buñuelo de Queso: C$ 20-25</li>
                                    <li>Buñuelo Relleno: C$ 25-30</li>
                                    <li>Paquete x6: C$ 50-60</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>