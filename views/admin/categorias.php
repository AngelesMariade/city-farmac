<?php
$pageTitle = "Gestión de Categorías - Admin";

$categorias_admin = [
    ['id' => 1, 'nombre' => 'Cuidado de la Piel', 'padre' => null, 'activo' => true],
    ['id' => 2, 'nombre' => 'Facial', 'padre' => 'Cuidado de la Piel', 'activo' => true],
    ['id' => 3, 'nombre' => 'Protectores Solares', 'padre' => 'Cuidado de la Piel', 'activo' => true],
    ['id' => 4, 'nombre' => 'Perfumería', 'padre' => null, 'activo' => true],
    ['id' => 5, 'nombre' => 'Perfumes Importados', 'padre' => 'Perfumería', 'activo' => false],
];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>📁 Gestión de Categorías</h1>
</div>

<div class="catalog-layout" style="grid-template-columns: 320px 1fr; margin: 0;">
    <!-- Formulario Nueva/Editar Categoría -->
    <div class="form-card" style="margin: 0; padding: 1.5rem;">
        <h3>Crear / Editar Categoría</h3>
        <br>
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Categoría guardada (Simulación)');">
            <div class="form-group">
                <label for="cat-nombre">Nombre de Categoría <span style="color: red;">*</span></label>
                <input type="text" id="cat-nombre" name="nombre" class="form-control" required placeholder="Ej: Maquillaje">
            </div>

            <div class="form-group">
                <label for="cat-padre">Categoría Padre (Opcional)</label>
                <select id="cat-padre" name="padre_id" class="form-control">
                    <option value="">-- Ninguna (Categoría Principal) --</option>
                    <option value="1">Cuidado de la Piel</option>
                    <option value="4">Perfumería</option>
                </select>
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">Guardar Categoría</button>
        </form>
    </div>

    <!-- Tabla de Categorías -->
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría Padre</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias_admin as $cat): ?>
                    <tr>
                        <td>#<?= $cat['id'] ?></td>
                        <td><strong><?= htmlspecialchars($cat['nombre']) ?></strong></td>
                        <td><?= $cat['padre'] ? htmlspecialchars($cat['padre']) : '<span style="color: #94a3b8;">— Principal —</span>' ?></td>
                        <td>
                            <span class="badge <?= $cat['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $cat['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <button type="button" class="btn-sm btn-edit">Modificar</button>
                            <button type="button" class="btn-sm btn-toggle" onclick="alert('Estado cambiado');">
                                <?= $cat['activo'] ? 'Inactivar' : 'Activar' ?>
                            </button>
                            <?php if (!$cat['padre']): ?>
                                <a href="<?= BASE_URL ?>index.php?page=admin-categorias&padre=<?= $cat['id'] ?>" class="btn-sm btn-view">Ver Subcategorías</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>