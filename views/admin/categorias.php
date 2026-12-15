<?php

/** @var Categoria $modelCategoria */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Gestión de Categorías - Admin';

$old = $_SESSION['old_categoria'] ?? null;
if ($old !== null) {
    unset($_SESSION['old_categoria']);
}

$editarId = isset($_GET['editar']) ? (int) $_GET['editar'] : (int) ($old['id'] ?? 0);
$padreFiltro = (isset($_GET['padre']) && $_GET['padre'] !== '') ? (int) $_GET['padre'] : null;

$todasCategorias = $modelCategoria->getAllAdmin();
$categoriaEditar = null;

if ($editarId > 0) {
    foreach ($todasCategorias as $item) {
        if ((int) $item['id'] === $editarId) {
            $categoriaEditar = $item;
            break;
        }
    }
}

$tieneSubcategorias = false;
if ($editarId > 0) {
    foreach ($todasCategorias as $item) {
        if ((int) ($item['categoria_padre_id'] ?? 0) === $editarId) {
            $tieneSubcategorias = true;
            break;
        }
    }
}

// Prioridad: datos conservados tras error de validación > datos de edición desde BD > vacío
$nombreForm = $old['nombre'] ?? ($categoriaEditar['nombre'] ?? '');
$padreIdForm = array_key_exists('categoria_padre_id', (array) $old)
    ? ($old['categoria_padre_id'] !== null ? (int) $old['categoria_padre_id'] : 0)
    : (int) ($categoriaEditar['categoria_padre_id'] ?? 0);

// Categorías principales disponibles como padre
$categoriasPadre = array_filter($todasCategorias, function ($item) use ($editarId, $tieneSubcategorias) {
    if ($tieneSubcategorias) {
        return false;
    }
    $esPrincipal = empty($item['categoria_padre_id']);
    $noEsLaMisma = ($editarId <= 0) || ((int) $item['id'] !== $editarId);
    return $esPrincipal && $noEsLaMisma;
});

// Por defecto: categorías principales. Con ?padre=ID: subcategorías de ese padre.
$categoriaPadreSeleccionada = null;
if ($padreFiltro !== null) {
    foreach ($todasCategorias as $item) {
        if ((int) $item['id'] === $padreFiltro) {
            $categoriaPadreSeleccionada = $item;
            break;
        }
    }
    $categoriasListado = array_filter($todasCategorias, function ($item) use ($padreFiltro) {
        return (int) ($item['categoria_padre_id'] ?? 0) === $padreFiltro;
    });
} else {
    $categoriasListado = array_filter($todasCategorias, function ($item) {
        return empty($item['categoria_padre_id']);
    });
}

$baseUrlEsc = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>
        📁 Gestión de Categorías
        <?php if ($categoriaPadreSeleccionada): ?>
            <span style="font-size: 1rem; font-weight: normal; color: #64748b;">
                — Subcategorías de <?= htmlspecialchars($categoriaPadreSeleccionada['nombre'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        <?php endif; ?>
    </h1>
    <?php if ($padreFiltro !== null): ?>
        <a href="<?= $baseUrlEsc ?>index.php?page=admin-categorias" class="btn-sm btn-view">← Volver a Principales</a>
    <?php endif; ?>
</div>

<div class="catalog-layout" style="grid-template-columns: 320px 1fr; margin: 0;">
    <!-- Formulario Nueva / Editar Categoría -->
    <div class="form-card" style="margin: 0; padding: 1.5rem;">
        <h3><?= $editarId > 0 ? 'Editar Categoría #' . $editarId : 'Nueva Categoría' ?></h3>
        <br>
        <form action="<?= $baseUrlEsc ?>actions/admin_actions.php?action=guardar_categoria" method="POST">
            <?= csrfInput() ?>
            <?php if ($editarId > 0): ?>
                <input type="hidden" name="id" value="<?= $editarId ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="cat-nombre">Nombre de Categoría <span style="color: red;">*</span></label>
                <input
                    type="text"
                    id="cat-nombre"
                    name="nombre"
                    class="form-control"
                    required
                    placeholder="Ej: Maquillaje"
                    value="<?= htmlspecialchars($nombreForm, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="cat-padre">Categoría Padre (Opcional)</label>
                <select id="cat-padre" name="categoria_padre_id" class="form-control">
                    <option value="">-- Ninguna (Categoría Principal) --</option>
                    <?php foreach ($categoriasPadre as $cp): ?>
                        <option value="<?= (int) $cp['id'] ?>" <?= ($padreIdForm === (int) $cp['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cp['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">
                <?= $editarId > 0 ? 'Actualizar Categoría' : 'Guardar Categoría' ?>
            </button>

            <?php if ($editarId > 0): ?>
                <div style="margin-top: 0.75rem; text-align: center;">
                    <a href="<?= $baseUrlEsc ?>index.php?page=admin-categorias<?= $padreFiltro !== null ? '&padre=' . $padreFiltro : '' ?>" style="font-size: 0.9rem;">
                        Cancelar edición
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla de Categorías -->
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría Padre</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categoriasListado)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            <?= $padreFiltro !== null ? 'Esta categoría no tiene subcategorías.' : 'No hay categorías principales registradas.' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categoriasListado as $cat): ?>
                        <?php
                        $esSubcategoria = !empty($cat['categoria_padre_id']);
                        $nombrePadre = $cat['padre_nombre'] ?? null;
                        $activo = !empty($cat['activo']);
                        ?>
                        <tr>
                            <td>#<?= (int) $cat['id'] ?></td>
                            <td><strong><?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td>
                                <?= $nombrePadre
                                    ? htmlspecialchars($nombrePadre, ENT_QUOTES, 'UTF-8')
                                    : '<span style="color: #94a3b8;">— Principal —</span>' ?>
                            </td>
                            <td>
                                <span class="badge <?= $activo ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $activo ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a
                                    href="<?= $baseUrlEsc ?>index.php?page=admin-categorias&editar=<?= (int) $cat['id'] ?><?= $padreFiltro !== null ? '&padre=' . $padreFiltro : '' ?>"
                                    class="btn-sm btn-edit">
                                    Modificar
                                </a>
                                <form action="<?= $baseUrlEsc ?>actions/admin_actions.php?action=toggle_categoria" method="POST" style="display: inline;">
                                    <?= csrfInput() ?>
                                    <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                                    <button type="submit" class="btn-sm btn-toggle">
                                        <?= $activo ? 'Inactivar' : 'Activar' ?>
                                    </button>
                                </form>
                                <?php if (!$esSubcategoria): ?>
                                    <a
                                        href="<?= $baseUrlEsc ?>index.php?page=admin-categorias&padre=<?= (int) $cat['id'] ?>"
                                        class="btn-sm btn-view">
                                        Ver Subcategorías
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>