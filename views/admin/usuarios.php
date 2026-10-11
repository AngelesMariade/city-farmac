<?php
$pageTitle = "Gestión de Usuarios - Admin";

$usuarios_admin = [
    ['id' => 1, 'nombre' => 'Admin Principal', 'email' => 'admin@cityfarmac.com', 'perfil' => 'Administrador', 'activo' => true],
    ['id' => 2, 'nombre' => 'Laura Gómez', 'email' => 'lgomez@cityfarmac.com', 'perfil' => 'Editor de Catálogo', 'activo' => true],
    ['id' => 3, 'nombre' => 'Martín Rossi', 'email' => 'mrossi@cityfarmac.com', 'perfil' => 'Moderador de Opiniones', 'activo' => false],
];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h1>👥 Gestión de Usuarios</h1>
</div>

<div class="catalog-layout" style="grid-template-columns: 340px 1fr; margin: 0;">
    <!-- Formulario Crear/Editar Usuario -->
    <div class="form-card" style="margin: 0; padding: 1.5rem;">
        <h3>Crear / Editar Usuario</h3>
        <br>
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Usuario guardado correctamente (Simulación)');">
            <div class="form-group">
                <label for="usr-nombre">Nombre Completo <span style="color: red;">*</span></label>
                <input type="text" id="usr-nombre" name="nombre" class="form-control" required placeholder="Ej: Roberto Sánchez">
            </div>

            <div class="form-group">
                <label for="usr-email">Correo Electrónico <span style="color: red;">*</span></label>
                <input type="email" id="usr-email" name="email" class="form-control" required placeholder="usuario@cityfarmac.com">
            </div>

            <div class="form-group">
                <label for="usr-pass">Contraseña <span style="color: red;">*</span></label>
                <input type="password" id="usr-pass" name="password" class="form-control" required placeholder="••••••••">
            </div>

            <div class="form-group">
                <label for="usr-perfil">Perfil / Rol <span style="color: red;">*</span></label>
                <select id="usr-perfil" name="perfil_id" class="form-control" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="1">Administrador Total</option>
                    <option value="2">Editor de Catálogo</option>
                    <option value="3">Moderador de Opiniones</option>
                </select>
            </div>

            <button type="submit" class="btn-submit" style="width: 100%;">Guardar Usuario</button>
        </form>
    </div>

    <!-- Tabla de Usuarios -->
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Perfil</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios_admin as $u): ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge" style="background-color: #e2e8f0; color: #334155;"><?= htmlspecialchars($u['perfil']) ?></span></td>
                        <td>
                            <span class="badge <?= $u['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <button type="button" class="btn-sm btn-edit">Modificar</button>
                            <button type="button" class="btn-sm btn-toggle" onclick="alert('Estado del usuario actualizado');">
                                <?= $u['activo'] ? 'Inactivar' : 'Activar' ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>