<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../validators/CatalogoValidator.php';

$action = $_GET['action'] ?? '';

function redirectWithMsg(string $url, string $status, string $msg): void
{
    $sep = (strpos($url, '?') !== false) ? '&' : '?';
    header("Location: " . $url . $sep . "status=" . urlencode($status) . "&msg=" . urlencode($msg));
    exit;
}

function exigirPermisoAction(string $seccion, Perfil $modelPerfil, Usuario $modelUsuario, string $fallbackUrl): void
{
    $authCheck = verificarAccesoAdmin('admin-dashboard', $seccion, $modelPerfil, $modelUsuario);
    if (!$authCheck['ok']) {
        if (!empty($authCheck['redirect'])) {
            header('Location: ' . $authCheck['redirect']);
            exit;
        }
        redirectWithMsg($fallbackUrl, 'error', 'No tenés permisos para realizar esta acción.');
    }
}

function obtenerTokenCsrfAction(): ?string
{
    return $_POST['_csrf_token'] ?? $_GET['_csrf_token'] ?? null;
}

// ALTA / EDITAR CATEGORÍA
if ($action === 'guardar_categoria') {
    exigirPermisoAction('categorias', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-categorias');

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $nombre = trim((string)($_POST['nombre'] ?? ''));
    $padre_id = !empty($_POST['categoria_padre_id']) ? (int)$_POST['categoria_padre_id'] : null;

    if ($id && $padre_id === $id) {
        $padre_id = null;
    }

    $redirectBase = BASE_URL . "index.php?page=admin-categorias" . ($id ? "&editar=" . $id : "");
    $oldData = [
        'id' => $id,
        'nombre' => $nombre,
        'categoria_padre_id' => $padre_id,
    ];

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        $_SESSION['old_categoria'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'El token de seguridad expiró o es inválido. Recargá e intentá de nuevo.');
    }

    $erroresCategoria = CatalogoValidator::validarCategoria([
        'nombre' => $nombre,
    ]);
    if (!empty($erroresCategoria)) {
        $_SESSION['old_categoria'] = $oldData;
        redirectWithMsg($redirectBase, 'error', $erroresCategoria[0]);
    }

    if ($padre_id !== null && !$modelCategoria->getById($padre_id)) {
        $_SESSION['old_categoria'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'La categoría padre seleccionada no existe.');
    }

    if ($modelCategoria->existeNombre($nombre, $padre_id, $id)) {
        $_SESSION['old_categoria'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'Ya existe una categoría con ese nombre dentro del mismo padre.');
    }

    $ok = $id
        ? $modelCategoria->actualizar($id, $nombre, $padre_id)
        : $modelCategoria->crear($nombre, $padre_id);

    if (!$ok) {
        $_SESSION['old_categoria'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'No se pudo guardar la categoría.');
    }

    unset($_SESSION['old_categoria']);
    redirectWithMsg(BASE_URL . "index.php?page=admin-categorias", 'success', 'Categoría guardada con éxito.');
}

// TOGGLE CATEGORÍA
if ($action === 'toggle_categoria') {
    exigirPermisoAction('categorias', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-categorias');

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-categorias", 'error', 'Token de seguridad inválido.');
    }

    $id = (int)($_REQUEST['id'] ?? 0);
    if ($id > 0 && $modelCategoria->toggleEstado($id)) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-categorias", 'success', 'Estado actualizado.');
    }
    redirectWithMsg(BASE_URL . "index.php?page=admin-categorias", 'error', 'No se pudo actualizar el estado de la categoría.');
}

