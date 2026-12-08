<?php
if (!defined('DB_CONFIG')) {
    require_once __DIR__ . '/../config.php';
}

$host    = DB_CONFIG['host'] ?? 'localhost';
$db      = DB_CONFIG['dbname'] ?? 'city_farmac';
$user    = DB_CONFIG['user'] ?? 'root';
$pass    = DB_CONFIG['pass'] ?? '';
$charset = DB_CONFIG['charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log('Error de conexión a la base de datos: ' . $e->getMessage());
    throw new \PDOException('Error de conexión con la base de datos.', (int) $e->getCode());
}
