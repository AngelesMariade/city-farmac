<?php
/** @var Producto $modelProducto */
/** @var Comentario $modelComentario */

require_once __DIR__ . '/../services/mail_service.php';
require_once __DIR__ . '/../services/comentario_service.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$producto = ($id > 0) ? $modelProducto->getDetailPublic($id) : null;


// Si el producto no existe o está inactivo en la BD, devolvemos 404
if (!$producto) {
    http_response_code(404);
    $pageTitle = 'Producto no encontrado - City Farmac';
    require_once __DIR__ . '/404.php';
    return;
}

$pageTitle = 'City Farmac - ' . $producto['nombre'];

$erroresComentario = [];
$mensajeComentarioExito = null;
$oldComentario = [
    'email'      => '',
    'ranking'    => '',
    'comentario' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'nuevo_comentario') {
    $oldComentario = [
        'email'      => trim((string) ($_POST['email'] ?? '')),
        'ranking'    => trim((string) ($_POST['ranking'] ?? '')),
        'comentario' => trim((string) ($_POST['comentario'] ?? '')),
    ];

    if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
        $erroresComentario[] = 'El token de seguridad expiró o es inválido. Recargá la página e intentá nuevamente.';
    } else {
        $mailService = new MailService(MAIL_CONFIG);
        $comentarioService = new ComentarioService($modelComentario, $mailService);
        $ipCliente = ComentarioService::obtenerIpCliente();

        $resultado = $comentarioService->registrarComentarioPublico(
            (int) $producto['id'],
            $oldComentario['email'],
            $oldComentario['comentario'],
            (int) $oldComentario['ranking'],
            $ipCliente
        );

        if (!empty($resultado['ok'])) {
            $mensajeComentarioExito = $resultado['mensaje'];
            $oldComentario = ['email' => '', 'ranking' => '', 'comentario' => ''];
        } else {
            $erroresComentario = $resultado['errores'] ?? ['No se pudo enviar el comentario.'];
        }
    }
}

$comentarios_aprobados = $modelComentario->getApprovedByProduct((int) $producto['id']);
$promedio_ranking = $modelComentario->getAverageRanking((int) $producto['id']);
$ranking_estrellas = (int) round((float) $promedio_ranking);


// Soporte por si el array del producto usa 'imagen' o 'img'
$imagenProducto = $producto['imagen'] ?? ($producto['img'] ?? 'producto1.jpg');
$marcaProducto = $producto['marca'] ?? ($producto['marca_nombre'] ?? '');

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
    <!-- Migas de pan / Navegación -->
    <nav style="margin-bottom: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=home" style="color: var(--primary);">Inicio</a> &gt;
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=productos" style="color: var(--primary);">Productos</a> &gt;
        <span><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
    </nav>

    <!-- Ficha Principal del Producto -->
    <div class="product-detail-main">
        <div class="product-detail-media">
            <img
                src="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>assets/img/<?= htmlspecialchars($imagenProducto, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                class="product-detail-img"
                onerror="this.src='https://via.placeholder.com/500x400?text=City+Farmac'">
        </div>

        <div class="product-detail-info">
            <span class="product-detail-brand"><?= htmlspecialchars($marcaProducto, ENT_QUOTES, 'UTF-8') ?></span>
            <h1 class="product-detail-title"><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if (!empty($producto['modelo'])): ?>
                <p class="product-detail-model">Modelo: <strong><?= htmlspecialchars($producto['modelo'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            <?php endif; ?>

            <div class="product-rating" style="font-size: 1.2rem; margin-bottom: 1rem;">
                <?= renderRatingStars($ranking_estrellas) ?>
                <span style="font-size: 0.95rem;">
                    (<?= number_format((float) $promedio_ranking, 1, ',', '.') ?>/5 promedio · <?= count($comentarios_aprobados) ?> aprobados)
                </span>
            </div>

            <p class="product-detail-price">$<?= number_format((float) $producto['precio'], 2, ',', '.') ?></p>

            <p class="product-detail-description">
                <?= htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div style="margin-top: auto; display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=productos" class="btn-detail" style="background-color: var(--accent); padding: 0.75rem 1.25rem;">Volver al catálogo</a>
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
            <?php if (empty($comentarios_aprobados)): ?>
                <p style="color: var(--text-muted);">Este producto todavía no tiene comentarios aprobados.</p>
            <?php else: ?>
                <?php foreach ($comentarios_aprobados as $comentario): ?>
                    <?php
                    $textoComentario = $comentario['comentario'] ?? ($comentario['texto'] ?? '');
                    $fechaComentario = $comentario['fecha_creacion'] ?? ($comentario['fecha'] ?? '');
                    ?>
                    <article class="comment-card">
                        <div class="comment-header">
                            <span class="comment-author"><?= htmlspecialchars($comentario['email'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="comment-date"><?= htmlspecialchars($fechaComentario, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="product-rating" style="margin-bottom: 0.4rem;">
                            <?= renderRatingStars((int) $comentario['ranking']) ?>
                            <span>(<?= (int) $comentario['ranking'] ?>/5)</span>
                        </div>
                        <p class="comment-body"><?= htmlspecialchars($textoComentario, ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Formulario para Enviar Comentario -->
        <div class="comment-form-container">
            <form action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=producto-detalle&id=<?= (int) $producto['id'] ?>" method="POST" class="comment-form">
                <?= csrfInput() ?>
                <input type="hidden" name="accion" value="nuevo_comentario">

                <h3>Dejá tu opinión</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                    Tu email no será publicado. Los comentarios pasan por un proceso de aprobación (máximo 1 por IP por día).
                </p>

                <?php if ($mensajeComentarioExito !== null): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($mensajeComentarioExito, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($erroresComentario)): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($erroresComentario as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="comment-email">Correo Electrónico <span style="color: red;">*</span></label>
                    <input
                        type="email"
                        id="comment-email"
                        name="email"
                        class="form-control"
                        placeholder="tuemail@ejemplo.com"
                        value="<?= htmlspecialchars($oldComentario['email'], ENT_QUOTES, 'UTF-8') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="comment-ranking">Valoración <span style="color: red;">*</span></label>
                    <select id="comment-ranking" name="ranking" class="form-control" required>
                        <option value="">Selecciona una puntuación</option>
                        <option value="5" <?= $oldComentario['ranking'] === '5' ? 'selected' : '' ?>>★★★★★ (5 - Excelente)</option>
                        <option value="4" <?= $oldComentario['ranking'] === '4' ? 'selected' : '' ?>>★★★★☆ (4 - Muy bueno)</option>
                        <option value="3" <?= $oldComentario['ranking'] === '3' ? 'selected' : '' ?>>★★★☆☆ (3 - Bueno)</option>
                        <option value="2" <?= $oldComentario['ranking'] === '2' ? 'selected' : '' ?>>★★☆☆☆ (2 - Regular)</option>
                        <option value="1" <?= $oldComentario['ranking'] === '1' ? 'selected' : '' ?>>★☆☆☆☆ (1 - Malo)</option>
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
                        required><?= htmlspecialchars($oldComentario['comentario'], ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <button type="submit" class="btn-submit" style="width: 100%;">Enviar Comentario</button>
            </form>
        </div>
    </div>
</section>