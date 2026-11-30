<?php

/** @var Producto $modelProducto */
/** @var Categoria $modelCategoria */
/** @var Marca $modelMarca */

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = ($id > 0) ? $modelProducto->getByIdAdmin($id) : null;

$esEdicion = !empty($producto);
$pageTitle = $esEdicion ? "Editar Producto - Admin" : "Nuevo Producto - Admin";

$categorias = $modelCategoria->getAllAdmin();
$marcas = $modelMarca->getAllAdmin();

$nombre = $producto['nombre'] ?? '';
$modelo = $producto['modelo'] ?? '';
$precio = $producto['precio'] ?? '';
$categoriaId = $producto['categoria_id'] ?? '';
$marcaId = $producto['marca_id'] ?? '';
$imagen = $producto['imagen'] ?? '';
$descripcion = $producto['descripcion'] ?? '';
$destacado = !empty($producto['destacado']) ? 1 : 0;
?>

<div class="admin-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1><?= $esEdicion ? '✏️ Editar Producto #' . (int)$producto['id'] : '➕ Nuevo Producto' ?></h1>
        <a href="<?= BASE_URL ?>index.php?page=admin-productos" class="btn-sm btn-view">Volver al listado</a>
    </div>

    <?php include __DIR__ . '/../../includes/alerts.php'; ?>

    <form action="<?= BASE_URL ?>actions/admin_actions.php?action=guardar_producto" method="POST" class="admin-form">
        <?php if ($esEdicion): ?>
            <input type="hidden" name="id" value="<?= (int)$producto['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nombre">Nombre del producto *</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="<?= htmlspecialchars($nombre) ?>" required>
        </div>

        <div class="form-group">
            <label for="modelo">Modelo / Presentación</label>
            <input type="text" id="modelo" name="modelo" class="form-control" value="<?= htmlspecialchars($modelo) ?>">
        </div>

        <div class="form-group">
            <label for="precio">Precio *</label>
            <input type="number" step="0.01" min="0" id="precio" name="precio" class="form-control" value="<?= htmlspecialchars((string)$precio) ?>" required>
        </div>

        <div class="form-group">
            <label for="categoria_id">Categoría *</label>
            <select id="categoria_id" name="categoria_id" class="form-control" required>
                <option value="">Seleccioná una categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ((int)$categoriaId === (int)$cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="marca_id">Marca *</label>
            <select id="marca_id" name="marca_id" class="form-control" required>
                <option value="">Seleccioná una marca</option>
                <?php foreach ($marcas as $m): ?>
                    <option value="<?= (int)$m['id'] ?>" <?= ((int)$marcaId === (int)$m['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="imagen">Nombre de archivo de imagen (en `assets/img/`)</label>
            <input type="text" id="imagen" name="imagen" class="form-control" value="<?= htmlspecialchars($imagen) ?>" placeholder="ejemplo.jpg">
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" class="form-control"><?= htmlspecialchars($descripcion) ?></textarea>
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