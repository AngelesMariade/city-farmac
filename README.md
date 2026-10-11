# City Farmac - Proyecto Producción Web

Este proyecto corresponde al desarrollo maquetado y estructurado en PHP del sitio web y panel de administración para la farmacia y perfumería **City Farmac**.

## 1. Cómo abrir / levantar el proyecto

1. **Requisitos previos:**
   - Servidor local PHP (XAMPP, WAMP, Laragon o servidor integrado de PHP).
   - Navegador web moderno (Chrome, Edge, Firefox, etc.).

2. **Pasos de instalación:**
   - Copiar la carpeta del proyecto `city-farmac` dentro del directorio servidor de tu entorno local:
     - En **XAMPP**: `C:/xampp/htdocs/city-farmac`
     - En **WAMP**: `C:/wamp64/www/city-farmac`
   - Iniciar el módulo de **Apache** desde el panel de control de XAMPP / WAMP.
   - Abrir el navegador e ingresar a la dirección local:
     ```text
     http://localhost/city-farmac/index.php
     ```

> **Alternativa sin XAMPP (Servidor integrado de PHP):**
> Abrir la consola en la raíz de la carpeta `city-farmac` y ejecutar:
> `php -S localhost:8000`
> Luego ingresar a `http://localhost:8000/index.php` en el navegador.

---

## 2. Dónde se configura la Ruta Base (`BASE_URL`)

La ruta base del proyecto se calcula dinámicamente o se ajusta en el archivo de configuración central:

- **Archivo:** `config.php` (ubicado en la raíz del proyecto).
- **Constante:** `BASE_URL`

```php
// config.php
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = rtrim($scriptName, '/') . '/';
define('BASE_URL', $baseUrl);
```
