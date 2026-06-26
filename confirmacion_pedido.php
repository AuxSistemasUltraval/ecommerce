<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/auth.php';
requiereLogin();
include 'includes/conexion.php';

$pedido_id = $_GET['id'];
$pedido = $conexion->query("
    SELECT p.*, u.nombre as usuario_nombre, u.telefono as usuario_telefono
    FROM pedidos p 
    JOIN usuarios u ON p.usuario_id = u.id 
    WHERE p.id = $pedido_id AND p.usuario_id = {$_SESSION['usuario_id']}
")->fetch_assoc();

if(!$pedido) {
    header("Location: mi_cuenta.php");
    exit();
}

// Calcular tiempo estimado
$tiempo_estimado = "30-45 minutos";
if($pedido['barrio'] == 'Ciudad Sandino') {
    $tiempo_estimado = "60-75 minutos";
} elseif($pedido['barrio'] == 'Carretera Norte') {
    $tiempo_estimado = "45-60 minutos";
}

// Guardar mensaje simulado
$_SESSION['sms_enviado'] = [
    'numero' => $pedido['usuario_telefono'],
    'nombre' => $pedido['usuario_nombre'],
    'pedido_id' => $pedido['id'],
    'total' => $pedido['total'],
    'barrio' => $pedido['barrio'],
    'direccion' => $pedido['direccion'],
    'tiempo' => $tiempo_estimado
];

include 'includes/header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="alert alert-success text-center p-5" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border-radius: 20px;">
                <i class="fas fa-check-circle" style="font-size: 5rem; color: #28a745;"></i>
                <h2 class="mt-3">¡Pago Procesado Exitosamente!</h2>
                <p class="lead">Gracias por tu compra, <strong><?php echo $pedido['usuario_nombre']; ?></strong>.</p>
                
                <div class="card mt-4" style="max-width: 500px; margin: 0 auto; border-radius: 15px;">
                    <div class="card-body">
                        <h5 class="text-center">📋 Detalle del pedido</h5>
                        <hr>
                        <p><strong>📦 Número de pedido:</strong> #<?php echo $pedido['id']; ?></p>
                        <p><strong>💰 Total pagado:</strong> <?php echo formatMoney($pedido['total']); ?></p>
                        <p><strong>💳 Método de pago:</strong> Tarjeta de crédito</p>
                        <p><strong>✅ Estado:</strong> <span class="badge bg-success">Confirmado</span></p>
                        <hr>
                        <p><i class="fas fa-map-marker-alt text-danger"></i> <strong>Dirección de entrega:</strong><br>
                        <?php echo $pedido['barrio'] . ', ' . $pedido['direccion']; ?></p>
                        <p><i class="fas fa-clock text-primary"></i> <strong>Tiempo estimado de entrega:</strong><br>
                        <span class="h5"><?php echo $tiempo_estimado; ?></span></p>
                    </div>
                </div>
                
                <!-- NOTIFICACIÓN DE SMS SIMULADO -->
                <div id="smsNotification" class="mt-4" style="display: none;">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-envelope"></i> Mensaje de Texto Enviado
                        </div>
                        <div class="card-body text-start">
                            <div class="alert alert-info">
                                <i class="fas fa-mobile-alt"></i> 
                                <strong>Mensaje enviado al número:</strong> 
                                <?php echo $pedido['usuario_telefono']; ?>
                            </div>
                            <div class="message-bubble" style="background: #e5e5ea; padding: 15px; border-radius: 15px; margin: 10px 0;">
                                <strong>📱 Mensaje de Buñuelos Doña Elena:</strong><br><br>
                                Hola <strong><?php echo $pedido['usuario_nombre']; ?></strong>,<br><br>
                                ✅ Tu pedido <strong>#<?php echo $pedido['id']; ?></strong> ha sido confirmado.<br>
                                🚚 Tu envío se está realizando.<br>
                                ⏰ En breve el pedido llegará a tu dirección.<br><br>
                                📍 <strong>Dirección de entrega:</strong> <?php echo $pedido['barrio'] . ', ' . $pedido['direccion']; ?><br>
                                ⏱️ <strong>Tiempo estimado:</strong> <?php echo $tiempo_estimado; ?><br><br>
                                ¡Gracias por preferir Buñuelos Doña Elena! 🍩
                            </div>
                            <div class="text-center mt-2">
                                <i class="fas fa-check-circle text-success"></i> Mensaje enviado automáticamente
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="mi_cuenta.php" class="btn btn-classic">
                        <i class="fas fa-user"></i> Ver mis pedidos
                    </a>
                    <a href="productos.php" class="btn btn-outline-classic">
                        <i class="fas fa-shopping-bag"></i> Seguir comprando
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Mostrar la notificación del SMS después de 2 segundos (simulando envío)
setTimeout(function() {
    var smsDiv = document.getElementById('smsNotification');
    smsDiv.style.display = 'block';
    
    // Reproducir sonido de mensaje
    try {
        var audio = new Audio('https://www.soundjay.com/misc/sounds/notification-01.mp3');
        audio.play();
    } catch(e) {
        console.log('Sonido no disponible');
    }
    
    // Scroll suave al mensaje
    smsDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
}, 2000);
</script>

<style>
.message-bubble {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<?php include 'includes/footer.php'; ?>