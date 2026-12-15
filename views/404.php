<?php
$pageTitle = $pageTitle ?? 'City Farmac - Página no encontrada (404)';
?>

<div class="error-page-container">
    <div class="error-code">404</div>
    <h1 class="error-title">Página no encontrada</h1>
    <p class="error-description">
        Lo sentimos, la página o el producto al que intentás acceder no existe o no se encuentra disponible.
    </p>
    <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=home" class="btn-submit" style="text-decoration: none; display: inline-block;">
            Volver al Inicio
        </a>
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=productos" class="btn-cancel" style="text-decoration: none; display: inline-block;">
            Ver Catálogo
        </a>
    </div>
</div>