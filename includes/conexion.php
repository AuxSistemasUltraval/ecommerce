<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'tienda_bunuelos';

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar charset y zona horaria de Nicaragua
$conexion->set_charset("utf8");
$conexion->query("SET time_zone = '-06:00'"); // Zona horaria de Nicaragua

// Función para formatear precios en Córdobas
function formatMoney($amount) {
    return 'C$ ' . number_format($amount, 0, '.', ',');
}
?>