<?php
$pageTitle = "City Farmac - Detalle de Producto";

// 1. Agrupamos todos los productos en un catálogo con sus IDs como claves
$catalogo_detalle = [
    1 => [
        'id' => 1,
        'nombre' => 'Crema Facial Dermaglos Ultra Hidratacion dia/noche x 50 gr',
        'marca' => 'Dermaglos',
        'modelo' => 'Ultra Hidratacion 50 gr',
        'precio' => 25800,
        'ranking' => 5,
        'img' => 'cremafacial.jpg',
        'descripcion' => 'Hidrata en profundidad por 24 h y previene los primeros signos del envejecimiento con efecto antioxidante. De textura ultra liviana y de rápida absorción. Indicado para todo tipo de piel.'
    ],
    2 => [
        'id' => 2,
        'nombre' => 'Protector Solar FPS 50 Emulsion x 250 ml',
        'marca' => 'Dermaglos',
        'modelo' => 'Emulsion x 250 ml',
        'precio' => 24960,
        'ranking' => 4,
        'img' => 'protectorsolar.jpg',
        'descripcion' => 'Hidrata y nutre la piel. Ideal para pieles sensibles. Resistente al agua. Recomendado a partir de los 3 Años.'
    ],
    3 => [
        'id' => 3,
        'nombre' => 'Perfume Ciel Love x 30 ml',
        'marca' => 'Ciel',
        'modelo' => 'Femenino',
        'precio' => 26400,
        'ranking' => 5,
        'img' => 'perfume.jpg',
        'descripcion' => 'Aroma dulce y Delicado'
    ],
    4 => [
        'id' => 4,
        'nombre' => 'Crema Corporal Reafirmante NIVEA Q10 Pura + Vitamina C x 250 ml',
        'marca' => 'Nivea',
        'modelo' => 'Reafirmante Q10 Pura x 250 ml',
        'precio' => 15000,
        'ranking' => 4,
        'img' => 'nivea.jpg',
        'descripcion' => 'La Crema corporal reafirmante NIVEA está enriquecida con Collagen Boost Complex, que contiene Q10 puro y Vitamina C. La fórmula reafirma visiblemente la piel y mejora su elasticidad en 7 días.'
    ],
    5 => [
        'id' => 5,
        'nombre' => 'Shampoo Elvive Reparacion Total Keratin x 200 ml',
        'marca' => 'Elvive',
        'modelo' => 'Reparacion Total Keratin',
        'precio' => 8800,
        'ranking' => 5,
        'img' => 'shampoo.jpg',
        'descripcion' => 'Nuestro Shampoo Reparador, ahora con 2% de concentrado reparador con KERATINxs y con efecto Anti-Sal, instantáneamente repara, fortalece y protege la fibra capilar.'
    ],
    6 => [
        'id' => 6,
        'nombre' => 'Jabon Liquido Corporal Baby Dove Humectacion Enriquecida x 200 ml',
        'marca' => 'Dove',
        'modelo' => 'Humectacion',
        'precio' => 6800,
        'ranking' => 4,
        'img' => 'jabonliquido.jpg',
        'descripcion' => 'Un jabón líquido de la cabeza a los pies, sin lágrimas que ayuda a hidratar la delicada piel de tu bebé manteniéndola suave todo el día.'
    ],
];

// 2. Leemos el ID que viene en la URL
$id_buscado = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// 3. Asignamos a $producto los datos encontrados (si no existe el ID, por defecto muestra el 1)
$producto = isset($catalogo_detalle[$id_buscado]) ? $catalogo_detalle[$id_buscado] : $catalogo_detalle[1];

// Comentarios aprobados de muestra
$comentarios_aprobados = [
    [
        'email' => 'marianam@gmail.com',
        'ranking' => 5,
        'fecha' => '02/10/2026',
        'texto' => 'Excelente crema, super liviana y no deja sensación grasosa. Noté el cambio a los pocos días de uso.'
    ],
    [
        'email' => 'carlos.gomez@hotmail.com',
        'ranking' => 5,
        'fecha' => '28/09/2026',
        'texto' => 'Muy buen producto, cumple con todo lo que promete. La relación precio-calidad es excelente.'
    ],
    [
        'email' => 'sofi_perez@outlook.com',
        'ranking' => 4,
        'fecha' => '15/09/2026',
        'texto' => 'Muy linda textura y aroma suave. El envío fue súper rápido.'
    ]
];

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

<div class="product-detail-container">
    <nav style="margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
        <a href="<?= BASE_URL ?>index.php?page=home" style="color: var(--primary);">Inicio</a> &gt;
        <a href="<?= BASE_URL ?>index.php?page=productos" style="color: var(--primary);">Productos</a> &gt;
        <span><?= htmlspecialchars($producto['nombre']) ?></span>
    </nav>

    <div class="product-detail-main">
        <div class="product-detail-media">
            <img
                src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($producto['img']) ?>"
                alt="<?= htmlspecialchars($producto['nombre']) ?>"
                class="product-detail-img"
                onerror="this.src='https://via.placeholder.com/500x400?text=City+Farmac'">
        </div>

        <div class="product-detail-info">
            <span class="product-detail-brand"><?= htmlspecialchars($producto['marca']) ?></span>
            <h1 class="product-detail-title"><?= htmlspecialchars($producto['nombre']) ?></h1>
            <p class="product-detail-model">Modelo: <strong><?= htmlspecialchars($producto['modelo']) ?></strong></p>

            <div class="product-rating" style="font-size: 1.2rem; margin-bottom: 1rem;">
                <?= renderRatingStars($producto['ranking']) ?>
                <span style="font-size: 0.95rem;">(<?= $producto['ranking'] ?>/5 promedio)</span>
            </div>

            <p class="product-detail-price">$<?= number_format($producto['precio'], 2, ',', '.') ?></p>

            <p class="product-detail-description">
                <?= htmlspecialchars($producto['descripcion']) ?>
            </p>

            <div style="margin-top: auto; display: flex; gap: 1rem; flex-wrap: wrap;">
                <button class="btn-submit" type="button" onclick="alert('Funcionalidad simulada de compra.')">Añadir al carrito</button>
                <a href="<?= BASE_URL ?>index.php?page=productos" class="btn-detail" style="background-color: var(--accent); padding: 0.75rem 1.25rem;">Volver al catálogo</a>
            </div>
        </div>
    </div>
