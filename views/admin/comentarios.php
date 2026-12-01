<?php

/** @var Comentario $modelComentario */

$pageTitle = "Moderación de Comentarios - Admin";

$estadoParam = $_GET['estado'] ?? '';
$filtro = ($estadoParam === '1' || $estadoParam === '0') ? $estadoParam : null;
$prodId = (isset($_GET['prod']) && (int)$_GET['prod'] > 0) ? (int)$_GET['prod'] : null;

$comentarios = $modelComentario->getAllAdmin($filtro);
if ($prodId !== null) {
    $comentarios = array_values(array_filter(
        $comentarios,
        static fn($item) => (int)($item['producto_id'] ?? 0) === $prodId
    ));
}

if (!function_exists('renderStars')) {
    function renderStars(int $rating): string
    {
        $rating = max(0, min(5, $rating));
        $s = '';
        for ($i = 1; $i <= 5; $i++) {
            $s .= ($i <= $rating) ? '★' : '☆';
        }
        return $s;
    }
}

$baseFiltroUrl = BASE_URL . "index.php?page=admin-comentarios" . ($prodId !== null ? "&prod=" . $prodId : "");
?>

<div class="admin-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1>💬 Moderación de Comentarios</h1>
        <?php if ($prodId !== null): ?>
            <a href="<?= BASE_URL ?>index.php?page=admin-comentarios" class="btn-sm btn-view">Ver todos los productos</a>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../../includes/alerts.php'; ?>

    <div class="admin-toolbar" style="margin-bottom: 1.25rem; display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
        <strong>Filtrar:</strong>
        <a href="<?= $baseFiltroUrl ?>" class="btn-sm <?= $filtro === null ? 'btn-view' : '' ?>">Todos</a>
        <a href="<?= $baseFiltroUrl ?>&estado=1" class="btn-sm <?= $filtro === '1' ? 'btn-view' : '' ?>">Aprobados</a>
        <a href="<?= $baseFiltroUrl ?>&estado=0" class="btn-sm <?= $filtro === '0' ? 'btn-view' : '' ?>">Pendientes</a>
        <?php if ($prodId !== null): ?>
            <span class="badge badge-featured">Producto #<?= $prodId ?></span>
        <?php endif; ?>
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
                        <?php $aprobado = !empty($c['aprobado']); ?>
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
                                <span class="badge <?= $aprobado ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $aprobado ? 'Aprobado' : 'Pendiente' ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a
                                    href="<?= BASE_URL ?>actions/admin_actions.php?action=toggle_comentario&id=<?= (int)$c['id'] ?>"
                                    class="btn-sm <?= $aprobado ? 'btn-toggle' : 'btn-edit' ?>">
                                    <?= $aprobado ? 'Desaprobar' : 'Aprobar' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>