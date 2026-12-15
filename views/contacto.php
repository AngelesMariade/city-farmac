<?php
require_once __DIR__ . '/../services/mail_service.php';
require_once __DIR__ . '/../services/contacto_service.php';

$pageTitle = 'City Farmac - Contáctenos';

$mailService = new MailService(MAIL_CONFIG);
$contactoService = new ContactoService($mailService);
$areas = $contactoService->obtenerAreas();

$errores = [];
$mensajeExito = null;
$old = [
    'nombre'     => '',
    'apellido'   => '',
    'email'      => '',
    'telefono'   => '',
    'area'       => '',
    'comentario' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
        $errores[] = 'El token de seguridad expiró o es inválido. Recargá la página e intentá de nuevo.';
        $old = [
            'nombre'     => trim((string) ($_POST['nombre'] ?? '')),
            'apellido'   => trim((string) ($_POST['apellido'] ?? '')),
            'email'      => trim((string) ($_POST['email'] ?? '')),
            'telefono'   => trim((string) ($_POST['telefono'] ?? '')),
            'area'       => trim((string) ($_POST['area'] ?? '')),
            'comentario' => trim((string) ($_POST['comentario'] ?? '')),
        ];
    } else {
        $resultado = $contactoService->procesarEnvio($_POST);
        if (!empty($resultado['ok'])) {
            $mensajeExito = $resultado['mensaje'];
        } else {
            $errores = $resultado['errores'] ?? [];
            $old = $resultado['old'] ?? $old;
        }
    }
}
?>

<div class="contact-container">
    <div class="contact-header">
        <h1>Contáctenos</h1>
        <p style="color: var(--text-muted);">Dejanos tu consulta o inquietud y nuestro equipo se pondrá en contacto a la brevedad.</p>
    </div>

    <?php if ($mensajeExito !== null): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=contacto" class="contact-form">
        <?= csrfInput() ?>

        <div class="form-row">
            <div class="form-group">
                <label for="contacto-nombre">Nombre <span style="color: red;">*</span></label>
                <input
                    type="text"
                    id="contacto-nombre"
                    name="nombre"
                    class="form-control"
                    placeholder="Tu nombre"
                    value="<?= htmlspecialchars($old['nombre'], ENT_QUOTES, 'UTF-8') ?>"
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
                    value="<?= htmlspecialchars($old['apellido'], ENT_QUOTES, 'UTF-8') ?>"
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
                    value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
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
                    value="<?= htmlspecialchars($old['telefono'], ENT_QUOTES, 'UTF-8') ?>"
                    required>
            </div>
        </div>

        <div class="form-group">
            <label for="contacto-area">Área de la Empresa <span style="color: red;">*</span></label>
            <select id="contacto-area" name="area" class="form-control" required>
                <option value="">-- Seleccioná un área --</option>
                <?php foreach ($areas as $clave => $infoArea): ?>
                    <option value="<?= htmlspecialchars($clave, ENT_QUOTES, 'UTF-8') ?>" <?= $old['area'] === $clave ? 'selected' : '' ?>>
                        <?= htmlspecialchars($infoArea['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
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
                required><?= htmlspecialchars($old['comentario'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit" class="btn-submit" style="width: 100%;">Enviar Mensaje</button>
    </form>
</div>