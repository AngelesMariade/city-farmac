<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'City Farmac - Farmacia & Perfumería') ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>

<body>
    <header class="main-header">
        <div class="container">
            <a href="<?= BASE_URL ?>index.php?page=home" class="logo">
                <strong>City Farmac</strong>
            </a>
            <nav class="main-nav">
                <ul>
                    <li><a href="<?= BASE_URL ?>index.php?page=home">Inicio</a></li>
                    <li><a href="<?= BASE_URL ?>index.php?page=productos">Productos</a></li>
                    <li><a href="<?= BASE_URL ?>index.php?page=contacto">Contacto</a></li>
                    <li><a href="<?= BASE_URL ?>index.php?page=admin-login" class="btn-admin">Acceso Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">