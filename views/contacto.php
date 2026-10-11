<?php
$pageTitle = "City Farmac - Contáctenos";
?>

<div class="contact-container">
    <div class="contact-header">
        <h1>Contáctenos</h1>
        <p style="color: var(--text-muted);">Dejanos tu consulta o inquietud y nuestro equipo se pondrá en contacto a la brevedad.</p>
    </div>

    <!-- Incluimos el componente de alerta por si viene de una redirección con mensaje -->
    <?php include __DIR__ . '/../includes/alerts.php'; ?>

    <!-- Probador simulado de Alertas -->
    <div style="background: var(--bg-light); padding: 0.75rem; border-radius: 6px; font-size: 0.8rem; margin-bottom: 1.5rem;">
        <strong>Modo Pruebas de Avisos:</strong>
        <a href="<?= BASE_URL ?>index.php?page=contacto&status=success&msg=Su+mensaje+fue+enviado+con+éxito." style="color: var(--primary);">Simular Alerta Éxito</a> |
        <a href="<?= BASE_URL ?>index.php?page=contacto&status=error&msg=Hubo+un+error+al+procesar+el+formulario." style="color: #842029;">Simular Alerta Error</a>
    </div>

    <form action="#" method="POST" class="contact-form" onsubmit="event.preventDefault(); alert('¡Mensaje enviado con éxito! Nos comunicaremos a la brevedad.'); this.reset();">
        <div class="form-row">
            <div class="form-group">
                <label for="contacto-nombre">Nombre <span style="color: red;">*</span></label>
                <input
                    type="text"
                    id="contacto-nombre"
                    name="nombre"
                    class="form-control"
                    placeholder="Tu nombre"
                    required>
            </div>

            <div class="form-group">
                <label for="contacto-apellido">Apellido <span style="color: red;">*</span></label>
                <input
                    type="text"
                    id="contacto-apellido"
                    name="apellido"
                    class="form-control"
                    placeholder="Tu apellido"
                    required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contacto-email">Correo Electrónico <span style="color: red;">*</span></label>
                <input
                    type="email"
                    id="contacto-email"
                    name="email"
                    class="form-control"
                    placeholder="nombre@ejemplo.com"
                    required>
            </div>

            <div class="form-group">
                <label for="contacto-telefono">Teléfono <span style="color: red;">*</span></label>
                <input
                    type="tel"
                    id="contacto-telefono"
                    name="telefono"
                    class="form-control"
                    placeholder="11 1234 5678"
                    pattern="[0-9\s\-\+]{8,15}"
                    title="Ingresá un número de teléfono válido (mínimo 8 dígitos)"
                    required>
            </div>
        </div>

        <div class="form-group">
            <label for="contacto-area">Área de la Empresa <span style="color: red;">*</span></label>
            <select id="contacto-area" name="area" class="form-control" required>
                <option value="">-- Seleccioná un área --</option>
                <option value="Atención al Cliente">Atención al Cliente</option>
                <option value="Ventas y Pedidos">Ventas y Pedidos</option>
                <option value="Perfumería y Cosmética">Perfumería y Cosmética</option>
                <option value="Farmacia y Obras Sociales">Farmacia y Obras Sociales</option>
                <option value="Recursos Humanos">Recursos Humanos</option>
            </select>
        </div>

        <div class="form-group">
            <label for="contacto-comentario">Comentario <span style="color: red;">*</span></label>
            <textarea
                id="contacto-comentario"
                name="comentario"
                class="form-control"
                rows="5"
                placeholder="Escribí tu consulta aquí..."
                required></textarea>
        </div>

        <button type="submit" class="btn-submit" style="width: 100%;">Enviar Mensaje</button>
    </form>
</div>