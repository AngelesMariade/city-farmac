<?php
require_once __DIR__ . '/../../controllers/usuario_controller.php';
$usuarioController = new UsuarioController($modelUsuario, $modelPerfil);

$mensajeSuccess = null;
$mensajeError   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'actualizar_usuario') {
    $res = $usuarioController->actualizar();
    if ($res['ok']) {
        $mensajeSuccess = $res['mensaje'];
    } else {
        $mensajeError = $res['error'];
    }
}

$datos = $usuarioController->index();
$usuarios = $datos['usuarios'];
$perfiles = $datos['perfiles'];
$baseUrlEscaped = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<div class="admin-content">
    <h2>Gestión de Usuarios</h2>
    <p>Asigná perfiles y activá o desactivá cuentas de usuario.</p>

    <?php if ($mensajeSuccess): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensajeSuccess, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($mensajeError): ?>
        <div class="alert alert-error"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Perfil Asignado</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u):
                    $formId = 'form-usuario-' . (int) $u['id'];
                ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <select name="perfil_id" form="<?= $formId ?>">
                                <option value="">-- Sin Perfil --</option>
                                <?php foreach ($perfiles as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>" <?= (int) ($u['perfil_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <label>
                                <input type="checkbox" name="activo" value="1" form="<?= $formId ?>" <?= (int) $u['activo'] === 1 ? 'checked' : '' ?>>
                                Activo
                            </label>
                        </td>
                        <td>
                            <form id="<?= $formId ?>" method="POST" action="<?= $baseUrlEscaped ?>index.php?page=admin-usuarios">
                                <?= csrfInput() ?>
                                <input type="hidden" name="accion" value="actualizar_usuario">
                                <input type="hidden" name="usuario_id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>