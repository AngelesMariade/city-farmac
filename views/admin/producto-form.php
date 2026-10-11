<?php
$isEdit = isset($_GET['id']);
$pageTitle = ($isEdit ? "Modificar" : "Nuevo") . " Producto - Admin";
?>

<div style="margin-bottom: 1.5rem;">
    <a href="<?= BASE_URL ?>index.php?page=admin-productos" style="color: var(--admin-primary); text-decoration: none;">← Volver al listado de productos</a>
    <h1 style="margin-top: 0.5rem;"><?= $isEdit ? 'Modificar Producto #' . htmlspecialchars($_GET['id']) : 'Nuevo Producto' ?></h1>
</div>

<div class="form-card">
    <!--Modificar el Nombre del producto-->
    <form action="#" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); alert('Producto guardado correctamente (Simulación)'); window.location.href='<?= BASE_URL ?>index.php?page=admin-productos';">
        <div class="form-group">
            <label for="prod-nombre">Nombre del Producto <span style="color: red;">*</span></label>
            <input type="text" id="prod-nombre" name="nombre" class="form-control" value="<?= $isEdit ? 'Crema Facial Dermaglos Ultra Hidratacion dia/noche x 50 gr' : '' ?>" required>
        </div>

        <div class="form-row">
            <!--Modificar eleccion de varias marcas-->
            <div class="form-group">
                <label for="prod-marca">Marca <span style="color: red;">*</span></label>
                <select id="prod-marca" name="marca" class="form-control" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="1" <?= $isEdit ? 'selected' : '' ?>>Dermaglos</option>
                    <option value="2">Elvive</option>
                    <option value="3">Ciel</option>
                </select>
            </div>
            <!--Modificar Modelo-->
            <div class="form-group">
                <label for="prod-modelo">Modelo</label>
                <input type="text" id="prod-modelo" name="modelo" class="form-control" value="<?= $isEdit ? 'Ultra Hidratacion' : '' ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">

                <!--Modificar categoria a eleccion-->
                <label for="prod-categoria">Categoría <span style="color: red;">*</span></label>
                <select id="prod-categoria" name="categoria" class="form-control" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="1" <?= $isEdit ? 'selected' : '' ?>>Cuidado de la Piel</option>
                    <option value="2">Perfumería</option>
                    <option value="3">Cuidado Capilar</option>
                </select>
            </div>

            <div class="form-group">
                <!Modicar el precio>
                    <label for="prod-precio">Precio ($) <span style="color: red;">*</span></label>
                    <input type="number" id="prod-precio" name="precio" class="form-control" step="0.01" min="0" value="<?= $isEdit ? '25580.00' : '' ?>" required>
            </div>
        </div>

        <div class="form-group">

            <!Modificar la descripcion>

                <label for="prod-descripcion">Descripción</label>
                <textarea id="prod-descripcion" name="descripcion" class="form-control" rows="4"><?= $isEdit ? 'Hidrata en profundidad por 24 h y previene los primeros signos del envejecimiento con efecto antioxidante. De textura ultra liviana y de rápida absorción. Indicado para todo tipo de piel.' : '' ?></textarea>
        </div>

        <div class="form-group">
            <!Agregar imagen del producto>

                <label for="prod-imagen">Imagen del Producto</label>
                <input type="file" id="prod-imagen" name="imagen" class="form-control" accept="image/*">
        </div>

        <div class="form-group" style="margin-top: 1rem;">
            <label class="checkbox-label">
                <input type="checkbox" name="destacado" value="1" <?= $isEdit ? 'checked' : '' ?>>
                Marcar como **Producto Destacado** en la Home
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn-submit">Guardar Producto</button>
            <a href="<?= BASE_URL ?>index.php?page=admin-productos" class="btn-detail" style="background-color: #64748b; padding: 0.75rem 1.25rem;">Cancelar</a>
        </div>
    </form>
</div>