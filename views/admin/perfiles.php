<?php
$pageTitle = "Perfiles y Permisos - Admin";

$perfiles_admin = [
    ['id' => 1, 'nombre' => 'Administrador Total', 'secciones' => ['Productos', 'Categorías', 'Marcas', 'Comentarios', 'Usuarios', 'Perfiles'], 'activo' => true],
    ['id' => 2, 'nombre' => 'Editor de Catálogo', 'secciones' => ['Productos', 'Categorías', 'Marcas'], 'activo' => true],
    ['id' => 3, 'nombre' => 'Moderador de Opiniones', 'secciones' => ['Comentarios'], 'activo' => true],
];

$secciones_panel = [
    'productos' => 'Productos',
    'categorias' => 'Categorías',
    'marcas' => 'Marcas',
    'comentarios' => 'Comentarios',
    'usuarios' => 'Usuarios',
    'perfiles' => 'Perfiles y Permisos'
];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>🔐 Perfiles y Asignación de Permisos</h1>
</div>

<div class="catalog-layout" style="grid-template-columns: 360px 1fr; margin: 0;">
    <!-- Formulario Crear/Editar Perfil -->
    <div class="form-card" style="margin: 0; padding: 1.5rem;">
        <h3>Crear / Editar Perfil</h3>
        <br>
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Perfil y accesos guardados (Simulación)');">
            <div class="form-group">
                <label for="perf-nombre">Nombre del Perfil <span style="color: red;">*</span></label>
                <input type="text" id="perf-nombre" name="nombre" class="form-control" required placeholder="Ej: Gestor de Stock">
            </div>

            <div class="form-group">
                <label><strong>Accesos a Secciones del Panel:</strong></label>
                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.5rem; background: var(--bg-light); padding: 0.75rem; border-radius: 4px;">
                    <?php foreach ($secciones_panel as $key => $label): ?>
                        <label class="checkbox-label" style="font-size: 0.9rem;">
                            <input type="checkbox" name="secciones[]" value="<?= $key ?>" checked>
                            <?= $label ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">Guardar Perfil</button>
        </form>
    </div>

    <!-- Tabla de Perfiles -->
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Perfil</th>
                    <th>Secciones con Acceso</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perfiles_admin as $p): ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
                        <td>
                            <div style="display: flex; gap: 0.25rem; flex-wrap: wrap;">
                                <?php foreach ($p['secciones'] as $sec): ?>
                                    <span class="badge" style="background-color: #e0f2fe; color: #0369a1;"><?= htmlspecialchars($sec) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?= $p['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $p['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <button type="button" class="btn-sm btn-edit">Modificar</button>
                            <button type="button" class="btn-sm btn-toggle" onclick="alert('Estado del perfil actualizado');">
                                <?= $p['activo'] ? 'Inactivar' : 'Activar' ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>