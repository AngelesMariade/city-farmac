<?php
if (!isset($authController)) {
    require_once __DIR__ . '/../../controllers/auth_controller.php';
    $authController = new AuthController($modelUsuario, $modelPerfil);
}

$errores = [];
$old = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $authController->procesarLogin();
    if (!empty($resultado['ok']) && !empty($resultado['redirect'])) {
        header('Location: ' . $resultado['redirect']);
        exit;
    }
    $errores = $resultado['errores'] ?? [];
    $old = $resultado['old'] ?? ['email' => ''];
}

$baseUrlEscaped = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - City Farmac</title>
    <link rel="stylesheet" href="<?= $baseUrlEscaped ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= $baseUrlEscaped ?>assets/css/admin.css">
</head>

<body class="admin-auth-page">
    <main class="auth-container">
        <div class="auth-card">
            <h1 class="auth-title">Panel Administrativo — City Farmac</h1>
            <p class="auth-subtitle">Iniciá sesión con tu cuenta habilitada.</p>

            <?php if (!empty($_GET['registered'])): ?>
                <div class="alert alert-success">
                    Cuenta creada correctamente. Un administrador debe asignarte un perfil antes de acceder.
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

            <form method="POST" action="<?= $baseUrlEscaped ?>index.php?page=admin-login">
                <?= csrfInput() ?>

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
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required
                        autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-submit">Ingresar</button>
            </form>

            <p class="auth-links">
                ¿No tenés cuenta?
                <a href="<?= $baseUrlEscaped ?>index.php?page=admin-registro">Registrarme</a>
                |
                <a href="<?= $baseUrlEscaped ?>index.php?page=home">Volver al sitio</a>
            </p>
        </div>
    </main>
</body>

</html>