<?php

/** @var Comentario $modelComentario */

$pageTitle = "Moderación de Comentarios - Admin";

$estadoParam = $_GET['estado'] ?? '';
$filtro = ($estadoParam === '1' || $estadoParam === '0') ? $estadoParam : null;
$comentarios = $modelComentario->getAllAdmin($filtro);

if (!function_exists('renderStars')) {
    function renderStars(int $rating): string
    {
        $s = '';
        for ($i = 1; $i <= 5; $i++) {
            $s .= ($i <= $rating) ? '★' : '☆';
        }
        return $s;
    }
}
?>

<div class="admin-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1>💬 Moderación de Comentarios</h1>
    </div>

    <?php include __DIR__ . '/../../includes/alerts.php'; ?>

    <div class="admin-toolbar" style="margin-bottom: 1.25rem; display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
        <strong>Filtrar:</strong>
        <a href="<?= BASE_URL ?>index.php?page=admin-comentarios" class="btn-sm <?= $filtro === null ? 'btn-view' : '' ?>">Todos</a>
        <a href="<?= BASE_URL ?>index.php?page=admin-comentarios&estado=1" class="btn-sm <?= $filtro === '1' ? 'btn-view' : '' ?>">Aprobados</a>
        <a href="<?= BASE_URL ?>index.php?page=admin-comentarios&estado=0" class="btn-sm <?= $filtro === '0' ? 'btn-view' : '' ?>">Pendientes</a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Email</th>
                    <th>Ranking</th>
                    <th>Comentario</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($comentarios)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">No hay comentarios para el filtro seleccionado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($comentarios as $c): ?>
                        <tr>
                            <td>#<?= (int)$c['id'] ?></td>
                            <td><strong><?= htmlspecialchars($c['producto_nombre']) ?></strong></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td style="color: var(--star-color, #f59e0b); font-size: 0.95rem;">
                                <?= renderStars((int)$c['ranking']) ?> (<?= (int)$c['ranking'] ?>/5)
                            </td>
                            <td style="max-width: 280px; font-size: 0.85rem;"><?= htmlspecialchars($c['comentario']) ?></td>
                            <td><?= htmlspecialchars($c['fecha_creacion']) ?></td>
                            <td>
                                <span class="badge <?= !empty($c['aprobado']) ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= !empty($c['aprobado']) ? 'Aprobado' : 'Pendiente' ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a
                                    href="<?= BASE_URL ?>actions/admin_actions.php?action=toggle_comentario&id=<?= (int)$c['id'] ?>"
                                    class="btn-sm <?= !empty($c['aprobado']) ? 'btn-toggle' : 'btn-edit' ?>">
                                    <?= !empty($c['aprobado']) ? 'Desaprobar' : 'Aprobar' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>