<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'] ?? 'N/A';
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];
    
    // Aquí se puede guardar en base de datos o enviar email
    // Por ahora solo redirigimos con mensaje de éxito
    
    // Guardar en sesión para mostrar mensaje
    $_SESSION['contacto_enviado'] = true;
    
    // Redirigir a contacto.php con parámetro de éxito
    header("Location: contacto.php?enviado=1");
    exit();
} else {
    header("Location: contacto.php");
    exit();
}
?>