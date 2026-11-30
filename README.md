# City Farmac — Trabajo Práctico de Producción Web (Instancia 2)

Aplicación web para la cadena de farmacias y perfumerías **City Farmac**, evolucionada desde el maquetado inicial hacia una arquitectura dinámica con persistencia en **MySQL mediante PDO**, separación de responsabilidades, ABMs funcionales, moderación de comentarios y control de versiones con **Git**.

---

## 🛠️ Tecnologías Utilizadas

- **Lenguaje de servidor:** PHP 8+
- **Base de datos:** MySQL / MariaDB con acceso mediante **PDO** y sentencias preparadas
- **Maquetación y Estilos:** HTML5, CSS3 (CSS Grid, Flexbox, variables CSS)
- **Scripts del cliente:** JavaScript Vanilla y validaciones de formulario
- **Control de versiones:** Git

---

## 🏗️ Arquitectura y Estructura del Proyecto

- `config.php`: Configuración general de la aplicación, cálculo dinámico de `BASE_URL` y manejo de sesión.
- `index.php`: Enrutador centralizado de vistas públicas y del panel de administración.
- `includes/conexion.php`: Conexión a MySQL utilizando `PDO` con sentencias preparadas.
- `includes/alerts.php`: Componente reutilizable para mostrar mensajes de éxito y error.
- `models/`: Clases orientadas a objetos (`Categoria`, `Marca`, `Producto`, `Comentario`, etc.) con consultas preparadas (sin concatenación directa de datos del usuario).
- `actions/admin_actions.php`: Procesamiento de altas, modificaciones, cambios de estado y moderación desde el panel administrativo.
- `views/`: Vistas públicas (`home.php`, `producto-detalle.php`, etc.) sin SQL directo y vistas de administración (`views/admin/`).
- `assets/`: Estilos, scripts y recursos gráficos/imágenes de productos.
- `city_farmac.sql`: Script de estructura relacional y datos de la base de datos.

---

## 🗄️ Base de Datos y Reglas de Negocio

- **Estructura relacional (`city_farmac.sql`):** Tablas para `categorias` (autorreferenciada mediante `categoria_padre_id` para subcategorías), `marcas`, `productos` y `comentarios`, con claves foráneas y estados de activación (`activo` / baja lógica).
- **Visibilidad pública:** Se muestran públicamente únicamente los elementos activos considerando el estado del producto, su marca, su categoría y su categoría padre; las entidades inexistentes o inactivas redirigen a `404`.
- **Ranking promedio:** Calculado dinámicamente a partir de los comentarios aprobados (`aprobado = 1`).
- **Consultas seguras:** Todas las operaciones con la base de datos utilizan sentencias preparadas (`prepare` y `execute`).

---

## 📋 Funcionalidades Implementadas

- **Catálogo público y detalle de producto:** Visualización dinámica, validación de existencia/estado y calificación promedio según comentarios aprobados.
- **ABM de Categorías y Subcategorías:** Listado de categorías principales y acceso a subcategorías en la misma tabla (`?padre=ID`), alta con padre opcional, modificación, activar/inactivar, validación de nombre obligatorio y único dentro del mismo padre, mensajes de éxito/error y conservación de datos ingresados ante errores de validación.
- **ABM de Productos:** Alta y modificación con validaciones de campos obligatorios y carga/validación de imágenes, junto con cambio de estado.
- **ABM / Moderación de Comentarios:** Gestión y moderación de comentarios.

---

## ⚙️ Configuración de la Ruta Base (`BASE_URL`)

Para asegurar rutas autónomas sin importar la carpeta o el puerto donde se ejecute el proyecto, la URL base se calcula automáticamente en `config.php`:

```php
// config.php
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = rtrim($scriptName, '/') . '/';
define('BASE_URL', $baseUrl);
```
