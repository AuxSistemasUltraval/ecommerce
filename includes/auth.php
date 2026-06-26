<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuarioAutenticado() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

function requiereLogin() {
    if (!usuarioAutenticado()) {
        header("Location: login.php");
        exit();
    }
}

function obtenerUsuario($conexion) {
    if (usuarioAutenticado()) {
        $id = intval($_SESSION['usuario_id']);
        $result = $conexion->query("SELECT * FROM usuarios WHERE id = $id");
        if($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
    }
    return null;
}
?>