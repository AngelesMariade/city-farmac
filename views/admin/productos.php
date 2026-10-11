<?php
$pageTitle = "Gestión de Productos - Admin";

$productos_admin = [
    ['id' => 1, 'nombre' => 'Crema Facial Dermaglos Ultra Hidratacion dia/noche x 50 gr', 'categoria' => 'Cuidado de la Piel', 'subcategoria' => 'Facial', 'marca' => 'Dermaglos', 'precio' => 25800, 'destacado' => true, 'activo' => true],
    ['id' => 2, 'nombre' => 'Protector Solar FPS 50 Emulsion x 250 ml', 'categoria' => 'Cuidado de la Piel', 'subcategoria' => 'Protectores Solares', 'marca' => 'Dermaglos', 'precio' => 24960, 'destacado' => true, 'activo' => true],
    ['id' => 3, 'nombre' => 'Perfume Ciel Love x 30 ml', 'categoria' => 'Perfumería', 'subcategoria' => 'Importados', 'marca' => 'Ciel', 'precio' => 26400, 'destacado' => false, 'activo' => true],
    ['id' => 4, 'nombre' => 'Shampoo Reparación Intensa', 'categoria' => 'Cuidado Capilar', 'subcategoria' => 'Shampoos', 'marca' => 'Sedal', 'precio' => 8400, 'destacado' => false, 'activo' => false],
];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>📦 Gestión de Productos</h1>
    <a href="<?= BASE_URL ?>index.php?page=admin-producto-form" class="btn-submit" style="text-decoration: none; padding: 0.6rem 1.2rem; font-size: 0.9rem;">+ Nuevo Producto</a>
</div>

<div class="admin-toolbar">
    <form class="filter-form" action="#" method="GET" onsubmit="event.preventDefault();">
        <label><strong>Filtrar:</strong></label>
        <select name="categoria">
            <option value="">Todas las Categorías</option>
            <option value="piel">Cuidado de la Piel</option>
            <option value="perfumeria">Perfumería</option>
            <option value="capilar">Cuidado Capilar</option>
        </select>

        <select name="subcategoria">
            <option value="">Todas las Subcategorías</option>
            <option value="facial">Facial</option>
            <option value="solares">Protectores Solares</option>
            <option value="importados">Importados</option>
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
                <th>Categoría / Subcategoría</th>
                <th>Marca</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos_admin as $p): ?>
                <tr>
                    <td>#<?= $p['id'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                        <?php if ($p['destacado']): ?>
                            <span class="badge badge-featured">★ Destacado</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['categoria']) ?> &gt; <?= htmlspecialchars($p['subcategoria']) ?></td>
                    <td><?= htmlspecialchars($p['marca']) ?></td>
                    <td>$<?= number_format($p['precio'], 2, ',', '.') ?></td>
                    <td>
                        <span class="badge <?= $p['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $p['activo'] ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="<?= BASE_URL ?>index.php?page=admin-producto-form&id=<?= $p['id'] ?>" class="btn-sm btn-edit">Modificar</a>
                        <button type="button" class="btn-sm btn-toggle" onclick="alert('Estado cambiado simuladamente');">
                            <?= $p['activo'] ? 'Inactivar' : 'Activar' ?>
                        </button>
                        <a href="<?= BASE_URL ?>index.php?page=admin-comentarios&prod=<?= $p['id'] ?>" class="btn-sm btn-view">Ver Comentarios</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>