</div>

<!-- Sección de Comentarios y Formulario -->
<section class="comments-section">
    <h2 class="comments-title">Opiniones y Comentarios</h2>

    <div class="comments-grid">
        <!-- Listado de Comentarios Aprobados -->
        <div class="comments-list">
            <h3>Comentarios de clientes (<?= count($comentarios_aprobados) ?>)</h3>
            <br>
            <?php foreach ($comentarios_aprobados as $comentario): ?>
                <article class="comment-card">
                    <div class="comment-header">
                        <span class="comment-author"><?= htmlspecialchars($comentario['email']) ?></span>
                        <span class="comment-date"><?= $comentario['fecha'] ?></span>
                    </div>
                    <div class="product-rating" style="margin-bottom: 0.4rem;">
                        <?= renderRatingStars($comentario['ranking']) ?>
                    </div>
                    <p class="comment-body"><?= htmlspecialchars($comentario['texto']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Formulario para Enviar Comentario -->
        <div class="comment-form-container">
            <form action="#" method="POST" class="comment-form" onsubmit="event.preventDefault(); alert('¡Gracias por tu comentario! Se enviará a revisión.'); this.reset();">
                <h3>Dejá tu opinión</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                    Tu email no será publicado. Los comentarios pasan por un proceso de aprobación.
                </p>

                <div class="form-group">
                    <label for="comment-email">Correo Electrónico <span style="color: red;">*</span></label>
                    <input
                        type="email"
                        id="comment-email"
                        name="email"
                        class="form-control"
                        placeholder="tuemail@ejemplo.com"
                        required>
                </div>

                <div class="form-group">
                    <label for="comment-ranking">Valoración <span style="color: red;">*</span></label>
                    <select id="comment-ranking" name="ranking" class="form-control" required>
                        <option value="">Selecciona una puntuación</option>
                        <option value="5">★★★★★ (5 - Excelente)</option>
                        <option value="4">★★★★☆ (4 - Muy bueno)</option>
                        <option value="3">★★★☆☆ (3 - Bueno)</option>
                        <option value="2">★★☆☆☆ (2 - Regular)</option>
                        <option value="1">★☆☆☆☆ (1 - Malo)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="comment-text">Comentario <span style="color: red;">*</span></label>
                    <textarea
                        id="comment-text"
                        name="comentario"
                        class="form-control"
                        rows="4"
                        placeholder="Escribí tu opinión sobre el producto..."
                        required></textarea>
                </div>

                <button type="submit" class="btn-submit" style="width: 100%;">Enviar Comentario</button>
            </form>
        </div>
    </div>
</section>
</div>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = $modelProducto->getDetailPublic($id);

// Regla: Producto inexistente o inactivo redirecciona a 404
if (!$producto) {
    header("HTTP/1.0 404 Not Found");
    require_once __DIR__ . '/404.php';
    exit;
}

$pageTitle = "City Farmac - " . $producto['nombre'];
$comentarios = $modelComentario->getApprovedByProduct($id);
$promedio_ranking = $modelComentario->getAverageRanking($id);
?>

<div class="product-detail-container">
    <nav style="margin-bottom: 1.5rem;">
        <a href="<?= BASE_URL ?>index.php?page=home">Inicio</a> &gt;
        <a href="<?= BASE_URL ?>index.php?page=productos">Productos</a> &gt;
        <span><?= htmlspecialchars($producto['nombre']) ?></span>
    </nav>

    <div class="product-detail-main">
        <div class="product-detail-media">
            <img src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>" class="product-detail-img" onerror="this.src='https://via.placeholder.com/500x400?text=City+Farmac'">
        </div>

        <div class="product-detail-info">
            <span class="product-detail-brand"><?= htmlspecialchars($producto['marca']) ?></span>
            <h1><?= htmlspecialchars($producto['nombre']) ?></h1>
            <p>Modelo: <strong><?= htmlspecialchars($producto['modelo']) ?></strong></p>

            <div class="product-rating">
                <span style="color: goldenrod; font-size: 1.2rem;">★</span>
                <strong><?= $promedio_ranking ?> / 5</strong>
                <span style="color: var(--text-muted);">(<?= count($comentarios) ?> opiniones aprobadas)</span>
            </div>

            <p class="product-detail-price">$<?= number_format($producto['precio'], 2, ',', '.') ?></p>
            <p><?= htmlspecialchars($producto['descripcion']) ?></p>
        </div>
    </div>

    <!-- SECCIÓN DE COMENTARIOS APROBADOS -->
    <div class="comments-section" style="margin-top: 3rem;">
        <h3>Comentarios de Clientes</h3>
        <?php foreach ($comentarios as $c): ?>
            <div class="comment-item" style="background: #f8f9fa; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
                <strong><?= htmlspecialchars($c['email']) ?></strong> (<?= $c['ranking'] ?>/5★)
                <p><?= htmlspecialchars($c['comentario']) ?></p>
                <small style="color: gray;"><?= $c['fecha_creacion'] ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</div>