<?php
if (!isset($authController)) {
    require_once __DIR__ . '/../../controllers/auth_controller.php';
    $authController = new AuthController($modelUsuario, $modelPerfil);
}

$errores = [];
$mensajeExito = null;
$old = ['nombre' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $authController->procesarRegistro();
    if (!empty($resultado['ok'])) {
        $mensajeExito = $resultado['mensaje'] ?? 'Registro exitoso.';
        $old = ['nombre' => '', 'email' => ''];
    } else {
        $errores = $resultado['errores'] ?? [];
        $old = $resultado['old'] ?? $old;
    }
}

$baseUrlEscaped = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - City Farmac</title>
    <link rel="stylesheet" href="<?= $baseUrlEscaped ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= $baseUrlEscaped ?>assets/css/admin.css">
</head>

<body class="admin-auth-page">
    <main class="auth-container">
        <div class="auth-card">
            <h1 class="auth-title">Crear Cuenta — City Farmac</h1>
            <p class="auth-subtitle">Completá tus datos para solicitar acceso al panel.</p>

            <?php if ($mensajeExito !== null): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?>
                </div>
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

            <form method="POST" action="<?= $baseUrlEscaped ?>index.php?page=admin-registro">
                <?= csrfInput() ?>

                <div class="form-group">
                    <label for="nombre">Nombre completo</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control"
                        value="<?= htmlspecialchars($old['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                        autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña (mínimo 6 caracteres)</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required
                        minlength="6"
                        autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmar contraseña</label>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        class="form-control"
                        required
                        minlength="6"
                        autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">Registrarse</button>
            </form>

            <p class="auth-links">
                ¿Ya tenés cuenta?
                <a href="<?= $baseUrlEscaped ?>index.php?page=admin-login">Iniciar sesión</a>
            </p>
        </div>
    </main>
</body>

</html>