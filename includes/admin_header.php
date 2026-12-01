<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Panel de Administración - City Farmac') ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>

<body class="admin-body">
    <div class="admin-wrapper">
        <!-- Sidebar / Menú Lateral -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                🏢 City Farmac Admin
            </div>
            <ul class="admin-sidebar-menu">
                <li><a href="<?= BASE_URL ?>index.php?page=admin-dashboard" class="<?= ($page ?? '') === 'admin-dashboard' ? 'active' : '' ?>">📊 Inicio Panel</a></li>
                <li><a href="<?= BASE_URL ?>index.php?page=admin-productos" class="<?= ($page ?? '') === 'admin-productos' ? 'active' : '' ?>">📦 Productos</a></li>
                <li><a href="<?= BASE_URL ?>index.php?page=admin-categorias" class="<?= ($page ?? '') === 'admin-categorias' ? 'active' : '' ?>">📁 Categorías</a></li>
                <li><a href="<?= BASE_URL ?>index.php?page=admin-marcas" class="<?= ($page ?? '') === 'admin-marcas' ? 'active' : '' ?>">🏷️ Marcas</a></li>
                <li><a href="<?= BASE_URL ?>index.php?page=admin-comentarios" class="<?= ($page ?? '') === 'admin-comentarios' ? 'active' : '' ?>">💬 Comentarios</a></li>
                <li><a href="<?= BASE_URL ?>index.php?page=admin-usuarios" class="<?= ($page ?? '') === 'admin-usuarios' ? 'active' : '' ?>">👥 Usuarios</a></li>
                <li><a href="<?= BASE_URL ?>index.php?page=admin-perfiles" class="<?= ($page ?? '') === 'admin-perfiles' ? 'active' : '' ?>">🔐 Perfiles</a></li>
                <li style="margin-top: 2rem;"><a href="<?= BASE_URL ?>index.php?page=home" style="color: #f87171;">🌐 Ver Sitio Público</a></li>
            </ul>
        </aside>

        <!-- Contenido Principal -->
        <div class="admin-main">
            <header class="admin-navbar">
                <strong>Panel de Control</strong>
                <div>
                    <span style="margin-right: 1rem; font-size: 0.9rem;">Hola, <strong>Administrador</strong></span>
                    <a href="<?= BASE_URL ?>index.php?page=admin-login" class="btn-detail" style="background-color: #ef4444; padding: 0.4rem 0.8rem; font-size: 0.85rem;">Cerrar sesión</a>
                </div>
            </header>
            <main class="admin-content">
                <?php include __DIR__ . '/alerts.php'; ?>