# City Farmac - Instancia 2 (Base de Datos & ABM)

## 🚀 Instalación y Base de Datos

1. Importar el archivo `city_farmac.sql` en tu servidor MySQL / phpMyAdmin.
2. La base creará automáticamente las tablas relacionales (`categorias`, `marcas`, `productos`, `comentarios`) y cargará los seeders obligatorios.

## ⚙️ Configuración de Conexión

- **Archivo:** `includes/conexion.php`

```php
$host = 'localhost';$db   = 'city_farmac';
$user = 'root';$pass = '';
```

URLs del Proyecto

Home Dinámica: index.php?page=home

Catálogo: index.php?page=productos

ABM Productos: index.php?page=admin-productos

ABM Categorías: index.php?page=admin-categorias

ABM Marcas: index.php?page=admin-marcas

Moderación Comentarios: index.php?page=admin-comentarios
