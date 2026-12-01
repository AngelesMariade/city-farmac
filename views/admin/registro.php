<?php require_once __DIR__ . '/../../config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - City Farmac Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body class="admin-body">
    <div class="auth-container">
        <div class="auth-card">
            <h1 class="auth-title">Crear Cuenta</h1>
            <p class="auth-subtitle">Registro de nuevo usuario para el panel</p>

            <form action="#" method="POST" onsubmit="event.preventDefault(); window.location.href='<?= BASE_URL ?>index.php?page=admin-login';">
                <div class="form-group">
                    <label for="reg-nombre">Nombre Completo</label>
                    <input type="text" id="reg-nombre" name="nombre" class="form-control" placeholder="Juan Pérez" required>
                </div>

                <div class="form-group">
                    <label for="reg-email">Correo Electrónico</label>
                    <input type="email" id="reg-email" name="email" class="form-control" placeholder="usuario@cityfarmac.com" required>
                </div>

                <div class="form-group">
                    <label for="reg-password">Contraseña</label>
                    <input type="password" id="reg-password" name="password" class="form-control" placeholder="••••••••" minlength="6" required>
                </div>

                <div class="form-group">
                    <label for="reg-confirm">Confirmar Contraseña</label>
                    <input type="password" id="reg-confirm" name="confirm_password" class="form-control" placeholder="••••••••" minlength="6" required>
                </div>

                <button type="submit" class="btn-submit" style="width: 100%; margin-top: 1rem;">Registrarme</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                ¿Ya tenés cuenta? <a href="<?= BASE_URL ?>index.php?page=admin-login" style="color: var(--admin-primary); font-weight: 600;">Iniciar Sesión</a>
            </p>
        </div>
    </div>
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>

</html>