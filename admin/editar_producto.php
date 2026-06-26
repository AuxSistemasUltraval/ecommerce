<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include '../includes/conexion.php';

$id = $_GET['id'];
$producto = $conexion->query("SELECT * FROM productos WHERE id = $id")->fetch_assoc();

if(!$producto) {
    header("Location: productos_admin.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['actualizar'])) {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $destacado = isset($_POST['destacado']) ? 1 : 0;
        
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, destacado=? WHERE id=?");
        $stmt->bind_param("ssdiii", $nombre, $descripcion, $precio, $stock, $destacado, $id);
        $stmt->execute();
        header("Location: productos_admin.php?msg=actualizado");
    }
    
    if(isset($_POST['eliminar'])) {
        $conexion->query("DELETE FROM productos WHERE id = $id");
        header("Location: productos_admin.php?msg=eliminado");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - Admin</title>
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
        .sidebar a:hover {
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
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <h5><i class="fas fa-utensils"></i> Buñuelos</h5>
                    <small>Doña Elena - Managua</small>
                </div>
                <hr class="bg-light">
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="productos_admin.php"><i class="fas fa-cookie-bite"></i> Productos</a>
                <a href="pedidos_admin.php"><i class="fas fa-shopping-cart"></i> Pedidos</a>
                <a href="agregar_producto.php"><i class="fas fa-plus-circle"></i> Agregar Producto</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
            </div>
            
            <div class="col-md-10 p-4">
                <h2><i class="fas fa-edit"></i> Editar Producto</h2>
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label>Nombre del Buñuelo</label>
                                        <input type="text" name="nombre" class="form-control" value="<?php echo $producto['nombre']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label>Descripción</label>
                                        <textarea name="descripcion" class="form-control" rows="4" required><?php echo $producto['descripcion']; ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Precio (Córdobas)</label>
                                                <input type="number" name="precio" class="form-control" value="<?php echo $producto['precio']; ?>" step="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Stock disponible</label>
                                                <input type="number" name="stock" class="form-control" value="<?php echo $producto['stock']; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" name="destacado" class="form-check-input" id="destacado" <?php echo $producto['destacado'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="destacado">
                                            Producto destacado
                                        </label>
                                    </div>
                                    
                                    <button type="submit" name="actualizar" class="btn btn-classic">
                                        <i class="fas fa-save"></i> Actualizar
                                    </button>
                                    <button type="submit" name="eliminar" class="btn btn-danger" onclick="return confirm('¿Eliminar este producto?')">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                    <a href="productos_admin.php" class="btn btn-secondary">Cancelar</a>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Información actual</h5>
                                <p><strong>ID del producto:</strong> #<?php echo $producto['id']; ?></p>
                                <p><strong>Creado:</strong> <?php echo $producto['fecha_creacion']; ?></p>
                                <hr>
                                <div class="alert alert-info">
                                    <i class="fas fa-lightbulb"></i>
                                    <strong>¿Stock bajo?</strong> Si el stock es menor a 10, aparecerá una alerta en el dashboard.
                                </div>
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