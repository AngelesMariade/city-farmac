<?php
$pageTitle = "Gestión de Marcas - Admin";

$marcas_admin = [
    ['id' => 1, 'nombre' => 'Dermaglos', 'activo' => true],
    ['id' => 2, 'nombre' => 'Dermaglos', 'activo' => true],
    ['id' => 3, 'nombre' => 'Ciel', 'activo' => true],
    ['id' => 4, 'nombre' => 'Roemmers', 'activo' => false],
];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>🏷️ Gestión de Marcas</h1>
</div>

<div class="catalog-layout" style="grid-template-columns: 320px 1fr; margin: 0;">
    <!-- Formulario Nueva/Editar Marca -->
    <div class="form-card" style="margin: 0; padding: 1.5rem;">
        <h3>Crear / Editar Marca</h3>
        <br>
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Marca guardada (Simulación)');">
            <div class="form-group">
                <label for="marca-nombre">Nombre de Marca <span style="color: red;">*</span></label>
                <input type="text" id="marca-nombre" name="nombre" class="form-control" required placeholder="Ej: Nivea">
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">Guardar Marca</button>
        </form>
    </div>

    <!-- Tabla de Marcas -->
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de Marca</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($marcas_admin as $m): ?>
                    <tr>
                        <td>#<?= $m['id'] ?></td>
                        <td><strong><?= htmlspecialchars($m['nombre']) ?></strong></td>
                        <td>
                            <span class="badge <?= $m['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $m['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <button type="button" class="btn-sm btn-edit">Modificar</button>
                            <button type="button" class="btn-sm btn-toggle" onclick="alert('Estado cambiado');">
                                <?= $m['activo'] ? 'Inactivar' : 'Activar' ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>