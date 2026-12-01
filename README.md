# City Farmac — Instancia 2

Catálogo persistido y administrable para **City Farmac** (cadena de farmacias y perfumerías), desarrollado en **PHP 8+**, **MySQL/MariaDB**, **HTML**, **CSS** y **JavaScript**, con sitio público conectado a la base de datos y panel de administración.

## Requisitos

- PHP 8.0 o superior con extensión `pdo_mysql` habilitada.
- MySQL 8+ o MariaDB.
- Servidor web local (Apache / XAMPP / Laragon / servidor embebido de PHP).

## Configuración de conexión a la base de datos

Revisá `includes/conexion.php` (por defecto configurado para entorno local):

- **Host:** `localhost`
- **Base de datos:** `city_farmac`
- **Usuario:** `root`
- **Contraseña:** `""` (vacía)
- **Charset:** `utf8mb4`

## Creación de la base y carga de datos de prueba

1. Abrí phpMyAdmin o la consola de MySQL/MariaDB.
2. Ejecutá o importá el archivo `city_farmac.sql` (crea la base `city_farmac`, las tablas `categorias`, `marcas`, `productos` y `comentarios` con sus relaciones y claves foráneas, y carga los datos de prueba: 3 categorías principales con 2 subcategorías cada una, 5 marcas, 20 productos y 30 comentarios entre aprobados y pendientes).

## Ejecución del proyecto

1. Colocá la carpeta del proyecto dentro del directorio público de tu servidor web (por ejemplo `htdocs/city-farmac` o `www/city-farmac`).
2. Accedé al sitio público desde el navegador (por ejemplo `http://localhost/city-farmac/index.php?page=home`) y al panel desde `http://localhost/city-farmac/index.php?page=admin-dashboard`.

## Entregables incluidos

- Código fuente organizado con modelos por entidad y vistas sin consultas SQL.
- Script SQL (`city_farmac.sql`) con estructura y datos de prueba.
- Diagrama Entidad-Relación (DER) en imagen o PDF.
- Historial de commits progresivos en Git sobre la Instancia 1 y este `README.md`.
