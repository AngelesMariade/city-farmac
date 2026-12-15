<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Cargar variables de entorno desde .env si existe
$envPath = __DIR__ . '/.env';
if (is_readable($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (is_array($lines)) {
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
                continue;
            }
            $parts = explode('=', $line, 2);
            $key = trim($parts[0]);
            $val = trim($parts[1] ?? '', " \t\n\r\0\x0B\"'");
            if ($key !== '' && getenv($key) === false) {
                putenv($key . '=' . $val);
                $_ENV[$key] = $val;
            }
        }
    }
}

$envBaseUrl = $_ENV['BASE_URL'] ?? getenv('BASE_URL');
if (!empty($envBaseUrl)) {
    $cleanBase = trim($envBaseUrl, '/');
    define('BASE_URL', $cleanBase === '' ? '/' : '/' . $cleanBase . '/');
} else {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $scriptDir = rtrim($scriptDir, '/');

    if (preg_match('#/(actions|controllers)$#', $scriptDir)) {
        $scriptDir = dirname($scriptDir);
        $scriptDir = ($scriptDir === '/' || $scriptDir === '\\') ? '' : rtrim(str_replace('\\', '/', $scriptDir), '/');
    }

    $baseUrl = ($scriptDir === '' ? '' : $scriptDir) . '/';
    define('BASE_URL', $baseUrl);
}

define('DB_CONFIG', [
    'host'    => $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost',
    'dbname'  => $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'city_farmac',
    'user'    => $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root',
    'pass'    => $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '',
    'charset' => $_ENV['DB_CHARSET'] ?? getenv('DB_CHARSET') ?: 'utf8mb4',
]);

define('MAIL_CONFIG', [
    'driver'    => $_ENV['MAIL_DRIVER'] ?? getenv('MAIL_DRIVER') ?: 'log',
    'host'      => $_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?: '',
    'port'      => (int) ($_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?: 2525),
    'user'      => $_ENV['MAIL_USER'] ?? getenv('MAIL_USER') ?: '',
    'pass'      => $_ENV['MAIL_PASS'] ?? getenv('MAIL_PASS') ?: '',
    'from'      => $_ENV['MAIL_FROM'] ?? getenv('MAIL_FROM') ?: 'no-reply@cityfarmac.com',
    'from_name' => $_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'City Farmac',
    'log_path'  => __DIR__ . '/' . ltrim($_ENV['MAIL_LOG_PATH'] ?? getenv('MAIL_LOG_PATH') ?: 'storage/mails.log', '/'),
]);

require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/models/categoria.php';
require_once __DIR__ . '/models/marca.php';
require_once __DIR__ . '/models/producto.php';
require_once __DIR__ . '/models/comentario.php';
require_once __DIR__ . '/models/usuario.php';
require_once __DIR__ . '/models/perfil.php';
require_once __DIR__ . '/validators/AuthValidator.php';
require_once __DIR__ . '/validators/ComentarioValidator.php';
require_once __DIR__ . '/validators/ContactoValidator.php';
require_once __DIR__ . '/validators/CatalogoValidator.php';

$modelCategoria  = new Categoria($pdo);
$modelMarca      = new Marca($pdo);
$modelProducto   = new Producto($pdo);
$modelComentario = new Comentario($pdo);
$modelUsuario = new Usuario($pdo);
$modelPerfil  = new Perfil($pdo);


require_once __DIR__ . '/middleware/auth.php';
