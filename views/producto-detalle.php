<?php

/** @var Producto $modelProducto */
/** @var Comentario $modelComentario */

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = ($id > 0) ? $modelProducto->getDetailPublic($id) : null;

// Regla: Producto inexistente o inactivo devuelve 404
if (!$producto) {
    if (!headers_sent()) {
        header("HTTP/1.0 404 Not Found");
    }
    $pageTitle = "Producto no encontrado - City Farmac";
    require_once __DIR__ . '/404.php';
    return;
}

$pageTitle = "City Farmac - " . $producto['nombre'];
$comentarios = $modelComentario->getApprovedByProduct($id);
$promedio_ranking = $modelComentario->getAverageRanking($id);
$ranking_estrellas = (int)round((float)$promedio_ranking);
$imagenFile = !empty($producto['imagen']) ? $producto['imagen'] : 'default.jpg';

if (!function_exists('renderRatingStars')) {
    function renderRatingStars(int $rating): string
    {
        $rating = max(0, min(5, $rating));
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= ($i <= $rating) ? '★' : '☆';
        }
        return $stars;
    }
}
?>

<div class="product-detail-container">
    <nav style="margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
        <a href="<?= BASE_URL ?>index.php?page=home" style="color: var(--primary);">Inicio</a> &gt;
        <a href="<?= BASE_URL ?>index.php?page=productos" style="color: var(--primary);">Productos</a> &gt;
        <?php if (!empty($producto['categoria']) && !empty($producto['categoria_id'])): ?>
            <a href="<?= BASE_URL ?>index.php?page=productos&cat=<?= (int)$producto['categoria_id'] ?>" style="color: var(--primary);">
                <?= htmlspecialchars($producto['categoria']) ?>
            </a> &gt;
        <?php endif; ?>
        <span><?= htmlspecialchars($producto['nombre']) ?></span>
    </nav>

    <div class="product-detail-main">
        <div class="product-detail-media">
            <img
                src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($imagenFile) ?>"
                alt="<?= htmlspecialchars($producto['nombre']) ?>"
                class="product-detail-img"
                onerror="this.onerror=null;this.src='<?= BASE_URL ?>assets/img/default.jpg';">
        </div>

        <div class="product-detail-info">
            <span class="product-detail-brand"><?= htmlspecialchars($producto['marca']) ?></span>
            <h1 class="product-detail-title"><?= htmlspecialchars($producto['nombre']) ?></h1>
            <p class="product-detail-model">Modelo: <strong><?= htmlspecialchars($producto['modelo']) ?></strong></p>

            <div class="product-rating" style="font-size: 1.2rem; margin-bottom: 1rem;">
                <?= renderRatingStars($ranking_estrellas) ?>
                <span style="font-size: 0.95rem;">
                    (<?= number_format((float)$promedio_ranking, 1, ',', '.') ?>/5 promedio · <?= count($comentarios) ?> opiniones aprobadas)
                </span>
            </div>

            <p class="product-detail-price">$<?= number_format((float)$producto['precio'], 2, ',', '.') ?></p>

            <p class="product-detail-description">
                <?= htmlspecialchars($producto['descripcion']) ?>
            </p>

            <div style="margin-top: auto; display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="<?= BASE_URL ?>index.php?page=productos" class="btn-detail" style="background-color: var(--accent); padding: 0.75rem 1.25rem;">
                    Volver al catálogo
                </a>
            </div>
        </div>
    </div>

    <!-- SECCIÓN DE COMENTARIOS APROBADOS -->
    <section class="comments-section" style="margin-top: 3rem;">
        <h2 class="comments-title">Opiniones y Comentarios</h2>

        <div class="comments-grid">
            <div class="comments-list">
                <h3>Comentarios de clientes (<?= count($comentarios) ?>)</h3>
                <br>
                <?php if (empty($comentarios)): ?>
                    <p style="color: var(--text-muted);">Este producto todavía no tiene comentarios aprobados.</p>
                <?php else: ?>
                    <?php foreach ($comentarios as $c): ?>
                        <article class="comment-card">
                            <div class="comment-header">
                                <span class="comment-author"><?= htmlspecialchars($c['email']) ?></span>
                                <span class="comment-date"><?= htmlspecialchars($c['fecha_creacion']) ?></span>
                            </div>
                            <div class="product-rating" style="margin-bottom: 0.4rem;">
                                <?= renderRatingStars((int)$c['ranking']) ?>
                                <span>(<?= (int)$c['ranking'] ?>/5)</span>
                            </div>
                            <p class="comment-body"><?= htmlspecialchars($c['comentario']) ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>