// ALTA / EDITAR MARCA
if ($action === 'guardar_marca') {
    exigirPermisoAction('marcas', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-marcas');

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $nombre = trim((string)($_POST['nombre'] ?? ''));

    $redirectBase = BASE_URL . "index.php?page=admin-marcas" . ($id ? "&editar=" . $id : "");
    $oldData = [
        'id' => $id,
        'nombre' => $nombre,
    ];

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        $_SESSION['old_marca'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'El token de seguridad expiró o es inválido. Recargá e intentá de nuevo.');
    }

    $erroresMarca = CatalogoValidator::validarMarca([
        'nombre' => $nombre,
    ]);
    if (!empty($erroresMarca)) {
        $_SESSION['old_marca'] = $oldData;
        redirectWithMsg($redirectBase, 'error', $erroresMarca[0]);
    }

    if ($modelMarca->existeNombre($nombre, $id)) {
        $_SESSION['old_marca'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'Ya existe una marca con ese nombre.');
    }

    $ok = $id
        ? $modelMarca->actualizar($id, $nombre)
        : $modelMarca->crear($nombre);

    if (!$ok) {
        $_SESSION['old_marca'] = $oldData;
        redirectWithMsg($redirectBase, 'error', 'No se pudo guardar la marca.');
    }

    unset($_SESSION['old_marca']);
    redirectWithMsg(BASE_URL . "index.php?page=admin-marcas", 'success', 'Marca guardada con éxito.');
}

// TOGGLE MARCA
if ($action === 'toggle_marca') {
    exigirPermisoAction('marcas', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-marcas');

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-marcas", 'error', 'Token de seguridad inválido.');
    }

    $id = (int)($_REQUEST['id'] ?? 0);
    if ($id > 0 && $modelMarca->toggleEstado($id)) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-marcas", 'success', 'Estado de marca actualizado.');
    }
    redirectWithMsg(BASE_URL . "index.php?page=admin-marcas", 'error', 'No se pudo actualizar el estado de la marca.');
}

// TOGGLE PRODUCTO
if ($action === 'toggle_producto') {
    exigirPermisoAction('productos', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-productos');

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-productos", 'error', 'Token de seguridad inválido.');
    }

    $id = (int)($_REQUEST['id'] ?? 0);
    if ($id > 0 && $modelProducto->toggleEstado($id)) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-productos", 'success', 'Estado de producto actualizado.');
    }
    redirectWithMsg(BASE_URL . "index.php?page=admin-productos", 'error', 'No se pudo actualizar el estado del producto.');
}

// MODERAR COMENTARIO
if ($action === 'toggle_comentario') {
    exigirPermisoAction('comentarios', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-comentarios');

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-comentarios", 'error', 'Token de seguridad inválido.');
    }

    $id = (int)($_REQUEST['id'] ?? 0);
    if ($id > 0 && $modelComentario->toggleAprobado($id)) {
        redirectWithMsg(BASE_URL . "index.php?page=admin-comentarios", 'success', 'Estado del comentario modificado.');
    }
    redirectWithMsg(BASE_URL . "index.php?page=admin-comentarios", 'error', 'No se pudo modificar el estado del comentario.');
}

