<?php

/**
 * Componente Reutilizable de Alertas (Éxito / Error)
 * Se puede invocar directamente definiendo $alertType y $alertMessage antes de incluirlo,
 * o mediante parámetros GET en la URL (?status=success&msg=...).
 */
$rawStatus = $alertType ?? ($_GET['status'] ?? null);
$rawMessage = $alertMessage ?? ($_GET['msg'] ?? null);

$status = is_string($rawStatus) ? trim($rawStatus) : '';
$message = is_string($rawMessage) ? trim($rawMessage) : '';

if ($status !== '' && $message !== '' && in_array($status, ['success', 'error'], true)):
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
<?php
endif;

unset($rawStatus, $rawMessage, $status, $message, $class, $icon);
