<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');

if (preg_match('#/actions$#', $scriptDir)) {
    $scriptDir = dirname($scriptDir);
    $scriptDir = ($scriptDir === '/' || $scriptDir === '\\') ? '' : rtrim(str_replace('\\', '/', $scriptDir), '/');
}

$baseUrl = ($scriptDir === '' ? '' : $scriptDir) . '/';
define('BASE_URL', $baseUrl);

require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/models/Categoria.php';
require_once __DIR__ . '/models/Marca.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/models/Comentario.php';

$modelCategoria  = new Categoria($pdo);
$modelMarca      = new Marca($pdo);
$modelProducto   = new Producto($pdo);
$modelComentario = new Comentario($pdo);
