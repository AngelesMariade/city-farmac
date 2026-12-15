<?php

/** @var Marca $modelMarca */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Gestión de Marcas - Admin';

$old = $_SESSION['old_marca'] ?? null;
if ($old !== null) {
    unset($_SESSION['old_marca']);
}

$editarId = isset($_GET['editar']) ? (int) $_GET['editar'] : (int) ($old['id'] ?? 0);
$marcaEditar = ($editarId > 0) ? $modelMarca->getById($editarId) : null;

// Prioridad: datos conservados tras error de validación > datos de edición desde BD > vacío
$nombreForm = $old['nombre'] ?? ($marcaEditar['nombre'] ?? '');

$marcas_admin = $modelMarca->getAllAdmin();
$baseUrlEsc = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>🏷️ Gestión de Marcas</h1>
</div>

<div class="catalog-layout" style="grid-template-columns: 320px 1fr; margin: 0;">
    <!-- Formulario Nueva / Editar Marca -->
    <div class="form-card" style="margin: 0; padding: 1.5rem;">
        <h3><?= $editarId > 0 ? 'Editar Marca #' . $editarId : 'Nueva Marca' ?></h3>
        <br>
        <form action="<?= $baseUrlEsc ?>actions/admin_actions.php?action=guardar_marca" method="POST">
            <?= csrfInput() ?>
            <?php if ($editarId > 0): ?>
                <input type="hidden" name="id" value="<?= $editarId ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="marca-nombre">Nombre de Marca <span style="color: red;">*</span></label>
                <input
                    type="text"
                    id="marca-nombre"
                    name="nombre"
                    class="form-control"
                    required
                    placeholder="Ej: Nivea"
                    value="<?= htmlspecialchars($nombreForm, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">
                <?= $editarId > 0 ? 'Actualizar Marca' : 'Guardar Marca' ?>
            </button>

            <?php if ($editarId > 0): ?>
                <div style="margin-top: 0.75rem; text-align: center;">
                    <a href="<?= $baseUrlEsc ?>index.php?page=admin-marcas" style="font-size: 0.9rem;">Cancelar edición</a>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla de Marcas -->
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de Marca</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($marcas_admin)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No hay marcas registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($marcas_admin as $m): ?>
                        <?php $activo = !empty($m['activo']); ?>
                        <tr>
                            <td>#<?= (int) $m['id'] ?></td>
                            <td><strong><?= htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td>
                                <span class="badge <?= $activo ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $activo ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a
                                    href="<?= $baseUrlEsc ?>index.php?page=admin-marcas&editar=<?= (int) $m['id'] ?>"
                                    class="btn-sm btn-edit">
                                    Modificar
                                </a>
                                <form action="<?= $baseUrlEsc ?>actions/admin_actions.php?action=toggle_marca" method="POST" style="display: inline;">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                    <button type="submit" class="btn-sm btn-toggle">
                                        <?= $activo ? 'Inactivar' : 'Activar' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>