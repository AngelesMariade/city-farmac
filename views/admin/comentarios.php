<?php
$pageTitle = "Moderación de Comentarios - Admin";

$comentarios_admin = [
    [
        'id' => 101,
        'producto' => 'Crema Hidratante Facial',
        'usuario' => 'marianam@gmail.com',
        'ranking' => 5,
        'fecha' => '02/10/2026',
        'texto' => 'Excelente crema, super liviana y no deja sensación grasosa.',
        'aprobado' => true
    ],
    [
        'id' => 102,
        'producto' => 'Protector Solar SPF 50+',
        'usuario' => 'juan_perez@hotmail.com',
        'ranking' => 1,
        'fecha' => '05/10/2026',
        'texto' => 'El paquete me llegó abierto y la caja golpeada.',
        'aprobado' => false
    ],
    [
        'id' => 103,
        'producto' => 'Perfume Floral Elegance',
        'usuario' => 'caro_g@gmail.com',
        'ranking' => 4,
        'fecha' => '07/10/2026',
        'texto' => 'Aroma duradero, ideal para regalar.',
        'aprobado' => true
    ]
];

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

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>💬 Moderación de Comentarios</h1>
</div>

<div class="admin-toolbar">
    <form class="filter-form" action="#" method="GET" onsubmit="event.preventDefault();">
        <label><strong>Filtrar Estado:</strong></label>
        <select name="estado">
            <option value="">Todos los comentarios</option>
            <option value="aprobados">Aprobados (Activos)</option>
            <option value="pendientes">Pendientes / Desaprobados</option>
        </select>
        <button type="button" class="btn-sm btn-view">Filtrar</button>
    </form>
</div>

<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Usuario (Email)</th>
                <th>Ranking</th>
                <th>Comentario</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comentarios_admin as $c): ?>
                <tr>
                    <td>#<?= $c['id'] ?></td>
                    <td><strong><?= htmlspecialchars($c['producto']) ?></strong></td>
                    <td><?= htmlspecialchars($c['usuario']) ?></td>
                    <td style="color: var(--star-color); font-size: 0.95rem;"><?= renderStars($c['ranking']) ?></td>
                    <td style="max-width: 250px; font-size: 0.85rem;"><?= htmlspecialchars($c['texto']) ?></td>
                    <td><?= $c['fecha'] ?></td>
                    <td>
                        <span class="badge <?= $c['aprobado'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $c['aprobado'] ? 'Aprobado' : 'Desaprobado' ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <button type="button" class="btn-sm <?= $c['aprobado'] ? 'btn-toggle' : 'btn-edit' ?>" onclick="alert('Estado del comentario actualizado');">
                            <?= $c['aprobado'] ? 'Desaprobar' : 'Aprobar' ?>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>