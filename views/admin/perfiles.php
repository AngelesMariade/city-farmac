<?php
require_once __DIR__ . '/../../controllers/perfil_controller.php';
$perfilController = new PerfilController($modelPerfil);

$mensajeSuccess = null;
$mensajeError   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'guardar_permisos') {
    $res = $perfilController->actualizarPermisos();
    if ($res['ok']) {
        $mensajeSuccess = $res['mensaje'];
    } else {
        $mensajeError = $res['error'];
    }
}

$datos = $perfilController->index();
$perfiles  = $datos['perfiles'];
$secciones = $datos['secciones'];
$matriz    = $datos['matriz'];
?>

<div class="admin-content">
    <h2>Gestión de Perfiles y Permisos</h2>
    <p>Configurá las secciones permitidas para cada perfil del sistema.</p>

    <?php if ($mensajeSuccess): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensajeSuccess, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($mensajeError): ?>
        <div class="alert alert-error"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php foreach ($perfiles as $p): ?>
        <div class="card-perfil mb-4">
            <h3>Perfil: <?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($p['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

            <form method="POST" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin-perfiles">
                <?= csrfInput() ?>
                <input type="hidden" name="accion" value="guardar_permisos">
                <input type="hidden" name="perfil_id" value="<?= (int) $p['id'] ?>">

                <div class="permisos-grid">
                    <?php
                    $seccionesDelPerfil = $matriz[$p['id']] ?? [];
                    foreach ($secciones as $sec):
                        $checked = in_array((int) $sec['id'], $seccionesDelPerfil, true) ? 'checked' : '';
                    ?>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="secciones[]" value="<?= (int) $sec['id'] ?>" <?= $checked ?>>
                            <strong><?= htmlspecialchars($sec['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <small>(<code><?= htmlspecialchars($sec['clave'], ENT_QUOTES, 'UTF-8') ?></code>)</small>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn btn-primary mt-2">Guardar Permisos de <?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </div>
        <hr>
    <?php endforeach; ?>
</div>