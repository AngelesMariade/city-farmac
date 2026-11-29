<?php

/** @var Producto $modelProducto */

$pageTitle = "City Farmac - Inicio";
$destacados_db = $modelProducto->getHomeFeatured();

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

<!-- Carrusel Banner Promocional -->
<section class="carousel-container">
    <div class="carousel-slides">
        <div class="carousel-slide">
            <img src="<?= BASE_URL ?>assets/img/banner1.png" alt="Promoción Cuidado Facial">
            <div class="carousel-caption">
                <h2>Envíos Gratis en Farmacia y Perfumería</h2>
                <p>En compras superiores a $35.000 a todo el país.</p>
            </div>
        </div>
        <div class="carousel-slide">
            <img src="<?= BASE_URL ?>assets/img/banner2.png" alt="Descuentos en Perfumería">
            <div class="carousel-caption">
                <h2>Hasta 30% OFF en Fragancias Importadas</h2>
                <p>Aprovechá las mejores marcas seleccionadas.</p>
            </div>
        </div>
        <div class="carousel-slide">
            <img src="<?= BASE_URL ?>assets/img/banner3.png" alt="Cuida tu Piel">
            <div class="carousel-caption">
                <h2>Línea Dermocosmética</h2>
                <p>Cuidado profesional para tu piel todos los días.</p>
            </div>
        </div>
    </div>

    <!-- Botones Anterior y Siguiente -->
    <button type="button" class="carousel-btn prev" aria-label="Anterior">&#10094;</button>
    <button type="button" class="carousel-btn next" aria-label="Siguiente">&#10095;</button>

    <!-- Indicadores -->
    <div class="carousel-dots">
        <span class="carousel-dot active" data-index="0"></span>
        <span class="carousel-dot" data-index="1"></span>
        <span class="carousel-dot" data-index="2"></span>
    </div>
</section>

<section class="featured-products">
    <h2 class="section-title">Productos Destacados</h2>

    <div class="products-grid">
        <?php foreach ($destacados_db as $producto): ?>
            <article class="product-card">
                <img
                    src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($producto['imagen']) ?>"
                    alt="<?= htmlspecialchars($producto['nombre']) ?>"
                    class="product-card-img"
                    onerror="this.src='https://via.placeholder.com/300x200?text=City+Farmac'">
                <div class="product-card-body">
                    <span class="product-brand"><?= htmlspecialchars($producto['marca']) ?></span>
                    <h3 class="product-title"><?= htmlspecialchars($producto['nombre']) ?></h3>

                    <div class="product-rating" aria-label="Calificación: <?= (int)$producto['ranking'] ?> de 5 estrellas">
                        <?= renderRatingStars((int)$producto['ranking']) ?>
                        <span>(<?= (int)$producto['ranking'] ?>/5)</span>
                    </div>

                    <p class="product-price">$<?= number_format((float)$producto['precio'], 2, ',', '.') ?></p>

                    <a href="<?= BASE_URL ?>index.php?page=producto-detalle&id=<?= (int)$producto['id'] ?>" class="btn-detail">
                        Ver detalle
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>