// ALTA Y EDICIÓN DE PRODUCTO CON VALIDACIÓN DE IMAGEN
if ($action === 'guardar_producto') {
    exigirPermisoAction('productos', $modelPerfil, $modelUsuario, BASE_URL . 'index.php?page=admin-productos');

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $nombre = trim((string)($_POST['nombre'] ?? ''));
    $descripcion = trim((string)($_POST['descripcion'] ?? ''));
    $modelo = trim((string)($_POST['modelo'] ?? ''));
    $precioRaw = $_POST['precio'] ?? '';
    $precio = is_numeric($precioRaw) ? (float)$precioRaw : 0.0;
    $categoria_id = (int)($_POST['categoria_id'] ?? 0);
    $marca_id = (int)($_POST['marca_id'] ?? 0);
    $destacado = isset($_POST['destacado']) ? 1 : 0;

    $formRedirect = BASE_URL . "index.php?page=admin-producto-form" . ($id ? "&id=" . $id : "");
    $oldProducto = [
        'id' => $id,
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'modelo' => $modelo,
        'precio' => $precioRaw,
        'categoria_id' => $categoria_id,
        'marca_id' => $marca_id,
        'destacado' => $destacado,
    ];

    if (!validarCsrf(obtenerTokenCsrfAction())) {
        $_SESSION['old_producto'] = $oldProducto;
        redirectWithMsg($formRedirect, 'error', 'El token de seguridad expiró o es inválido. Recargá e intentá de nuevo.');
    }

    $erroresProducto = CatalogoValidator::validarProducto([
        'nombre'       => $nombre,
        'descripcion'  => $descripcion,
        'modelo'       => $modelo,
        'precio'       => $precioRaw,
        'categoria_id' => $categoria_id,
        'marca_id'     => $marca_id,
    ]);
    if (!empty($erroresProducto)) {
        $_SESSION['old_producto'] = $oldProducto;
        redirectWithMsg($formRedirect, 'error', $erroresProducto[0]);
    }

    if (!$modelCategoria->getById($categoria_id)) {
        $_SESSION['old_producto'] = $oldProducto;
        redirectWithMsg($formRedirect, 'error', 'La categoría seleccionada no existe.');
    }

    if (!$modelMarca->getById($marca_id)) {
        $_SESSION['old_producto'] = $oldProducto;
        redirectWithMsg($formRedirect, 'error', 'La marca seleccionada no existe.');
    }

    // Procesamiento y validación real de imagen
    $nombre_imagen = basename((string)($_POST['imagen_actual'] ?? 'default.jpg'));
    if ($nombre_imagen === '' || $nombre_imagen === '.' || $nombre_imagen === '..') {
        $nombre_imagen = 'default.jpg';
    }

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['old_producto'] = $oldProducto;
            redirectWithMsg($formRedirect, 'error', 'Error al subir la imagen al servidor.');
        }

        $fileTmpPath = $_FILES['imagen']['tmp_name'];
        $fileName = $_FILES['imagen']['name'];
        $fileSize = (int)$_FILES['imagen']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($fileExtension, $allowedExtensions, true)) {
            $_SESSION['old_producto'] = $oldProducto;
            redirectWithMsg($formRedirect, 'error', 'Formato de imagen inválido (solo JPG, JPEG, PNG, WEBP).');
        }

        if ($fileSize <= 0 || $fileSize > 2 * 1024 * 1024) { // 2MB
            $_SESSION['old_producto'] = $oldProducto;
            redirectWithMsg($formRedirect, 'error', 'La imagen excede el peso máximo permitido (2MB).');
        }

        $imageInfo = @getimagesize($fileTmpPath);
        if ($imageInfo === false || empty($imageInfo['mime'])) {
            $_SESSION['old_producto'] = $oldProducto;
            redirectWithMsg($formRedirect, 'error', 'El archivo subido no es una imagen válida.');
        }

        $allowedMimes = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png'  => ['png'],
            'image/webp' => ['webp'],
        ];
        if (!isset($allowedMimes[$imageInfo['mime']]) || !in_array($fileExtension, $allowedMimes[$imageInfo['mime']], true)) {
            $_SESSION['old_producto'] = $oldProducto;
            redirectWithMsg($formRedirect, 'error', 'El contenido real de la imagen no coincide con su extensión.');
        }

        $newFileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
        $uploadFileDir = __DIR__ . '/../assets/img/';
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0775, true);
        }

        if (!move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
            $_SESSION['old_producto'] = $oldProducto;
            redirectWithMsg($formRedirect, 'error', 'No se pudo guardar el archivo de imagen en el servidor.');
        }

        $nombre_imagen = $newFileName;
    }

    $ok = $modelProducto->guardar([
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'modelo' => $modelo,
        'precio' => $precio,
        'categoria_id' => $categoria_id,
        'marca_id' => $marca_id,
        'imagen' => $nombre_imagen,
        'destacado' => $destacado
    ], $id);

    if (!$ok) {
        $_SESSION['old_producto'] = $oldProducto;
        redirectWithMsg($formRedirect, 'error', 'No se pudo guardar el producto en la base de datos.');
    }

    unset($_SESSION['old_producto']);
    redirectWithMsg(BASE_URL . "index.php?page=admin-productos", 'success', 'Producto guardado con éxito.');
}

// SI NO COINCIDE NINGUNA ACCIÓN VÁLIDA
header("Location: " . BASE_URL . "index.php?page=admin-dashboard");
exit;