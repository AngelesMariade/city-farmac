<?php
$pageTitle = "City Farmac - Catálogo de Productos";

// Simulación de Categorías con Subcategorías
$categorias_mock = [
    [
        'nombre' => 'Perfumería y Fragancias',
        'subs' => ['Perfumes Importados', 'Fragancias Nacionales', 'Body Splash']
    ],
    [
        'nombre' => 'Cuidado de la Piel',
        'subs' => ['Facial', 'Corporal', 'Protectores Solares']
    ],
    [
        'nombre' => 'Cuidado Capilar',
        'subs' => ['Shampoos y Acondicionadores', 'Tratamientos', 'Tinturas']
    ],
    [
        'nombre' => 'Farmacia y Botiquín',
        'subs' => ['Primeros Auxilios', 'Vitaminas y Suplementos', 'Ortopedia']
    ],
];

// Simulación de Marcas
$marcas_mock = ['Dermaglos', 'Ciel', 'Nivea', 'Elvive', 'Dave'];

// Productos de muestra completamiento
$productos_catalogo = [
    ['id' => 1, 'nombre' => 'Crema Facial Dermaglos Ultra Hidratacion dia/noche x 50gr', 'marca' => 'Dermaglos', 'precio' => 25580, 'ranking' => 5, 'img' => 'cremafacial.jpg'],
    ['id' => 2, 'nombre' => 'Protector Solar SPF 50 Emulsion x 250 ml', 'marca' => 'Dermaglos', 'precio' => 24960, 'ranking' => 4, 'img' => 'protectorsolar.jpg'],
    ['id' => 3, 'nombre' => 'Perfume Ciel Love x 30ml', 'marca' => 'Ciel', 'precio' => 26400, 'ranking' => 5, 'img' => 'perfume.jpg'],
    ['id' => 4, 'nombre' => 'Crema corporal reafirmante NIVEA Q10 Pura + Vitamina C x 250 ml', 'marca' => 'Nivea', 'precio' => 15000, 'ranking' => 4, 'img' => 'nivea.jpg'],
    ['id' => 5, 'nombre' => 'Shampoo Elvive Reparacion Total Keratin x 200 ml', 'marca' => 'Elvive', 'precio' => 8800, 'ranking' => 3, 'img' => 'shampoo.jpg'],
    ['id' => 6, 'nombre' => 'Jabon Liquido Corporal Baby Dove Humectacion Enriquecida x 200 ml', 'marca' => 'Dave', 'precio' => 6700, 'ranking' => 4, 'img' => 'jabonliquido.jpg'],
];

// Permite simular el "Estado Vacío" agregando ?empty=1 a la URL
$mostrarVacio = isset($_GET['empty']) && $_GET['empty'] == '1';
if ($mostrarVacio) {
    $productos_catalogo = [];
}

if (!function_exists('renderRatingStars')) {
    function renderRatingStars(int $rating): string
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= ($i <= $rating) ? '★' : '☆';
        }
        return $stars;
    }
}
?>

<div class="catalog-layout">
    <!-- Sidebar de Filtros -->
    <aside class="filters-sidebar">
        <!-- Categorías con Subcategorías -->
        <div class="filter-group">
            <h3 class="filter-title">Categorías</h3>
            <ul class="categories-menu">
                <?php foreach ($categorias_mock as $cat): ?>
                    <li class="category-item">
                        <details open>
                            <summary><?= htmlspecialchars($cat['nombre']) ?></summary>
                            <ul class="subcategories-list">
                                <?php foreach ($cat['subs'] as $sub): ?>
                                    <li><a href="<?= BASE_URL ?>index.php?page=productos&cat=<?= urlencode($sub) ?>"><?= htmlspecialchars($sub) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Filtro por Marca -->
        <div class="filter-group">
            <h3 class="filter-title">Marcas</h3>
            <form action="<?= BASE_URL ?>index.php" method="GET" class="brand-filters">
                <input type="hidden" name="page" value="productos">
                <?php foreach ($marcas_mock as $index => $marca): ?>
                    <label class="checkbox-label">
                        <input type="checkbox" name="marca[]" value="<?= htmlspecialchars($marca) ?>">
                        <?= htmlspecialchars($marca) ?>
                    </label>
                <?php endforeach; ?>
                <button type="submit" class="btn-detail" style="margin-top: 0.5rem; padding: 0.4rem;">Filtrar</button>
            </form>
        </div>

        <!-- Enlace para probar Estado Vacío -->
        <div class="filter-group" style="font-size: 0.8rem; border-top: 1px dashed var(--border-color); padding-top: 1rem;">
            <p><strong>Modo Pruebas:</strong></p>
            <a href="<?= BASE_URL ?>index.php?page=productos&empty=1" style="color: var(--primary);">Ver estado sin productos</a> |
            <a href="<?= BASE_URL ?>index.php?page=productos" style="color: var(--primary);">Ver con productos</a>
        </div>
    </aside>

    <!-- Área Principal de Productos -->
    <section class="catalog-content">
        <!-- Barra Superior: Orden y Total -->
        <div class="catalog-header">
            <span>Mostrando <strong><?= count($productos_catalogo) ?></strong> productos</span>

            <div class="sort-container">
                <label for="orden-select">Ordenar por:</label>
                <select id="orden-select" class="sort-select">
                    <option value="destacados">Destacados</option>
                    <option value="rating_desc">Ranqueados mayor a menor</option>
                    <option value="az">A - Z</option>
                    <option value="za">Z - A</option>
                </select>
            </div>
        </div>

        <!-- Grilla o Estado Vacío -->
        <?php if (empty($productos_catalogo)): ?>
            <div class="empty-state">
                <span class="empty-state-icon">🔍</span>
                <h3>No hay productos para mostrar</h3>
                <p>Intenta ajustar o borrar los filtros seleccionados para encontrar más productos.</p>
                <a href="<?= BASE_URL ?>index.php?page=productos" class="btn-detail" style="display: inline-block; margin-top: 1rem; width: auto; padding: 0.5rem 1.5rem;">Restablecer filtros</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($productos_catalogo as $producto): ?>
                    <article class="product-card">
                        <img
                            src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($producto['img']) ?>"
                            alt="<?= htmlspecialchars($producto['nombre']) ?>"
                            class="product-card-img"
                            onerror="this.src='https://via.placeholder.com/300x200?text=City+Farmac'">
                        <div class="product-card-body">
                            <span class="product-brand"><?= htmlspecialchars($producto['marca']) ?></span>
                            <h3 class="product-title"><?= htmlspecialchars($producto['nombre']) ?></h3>

                            <div class="product-rating" aria-label="Calificación: <?= $producto['ranking'] ?> de 5 estrellas">
                                <?= renderRatingStars($producto['ranking']) ?>
                                <span>(<?= $producto['ranking'] ?>/5)</span>
                            </div>

                            <p class="product-price">$<?= number_format($producto['precio'], 2, ',', '.') ?></p>

                            <a href="<?= BASE_URL ?>index.php?page=producto-detalle&id=<?= $producto['id'] ?>" class="btn-detail">
                                Ver detalle
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>