<?php

/** @var Producto $modelProducto */
/** @var Categoria $modelCategoria */
/** @var Marca $modelMarca */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$old = $_SESSION['old_producto'] ?? null;
if ($old !== null) {
    unset($_SESSION['old_producto']);
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($old['id'] ?? 0);
$producto = ($id > 0) ? $modelProducto->getByIdAdmin($id) : null;

$esEdicion = !empty($producto) || $id > 0;
$pageTitle = $esEdicion ? 'Editar Producto - Admin' : 'Nuevo Producto - Admin';

$categorias = $modelCategoria->getAllAdmin();
$marcas = $modelMarca->getAllAdmin();

$mapaCategorias = [];
foreach ($categorias as $c) {
    $mapaCategorias[(int) $c['id']] = $c;
}

$nombre = $old['nombre'] ?? ($producto['nombre'] ?? '');
$modelo = $old['modelo'] ?? ($producto['modelo'] ?? '');
$precio = $old['precio'] ?? ($producto['precio'] ?? '');
$categoriaId = isset($old['categoria_id']) ? (int) $old['categoria_id'] : (int) ($producto['categoria_id'] ?? 0);
$marcaId = isset($old['marca_id']) ? (int) $old['marca_id'] : (int) ($producto['marca_id'] ?? 0);
$imagenActual = $producto['imagen'] ?? 'default.jpg';
$descripcion = $old['descripcion'] ?? ($producto['descripcion'] ?? '');
$destacado = isset($old['destacado']) ? (int) $old['destacado'] : (!empty($producto['destacado']) ? 1 : 0);

$baseUrlEsc = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<div class="admin-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1><?= $esEdicion ? '✏️ Editar Producto #' . $id : '➕ Nuevo Producto' ?></h1>
        <a href="<?= $baseUrlEsc ?>index.php?page=admin-productos" class="btn-sm btn-view">Volver al listado</a>
    </div>

    <form
        action="<?= $baseUrlEsc ?>actions/admin_actions.php?action=guardar_producto"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form">
        <?= csrfInput() ?>
        <?php if ($id > 0): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>
        <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($imagenActual, ENT_QUOTES, 'UTF-8') ?>">

        <div class="form-group">
            <label for="nombre">Nombre del producto *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="modelo">Modelo / Presentación *</label>
            <input type="text" id="modelo" name="modelo" class="form-control" value="<?= htmlspecialchars($modelo, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="precio">Precio *</label>
            <input type="number" step="0.01" min="0.01" id="precio" name="precio" class="form-control" value="<?= htmlspecialchars((string) $precio, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="categoria_id">Categoría / Subcategoría *</label>
            <select id="categoria_id" name="categoria_id" class="form-control" required>
                <option value="">Seleccioná una categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <?php
                    $catIdItem = (int) $cat['id'];
                    $padreIdItem = !empty($cat['categoria_padre_id']) ? (int) $cat['categoria_padre_id'] : null;
                    $labelCat = ($padreIdItem && isset($mapaCategorias[$padreIdItem]))
                        ? $mapaCategorias[$padreIdItem]['nombre'] . ' > ' . $cat['nombre']
                        : $cat['nombre'];
                    ?>
                    <option value="<?= $catIdItem ?>" <?= ($categoriaId === $catIdItem) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($labelCat, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="marca_id">Marca *</label>
            <select id="marca_id" name="marca_id" class="form-control" required>
                <option value="">Seleccioná una marca</option>
                <?php foreach ($marcas as $m): ?>
                    <?php $marcaIdItem = (int) $m['id']; ?>
                    <option value="<?= $marcaIdItem ?>" <?= ($marcaId === $marcaIdItem) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="imagen">Imagen del producto (JPG, JPEG, PNG o WEBP — máx. 2MB)</label>
            <input type="file" id="imagen" name="imagen" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <?php if ($esEdicion && !empty($imagenActual)): ?>
                <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 0.75rem;">
                    <img
                        src="<?= $baseUrlEsc ?>assets/img/<?= htmlspecialchars($imagenActual, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"
                        style="width: 64px; height: 64px; object-fit: cover; border-radius: 6px;"
                        onerror="this.onerror=null;this.src='<?= $baseUrlEsc ?>assets/img/default.jpg';">
                    <span style="font-size: 0.85rem; color: #64748b;">
                        Imagen actual: <?= htmlspecialchars($imagenActual, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción *</label>
            <textarea id="descripcion" name="descripcion" rows="4" class="form-control" required><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="destacado" value="1" <?= $destacado ? 'checked' : '' ?>>
                Marcar como producto destacado
            </label>
        </div>

        <button type="submit" class="btn-submit">
            <?= $esEdicion ? 'Guardar cambios' : 'Crear producto' ?>
        </button>
    </form>
</div>