<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST['producto_id']) && isset($_POST['cantidad'])) {
    $id = (int)$_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];
    
    include 'includes/conexion.php';
    
    // Validar stock
    $check = $conexion->query("SELECT stock FROM productos WHERE id = $id");
    if($check && $check->num_rows > 0) {
        $producto = $check->fetch_assoc();
        if($cantidad > $producto['stock']) {
            $cantidad = $producto['stock'];
        }
    }
    
    if($cantidad > 0) {
        $_SESSION['carrito'][$id] = $cantidad;
    } else {
        unset($_SESSION['carrito'][$id]);
    }
}

header("Location: carrito.php");
exit();
?>