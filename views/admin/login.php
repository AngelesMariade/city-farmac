<?php require_once __DIR__ . '/../../config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - City Farmac Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body class="admin-body">
    <div class="auth-container">
        <div class="auth-card">
            <h1 class="auth-title">City Farmac</h1>
            <p class="auth-subtitle">Ingresá a tu cuenta de administración</p>

            <form action="#" method="POST" onsubmit="event.preventDefault(); window.location.href='<?= BASE_URL ?>index.php?page=admin-dashboard';">
                <div class="form-group">
                    <label for="login-email">Correo Electrónico</label>
                    <input type="email" id="login-email" name="email" class="form-control" placeholder="admin@cityfarmac.com" required>
                </div>

                <div class="form-group">
                    <label for="login-password">Contraseña</label>
                    <input type="password" id="login-password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-submit" style="width: 100%; margin-top: 1rem;">Iniciar Sesión</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                ¿No tenés cuenta? <a href="<?= BASE_URL ?>index.php?page=admin-registro" style="color: var(--admin-primary); font-weight: 600;">Registrarse</a>
            </p>
            <p style="text-align: center; margin-top: 0.5rem; font-size: 0.85rem;">
                <a href="<?= BASE_URL ?>index.php?page=home" style="color: var(--text-muted);">← Volver al sitio público</a>
            </p>
        </div>
    </div>
</body>

</html>