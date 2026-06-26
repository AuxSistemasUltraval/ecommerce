<?php
include 'includes/auth.php';
requiereLogin();
include 'includes/conexion.php';
include 'includes/header.php';
?>

<div class="container">
    <h1 class="mb-4"><i class="fas fa-history"></i> Historial de Pedidos</h1>
    
    <?php
    $pedidos = $conexion->query("
        SELECT * FROM pedidos 
        WHERE usuario_id = {$_SESSION['usuario_id']} 
        ORDER BY fecha DESC
    ");
    
    if($pedidos->num_rows > 0):
    ?>
    <div class="table-responsive">
        <table class="table table-classic">
            <thead>
                <tr>
                    <th>Pedido #</th>
                    <th>Fecha</th>
                    <th>Dirección</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Tiempo estimado</th>
                 </tr>
            </thead>
            <tbody>
                <?php while($p = $pedidos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($p['fecha'])); ?></td>
                    <td><?php echo $p['barrio'] . ' - ' . $p['direccion']; ?></td>
                    <td><?php echo formatMoney($p['total']); ?></td>
                    <td>
                        <?php
                        $estado_texto = [
                            'pendiente' => '⏳ Pendiente',
                            'confirmado' => '✅ Confirmado',
                            'en_preparacion' => '🍳 En preparación',
                            'enviado' => '🚚 Enviado',
                            'entregado' => '📦 Entregado',
                            'cancelado' => '❌ Cancelado'
                        ];
                        echo $estado_texto[$p['estado']] ?? $p['estado'];
                        ?>
                    </td>
                    <td>
                        <?php
                        $tiempos = [
                            'pendiente' => '30-45 min',
                            'confirmado' => '30-45 min',
                            'en_preparacion' => '20-30 min',
                            'enviado' => '10-20 min',
                            'entregado' => 'Entregado',
                            'cancelado' => 'Cancelado'
                        ];
                        echo $tiempos[$p['estado']] ?? 'En proceso';
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
         </table>
    </div>
    <?php else: ?>
    <div class="alert alert-info text-center">
        <p>No tienes pedidos registrados.</p>
        <a href="productos.php" class="btn btn-classic">Hacer mi primer pedido</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>