<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

$page = $_GET['page'] ?? 'home';

// Definición de vistas disponibles
$publicPages = [
    'home' => 'views/home.php',
    'productos' => 'views/productos.php',
    'producto-detalle' => 'views/producto-detalle.php',
    'contacto' => 'views/contacto.php',
];

$adminPages = [
    'admin-login' => 'views/admin/login.php',
    'admin-registro' => 'views/admin/registro.php',
    'admin-dashboard' => 'views/admin/dashboard.php',
    'admin-productos' => 'views/admin/productos.php',
    'admin-producto-form' => 'views/admin/producto-form.php',
    'admin-categorias' => 'views/admin/categorias.php',
    'admin-marcas' => 'views/admin/marcas.php',
    'admin-comentarios' => 'views/admin/comentarios.php',
    'admin-usuarios' => 'views/admin/usuarios.php',
    'admin-perfiles' => 'views/admin/perfiles.php',
];

// Carga de la vista correspondiente
if (array_key_exists($page, $publicPages)) {
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/' . $publicPages[$page];
    require_once __DIR__ . '/includes/footer.php';
} elseif (array_key_exists($page, $adminPages)) {
    if (in_array($page, ['admin-login', 'admin-registro'], true)) {
        require_once __DIR__ . '/' . $adminPages[$page];
    } else {
        require_once __DIR__ . '/includes/admin_header.php';
        require_once __DIR__ . '/' . $adminPages[$page];
        require_once __DIR__ . '/includes/admin_footer.php';
    }
} else {
    header("HTTP/1.0 404 Not Found");
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/views/404.php';
    require_once __DIR__ . '/includes/footer.php';
}
