<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/conexion.php';

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar_password'];
    $telefono = $_POST['telefono'];
    
    if ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden";
    } else {
        $check = $conexion->query("SELECT id FROM usuarios WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $error = "El correo ya está registrado";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, telefono) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nombre, $email, $hash, $telefono);
            
            if ($stmt->execute()) {
                $exito = "Registro exitoso. Ahora puedes iniciar sesión.";
            } else {
                $error = "Error al registrar";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Buñuelos Doña Elena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #5E3A1C 0%, #8B2C2C 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .registro-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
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
    <div class="registro-card">
        <div class="text-center mb-4">
            <i class="fas fa-cookie-bite" style="font-size: 3rem; color: #D4A373;"></i>
            <h2>Crear Cuenta</h2>
            <p>Buñuelos Doña Elena - Managua</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($exito): ?>
            <div class="alert alert-success"><?php echo $exito; ?></div>
            <a href="login.php" class="btn btn-classic w-100">Iniciar Sesión</a>
        <?php else: ?>
        
        <form method="POST">
            <div class="mb-3">
                <label>Nombre completo *</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Correo electrónico *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Teléfono / WhatsApp</label>
                <input type="tel" name="telefono" class="form-control" placeholder="8888-1234">
            </div>
            <div class="mb-3">
                <label>Contraseña *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Confirmar Contraseña *</label>
                <input type="password" name="confirmar_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-classic w-100">Registrarse</button>
        </form>
        
        <div class="text-center mt-3">
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            <a href="index.php" class="text-decoration-none">← Volver a la tienda</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>