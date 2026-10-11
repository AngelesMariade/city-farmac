<?php
$pageTitle = "Inicio del Panel - City Farmac";
?>

<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 1.8rem; color: #0f172a; margin-bottom: 0.5rem;">Bienvenido al Panel de Gestión</h1>
    <p style="color: #64748b;">Desde aquí podés administrar todo el catálogo de productos, categorías, marcas, opiniones de clientes y permisos de usuarios.</p>
</div>

<div class="dashboard-grid">
    <a href="<?= BASE_URL ?>index.php?page=admin-productos" class="dash-card">
        <span class="dash-card-icon">📦</span>
        <span class="dash-card-title">Productos</span>
        <span class="dash-card-desc">Alta, modificación, activación y filtros por categoría.</span>
    </a>

    <a href="<?= BASE_URL ?>index.php?page=admin-categorias" class="dash-card">
        <span class="dash-card-icon">📁</span>
        <span class="dash-card-title">Categorías</span>
        <span class="dash-card-desc">Gestión de categorías principales y subcategorías.</span>
    </a>

    <a href="<?= BASE_URL ?>index.php?page=admin-marcas" class="dash-card">
        <span class="dash-card-icon">🏷️</span>
        <span class="dash-card-title">Marcas</span>
        <span class="dash-card-desc">Administración del catálogo de marcas.</span>
    </a>

    <a href="<?= BASE_URL ?>index.php?page=admin-comentarios" class="dash-card">
        <span class="dash-card-icon">💬</span>
        <span class="dash-card-title">Comentarios</span>
        <span class="dash-card-desc">Aprobación y moderación de comentarios de clientes.</span>
    </a>

    <a href="<?= BASE_URL ?>index.php?page=admin-usuarios" class="dash-card">
        <span class="dash-card-icon">👥</span>
        <span class="dash-card-title">Usuarios</span>
        <span class="dash-card-desc">Gestión de usuarios administradores.</span>
    </a>

    <a href="<?= BASE_URL ?>index.php?page=admin-perfiles" class="dash-card">
        <span class="dash-card-icon">🔐</span>
        <span class="dash-card-title">Perfiles y Permisos</span>
        <span class="dash-card-desc">Asignación de roles y accesos a secciones.</span>
    </a>
</div>