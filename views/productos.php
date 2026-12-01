<?php

/** @var Categoria $modelCategoria */
/** @var Marca $modelMarca */
/** @var Producto $modelProducto */

$pageTitle = "City Farmac - Catálogo de Productos";

$categorias_tree = $modelCategoria->getTreePublic();
$marcas_lista = $modelMarca->getAllPublic();

$cat_id = isset($_GET['cat']) && (int)$_GET['cat'] > 0 ? (int)$_GET['cat'] : null;

$rawMarcas = $_GET['marca'] ?? [];
if (!is_array($rawMarcas)) {
    $rawMarcas = [$rawMarcas];
}
$marcas_filtro = array_values(array_filter(array_map('intval', $rawMarcas), static fn($id) => $id > 0));

$ordenesValidos = ['destacados', 'rating_desc', 'az', 'za'];
$ordenReq = $_GET['orden'] ?? 'destacados';
$orden = in_array($ordenReq, $ordenesValidos, true) ? $ordenReq : 'destacados';

$productos_catalogo = $modelProducto->getCatalog($cat_id, $marcas_filtro, $orden);
?>

<div class="catalog-layout">
    <!-- Sidebar de Filtros -->
    <aside class="filters-sidebar">
        <div class="filter-group">
            <h3 class="filter-title">Categorías</h3>
            <ul class="categories-menu">
                <?php foreach ($categorias_tree as $cat): ?>
                    <?php $catIdInt = (int)$cat['id']; ?>
                    <li class="category-item">
                        <details open>
                            <summary>
                                <a href="<?= BASE_URL ?>index.php?page=productos&cat=<?= $catIdInt ?>" class="<?= $cat_id === $catIdInt ? 'active' : '' ?>">
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </a>
                            </summary>
                            <?php if (!empty($cat['subs'])): ?>
                                <ul class="subcategories-list">
                                    <?php foreach ($cat['subs'] as $sub): ?>
                                        <?php $subIdInt = (int)$sub['id']; ?>
                                        <li>
                                            <a href="<?= BASE_URL ?>index.php?page=productos&cat=<?= $subIdInt ?>" class="<?= $cat_id === $subIdInt ? 'active' : '' ?>">
                                                <?= htmlspecialchars($sub['nombre']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </details>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="filter-group">
            <h3 class="filter-title">Marcas</h3>
            <form action="<?= BASE_URL ?>index.php" method="GET" class="brand-filters">
                <input type="hidden" name="page" value="productos">
                <?php if ($cat_id): ?>
                    <input type="hidden" name="cat" value="<?= $cat_id ?>">
                <?php endif; ?>
                <?php if ($orden !== 'destacados'): ?>
                    <input type="hidden" name="orden" value="<?= htmlspecialchars($orden) ?>">
                <?php endif; ?>

                <?php foreach ($marcas_lista as $marca): ?>
                    <?php $marcaIdInt = (int)$marca['id']; ?>
                    <label class="checkbox-label">
                        <input
                            type="checkbox"
                            name="marca[]"
                            value="<?= $marcaIdInt ?>"
                            <?= in_array($marcaIdInt, $marcas_filtro, true) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($marca['nombre']) ?>
                    </label>
                <?php endforeach; ?>
                <button type="submit" class="btn-detail" style="margin-top: 0.5rem; padding: 0.4rem;">Filtrar</button>
            </form>
        </div>
    </aside>

    <!-- Área Principal de Productos -->
    <section class="catalog-content">
        <div class="catalog-header">
            <span>Mostrando <strong><?= count($productos_catalogo) ?></strong> productos</span>

            <form method="GET" action="<?= BASE_URL ?>index.php" class="sort-container">
                <input type="hidden" name="page" value="productos">
                <?php if ($cat_id): ?>
                    <input type="hidden" name="cat" value="<?= $cat_id ?>">
                <?php endif; ?>
                <?php foreach ($marcas_filtro as $mId): ?>
                    <input type="hidden" name="marca[]" value="<?= $mId ?>">
                <?php endforeach; ?>

                <label for="orden-select">Ordenar por:</label>
                <select id="orden-select" name="orden" class="sort-select" onchange="this.form.submit()">
                    <option value="destacados" <?= $orden === 'destacados' ? 'selected' : '' ?>>Destacados</option>
                    <option value="rating_desc" <?= $orden === 'rating_desc' ? 'selected' : '' ?>>Ranqueados mayor a menor</option>
                    <option value="az" <?= $orden === 'az' ? 'selected' : '' ?>>A - Z</option>
                    <option value="za" <?= $orden === 'za' ? 'selected' : '' ?>>Z - A</option>
                </select>
            </form>
        </div>

        <?php if (empty($productos_catalogo)): ?>
            <div class="empty-state">
                <span class="empty-state-icon">🔍</span>
                <h3>No hay productos para mostrar</h3>
                <a href="<?= BASE_URL ?>index.php?page=productos" class="btn-detail">Restablecer filtros</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($productos_catalogo as $producto): ?>
                    <?php $imagenFile = !empty($producto['imagen']) ? $producto['imagen'] : 'default.jpg'; ?>
                    <article class="product-card">
                        <img
                            src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($imagenFile) ?>"
                            alt="<?= htmlspecialchars($producto['nombre']) ?>"
                            class="product-card-img"
                            onerror="this.onerror=null;this.src='<?= BASE_URL ?>assets/img/default.jpg';">
                        <div class="product-card-body">
                            <span class="product-brand"><?= htmlspecialchars($producto['marca']) ?></span>
                            <h3 class="product-title"><?= htmlspecialchars($producto['nombre']) ?></h3>
                            <p class="product-price">$<?= number_format((float)$producto['precio'], 2, ',', '.') ?></p>
                            <a href="<?= BASE_URL ?>index.php?page=producto-detalle&id=<?= (int)$producto['id'] ?>" class="btn-detail">Ver detalle</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>