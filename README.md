# City Farmac — Instancia 2

Catálogo persistido y administrable para **City Farmac** (cadena de farmacias y perfumerías), desarrollado en **PHP 8+**, **MySQL/MariaDB**, **HTML**, **CSS** y **JavaScript**, con sitio público conectado a la base de datos y panel de administración.

## Requisitos

- PHP 8.0 o superior con extensión `pdo_mysql` habilitada.
- MySQL 8+ o MariaDB.
- Servidor web local (Apache / XAMPP /visual /  PHP).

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
# City Farmac

Aplicación web en PHP (PDO + MySQL) para el catálogo de farmacia y perfumería y su panel de administración, desarrollada en etapas (Instancias 1, 2 y 3).

## Arquitectura y Capas

- `index.php`: Enrutador centralizado de vistas públicas y del panel de administración, con control de acceso por sección.
- `config.php` e `includes/conexion.php`: Configuración por entorno (`.env` / variables de entorno) y conexión PDO.
- `models/`: Acceso a datos (`Producto`, `Categoria`, `Marca`, `Comentario`, `Usuario`, `Perfil`).
- `controllers/`: Lógica de autenticación, usuarios y perfiles.
- `services/`: Lógica de negocio y notificaciones (`MailService`, `ComentarioService`, `ContactoService`).
- `middleware/auth.php`: Manejo de sesión, CSRF (`csrfInput()`, `validarCsrf()`) y permisos por sección (`tienePermisoSeccion()`, `verificarAccesoAdmin()`).
- `actions/admin_actions.php`: Procesamiento de altas, ediciones, cambios de estado y subida segura de imágenes en el panel.
- `views/`: Vistas públicas (`home`, `productos`, `producto-detalle`, `contacto`, `login`, `registro`, `404`) y vistas de administración (`admin/*`).

## Configuración de Entorno

1. Importar el script SQL de la base de datos y los seeders correspondientes.
2. Copiar `.env.example` a `.env` (si aplica) y configurar credenciales de base de datos, `BASE_URL` y parámetros de correo.
3. Verificar que `.env` y `storage/mails.log` estén incluidos en `.gitignore`.

## Perfiles y Credenciales de Prueba

Documentar acá los perfiles cargados en el seeder (por ejemplo: Administrador, Moderador, Editor/Operador) y los usuarios de prueba con sus respectivos correos y contraseñas de entorno local.