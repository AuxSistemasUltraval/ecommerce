<?php
include 'includes/conexion.php';

echo "<h1>Reparando tabla de pedidos</h1>";

// Verificar columnas
$columnas = [
    'municipio' => "ALTER TABLE pedidos ADD COLUMN municipio VARCHAR(50) DEFAULT 'Managua'",
    'barrio' => "ALTER TABLE pedidos ADD COLUMN barrio VARCHAR(100)",
    'estado' => "ALTER TABLE pedidos ADD COLUMN estado ENUM('pendiente', 'confirmado', 'en_preparacion', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente'"
];

foreach($columnas as $columna => $sql) {
    $check = $conexion->query("SHOW COLUMNS FROM pedidos LIKE '$columna'");
    if($check->num_rows == 0) {
        if($conexion->query($sql)) {
            echo "✅ Columna '$columna' agregada correctamente<br>";
        } else {
            echo "❌ Error al agregar '$columna': " . $conexion->error . "<br>";
        }
    } else {
        echo "✓ Columna '$columna' ya existe<br>";
    }
}

echo "<hr>";
echo "<h3>¡Base de datos reparada!</h3>";
echo "<a href='index.php' class='btn btn-success'>Ir a la tienda</a> ";
echo "<a href='carrito.php' class='btn btn-primary'>Ir al carrito</a>";
?>
