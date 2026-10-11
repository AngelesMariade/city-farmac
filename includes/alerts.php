<?php

/**
 * Componente Reutilizable de Alertas (Éxito / Error)
 * Se puede invocar directamente definiendo $alertType y $alertMessage antes de incluirlo,
 * o mediante parámetros GET en la URL (?status=success&msg=...).
 */
$status = $alertType ?? $_GET['status'] ?? null;
$message = $alertMessage ?? $_GET['msg'] ?? null;

if ($status && $message):
    $class = ($status === 'success') ? 'alert-success' : 'alert-error';
    $icon = ($status === 'success') ? '✓' : '⚠';
?>
    <div class="alert-box <?= $class ?>" role="alert">
        <span class="alert-icon"><?= $icon ?></span>
        <div class="alert-content">
            <?= htmlspecialchars($message) ?>
        </div>
        <button type="button" class="alert-close" onclick="this.parentElement.remove();" aria-label="Cerrar aviso">&times;</button>
    </div>
<?php endif; ?>