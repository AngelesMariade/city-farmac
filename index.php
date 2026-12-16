<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/middleware/auth.php';
require_once __DIR__ . '/controllers/auth_controller.php';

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

// Cierre de sesión
if ($page === 'admin-logout') {
    $authController = new AuthController($modelUsuario, $modelPerfil);
    $authController->logout();
}

// Carga de vistas públicas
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

// Carga de vistas de administración con verificación centralizada de acceso y permisos
if (array_key_exists($page, $adminPages)) {
    $route = $adminPages[$page];
    $authCheck = verificarAccesoAdmin($page, $route['seccion'], $modelPerfil, $modelUsuario);

    if (!$authCheck['ok']) {
        if (!empty($authCheck['redirect'])) {
            header('Location: ' . $authCheck['redirect']);
            exit;
        }

        http_response_code(403);
        require_once __DIR__ . '/includes/header.php';
        require_once __DIR__ . '/views/404.php';
        require_once __DIR__ . '/includes/footer.php';
        exit;
    }

    $authController = new AuthController($modelUsuario, $modelPerfil);

    if ($route['layout'] === 'auth') {
        require_once __DIR__ . '/' . $route['view'];
    } else {
        require_once __DIR__ . '/includes/admin_header.php';
        require_once __DIR__ . '/' . $route['view'];
        require_once __DIR__ . '/includes/admin_footer.php';
    }
    exit;
}

// Cualquier otra ruta inexistente devuelve 404
http_response_code(404);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/404.php';
require_once __DIR__ . '/includes/footer.php';
