<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

$page = $_GET['page'] ?? 'home';

// Rutas públicas
$publicPages = [
    'home'             => 'views/home.php',
    'productos'        => 'views/productos.php',
    'producto-detalle' => 'views/producto-detalle.php',
    'contacto'         => 'views/contacto.php',
    '404'              => 'views/404.php',
    '403'              => 'views/403.php',
];

// Rutas de administración con su clave de sección (null = solo requiere sesión iniciada)
$adminPages = [
    'admin-login'         => ['view' => 'views/admin/login.php',         'seccion' => null,          'layout' => 'auth'],
    'admin-registro'      => ['view' => 'views/admin/registro.php',      'seccion' => null,          'layout' => 'auth'],
    'admin-dashboard'     => ['view' => 'views/admin/dashboard.php',     'seccion' => null,          'layout' => 'admin'],
    'admin-productos'     => ['view' => 'views/admin/productos.php',     'seccion' => 'productos',   'layout' => 'admin'],
    'admin-producto-form' => ['view' => 'views/admin/producto-form.php', 'seccion' => 'productos',   'layout' => 'admin'],
    'admin-categorias'    => ['view' => 'views/admin/categorias.php',    'seccion' => 'categorias',  'layout' => 'admin'],
    'admin-marcas'        => ['view' => 'views/admin/marcas.php',        'seccion' => 'marcas',      'layout' => 'admin'],
    'admin-comentarios'   => ['view' => 'views/admin/comentarios.php',   'seccion' => 'comentarios', 'layout' => 'admin'],
    'admin-usuarios'      => ['view' => 'views/admin/usuarios.php',      'seccion' => 'usuarios',    'layout' => 'admin'],
    'admin-perfiles'      => ['view' => 'views/admin/perfiles.php',      'seccion' => 'perfiles',    'layout' => 'admin'],
];

if (array_key_exists($page, $publicPages)) {
    if ($page === '404') {
        http_response_code(404);
    } elseif ($page === '403') {
        http_response_code(403);
    }

    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/' . $publicPages[$page];
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if (array_key_exists($page, $adminPages)) {
    $route = $adminPages[$page];

    // En el próximo paso conectamos acá:
    // 1. Si no es admin-login / admin-registro y no hay sesión activa -> redirigir a index.php?page=admin-login
    // 2. Si el usuario está inactivo o sin perfil -> cerrar sesión / denegar acceso
    // 3. Si $route['seccion'] no está permitida en el perfil del usuario -> http_response_code(403) y vista 403

    if ($route['layout'] === 'auth') {
        require_once __DIR__ . '/' . $route['view'];
    } else {
        require_once __DIR__ . '/includes/admin_header.php';
        require_once __DIR__ . '/' . $route['view'];
        require_once __DIR__ . '/includes/admin_footer.php';
    }
    exit;
}

http_response_code(404);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/404.php';
require_once __DIR__ . '/includes/footer.php';
