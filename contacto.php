<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/conexion.php';
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5"><i class="fas fa-envelope"></i> Contacto</h1>
        <div class="divider" style="width: 80px; height: 3px; background: var(--color-dorado); margin: 20px auto;">
        </div>
        <p class="lead">¿Tienes preguntas? Contáctanos y te atenderemos rápidamente</p>
    </div>

    <div class="row">
        <!-- Formulario de contacto -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5><i class="fas fa-paper-plane"></i> Envíanos un mensaje</h5>
                    <hr>

                    <?php if (isset($_GET['enviado'])): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> ¡Mensaje enviado exitosamente! Te responderemos pronto.
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="contacto.php">
                        <div class="mb-3">
                            <label>Nombre completo *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Correo electrónico *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Teléfono</label>
                            <input type="tel" name="telefono" class="form-control" placeholder="8888-1234">
                        </div>
                        <div class="mb-3">
                            <label>Asunto *</label>
                            <select name="asunto" class="form-control" required>
                                <option value="">Selecciona un asunto</option>
                                <option value="pedido">Consulta sobre mi pedido</option>
                                <option value="producto">Pregunta sobre productos</option>
                                <option value="delivery">Problema con delivery</option>
                                <option value="sugerencia">Sugerencia o queja</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Mensaje *</label>
                            <textarea name="mensaje" class="form-control" rows="5" required></textarea>
                        </div>
                        <button type="submit" name="enviar" class="btn btn-classic w-100">
                            <i class="fas fa-paper-plane"></i> Enviar mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Información de contacto -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5><i class="fas fa-map-marker-alt"></i> Visítanos</h5>
                    <hr>
                    <p><strong>📍 Dirección:</strong><br>
                        Plaza El Sol, de la Rotonda Rubén Darío 2 cuadras al sur<br>
                        Managua, Nicaragua</p>

                    <p><strong>📞 Teléfonos:</strong><br>
                        <i class="fas fa-phone-alt"></i> (+505) 2255-1234<br>
                        <i class="fab fa-whatsapp"></i> (+505) 8888-1234
                    </p>

                    <p><strong>⏰ Horario de atención:</strong><br>
                        Lunes a Domingo: 8:00 AM - 8:00 PM</p>

                    <p><strong>📧 Correo electrónico:</strong><br>
                        <i class="fas fa-envelope"></i> hola@bunuelosdoñaelena.com.ni
                    </p>
                </div>
            </div>

            <!-- Mapa (simulado) -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5><i class="fas fa-map"></i> Ubicación</h5>
                    <hr>
                    <div class="text-center" style="background: #f0f0f0; border-radius: 10px; padding: 20px;">
                        <i class="fas fa-map-marked-alt" style="font-size: 3rem; color: var(--color-dorado);"></i>
                        <p class="mt-2"><strong>Managua, Nicaragua</strong></p>
                        <p class="text-muted small">Plaza El Sol, de la Rotonda Rubén Darío 2 cuadras al sur</p>
                        <a href="https://www.google.com/maps?q=12.130124438739811, -86.26365271879035" target="_blank"
                            class="btn btn-sm btn-outline-classic">
                            <i class="fas fa-directions"></i> Ver en Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <!-- Redes Sociales -->
            <div class="card shadow-sm mt-4">
                <div class="card-body text-center">
                    <h5>Síguenos en redes sociales</h5>
                    <div class="social-icons mt-3">
                        <a href="#" class="btn btn-outline-danger mx-1"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="btn btn-outline-danger mx-1"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-success mx-1"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="btn btn-outline-danger mx-1"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>