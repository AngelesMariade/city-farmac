<?php

/** @var Producto $modelProducto */
/** @var Categoria $modelCategoria */

$pageTitle = 'Gestión de Productos - Admin';

$todasCategorias = $modelCategoria->getAllAdmin();
$categoriasPrincipales = array_filter($todasCategorias, static fn($c) => empty($c['categoria_padre_id']));
$subcategoriasTodas = array_filter($todasCategorias, static fn($c) => !empty($c['categoria_padre_id']));

$catSeleccionada = (isset($_GET['categoria']) && $_GET['categoria'] !== '') ? (int) $_GET['categoria'] : null;
$subSeleccionada = (isset($_GET['subcategoria']) && $_GET['subcategoria'] !== '') ? (int) $_GET['subcategoria'] : null;

$subcategoriasFiltradas = $catSeleccionada
    ? array_filter($subcategoriasTodas, static fn($s) => (int) ($s['categoria_padre_id'] ?? 0) === $catSeleccionada)
    : $subcategoriasTodas;

$filtroCatEfectivo = $subSeleccionada ?: $catSeleccionada;
$productos_admin = $modelProducto->getAllAdmin($filtroCatEfectivo);

$mapaCategorias = [];
foreach ($todasCategorias as $c) {
    $mapaCategorias[(int) $c['id']] = $c;
}

$baseUrlEsc = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>📦 Gestión de Productos</h1>
    <a href="<?= $baseUrlEsc ?>index.php?page=admin-producto-form" class="btn-submit" style="text-decoration: none; padding: 0.6rem 1.2rem; font-size: 0.9rem;">+ Nuevo Producto</a>
</div>

<div class="admin-toolbar">
    <form class="filter-form" action="<?= $baseUrlEsc ?>index.php" method="GET">
        <input type="hidden" name="page" value="admin-productos">
        <label><strong>Filtrar:</strong></label>

        <select name="categoria" onchange="this.form.submit()">
            <option value="">Todas las Categorías</option>
            <?php foreach ($categoriasPrincipales as $cp): ?>
                <?php $cpId = (int) $cp['id']; ?>
                <option value="<?= $cpId ?>" <?= $catSeleccionada === $cpId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cp['nombre'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="subcategoria" onchange="this.form.submit()">
            <option value="">Todas las Subcategorías</option>
            <?php foreach ($subcategoriasFiltradas as $sc): ?>
                <?php $scId = (int) $sc['id']; ?>
                <option value="<?= $scId ?>" <?= $subSeleccionada === $scId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sc['nombre'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-sm btn-view">Filtrar</button>
        <?php if ($catSeleccionada || $subSeleccionada): ?>
            <a href="<?= $baseUrlEsc ?>index.php?page=admin-productos" class="btn-sm btn-toggle">Limpiar</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría / Subcategoría</th>
                <th>Marca</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos_admin)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">No hay productos que coincidan con el filtro seleccionado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($productos_admin as $p): ?>
                    <?php
                    $catIdProd = (int) ($p['categoria_id'] ?? 0);
                    $catInfo = $mapaCategorias[$catIdProd] ?? null;
                    $padreIdProd = !empty($catInfo['categoria_padre_id']) ? (int) $catInfo['categoria_padre_id'] : null;

                    if ($padreIdProd && isset($mapaCategorias[$padreIdProd])) {
                        $catTexto = htmlspecialchars($mapaCategorias[$padreIdProd]['nombre'], ENT_QUOTES, 'UTF-8')
                            . ' &gt; '
                            . htmlspecialchars($catInfo['nombre'], ENT_QUOTES, 'UTF-8');
                    } else {
                        $catTexto = htmlspecialchars($p['categoria'] ?? ($catInfo['nombre'] ?? '—'), ENT_QUOTES, 'UTF-8');
                    }

                    $activo = !empty($p['activo']);
                    $destacado = !empty($p['destacado']);
                    ?>
                    <tr>
                        <td>#<?= (int) $p['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <?php if ($destacado): ?>
                                <span class="badge badge-featured">★ Destacado</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $catTexto ?></td>
                        <td><?= htmlspecialchars($p['marca'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>$<?= number_format((float) $p['precio'], 2, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $activo ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $activo ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="<?= $baseUrlEsc ?>index.php?page=admin-producto-form&id=<?= (int) $p['id'] ?>" class="btn-sm btn-edit">Modificar</a>
                            <form action="<?= $baseUrlEsc ?>actions/admin_actions.php?action=toggle_producto" method="POST" style="display: inline;">
                                <?= csrfInput() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn-sm btn-toggle">
                                    <?= $activo ? 'Inactivar' : 'Activar' ?>
                                </button>
                            </form>
                            <a href="<?= $baseUrlEsc ?>index.php?page=admin-comentarios&prod=<?= (int) $p['id'] ?>" class="btn-sm btn-view">Ver Comentarios</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>