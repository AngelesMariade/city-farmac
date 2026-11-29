<?php
require_once __DIR__ . '/../config.php';

$action = $_GET['action'] ?? '';

// ALTA / EDITAR CATEGORÍA
if ($action === 'guardar_categoria') {
    $id = $_POST['id'] ?? null;
    $nombre = trim($_POST['nombre'] ?? '');
    $padre_id = !empty($_POST['categoria_padre_id']) ? (int)$_POST['categoria_padre_id'] : null;

    if (empty($nombre)) {
        header("Location: " . BASE_URL . "index.php?page=admin-categorias&status=error&msg=" . urlencode("El nombre es obligatorio."));
        exit;
    }

    if ($modelCategoria->existeNombre($nombre, $padre_id, $id)) {
        header("Location: " . BASE_URL . "index.php?page=admin-categorias&status=error&msg=" . urlencode("Ya existe esa categoría dentro del mismo padre."));
        exit;
    }

    if ($id) {
        $modelCategoria->actualizar($id, $nombre, $padre_id);
    } else {
        $modelCategoria->crear($nombre, $padre_id);
    }

    header("Location: " . BASE_URL . "index.php?page=admin-categorias&status=success&msg=" . urlencode("Categoría guardada con éxito."));
    exit;
}

// TOGGLE CATEGORÍA
if ($action === 'toggle_categoria') {
    $id = (int)$_GET['id'];
    $modelCategoria->toggleEstado($id);
    header("Location: " . BASE_URL . "index.php?page=admin-categorias&status=success&msg=" . urlencode("Estado actualizado."));
    exit;
}

// TOGGLE MARCA
if ($action === 'toggle_marca') {
    $id = (int)$_GET['id'];
    $modelMarca->toggleEstado($id);
    header("Location: " . BASE_URL . "index.php?page=admin-marcas&status=success&msg=" . urlencode("Estado de marca actualizado."));
    exit;
}

// TOGGLE PRODUCTO
if ($action === 'toggle_producto') {
    $id = (int)$_GET['id'];
    $modelProducto->toggleEstado($id);
    header("Location: " . BASE_URL . "index.php?page=admin-productos&status=success&msg=" . urlencode("Estado de producto actualizado."));
    exit;
}

// MODERAR COMENTARIO
if ($action === 'toggle_comentario') {
    $id = (int)$_GET['id'];
    $modelComentario->toggleAprobado($id);
    header("Location: " . BASE_URL . "index.php?page=admin-comentarios&status=success&msg=" . urlencode("Estado del comentario modificado."));
    exit;
}

// ALTA Y EDICIÓN DE PRODUCTO CON VALIDACIÓN DE IMAGEN
if ($action === 'guardar_producto') {
    $id = $_POST['id'] ?? null;
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $categoria_id = (int)($_POST['categoria_id'] ?? 0);
    $marca_id = (int)($_POST['marca_id'] ?? 0);
    $destacado = isset($_POST['destacado']) ? 1 : 0;

    if (empty($nombre) || $precio <= 0 || !$categoria_id || !$marca_id) {
        header("Location: " . BASE_URL . "index.php?page=admin-producto-form" . ($id ? "&id=$id" : "") . "&status=error&msg=" . urlencode("Por favor complete todos los campos obligatorios y un precio mayor a 0."));
        exit;
    }

    // Procesamiento de Imagen
    $nombre_imagen = $_POST['imagen_actual'] ?? 'default.jpg';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['imagen']['tmp_name'];
        $fileName = $_FILES['imagen']['name'];
        $fileSize = $_FILES['imagen']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($fileExtension, $allowedExtensions)) {
            header("Location: " . BASE_URL . "index.php?page=admin-producto-form&status=error&msg=" . urlencode("Formato de imagen inválido (solo JPG, PNG, WEBP)."));
            exit;
        }

        if ($fileSize > 2 * 1024 * 1024) { // 2MB
            header("Location: " . BASE_URL . "index.php?page=admin-producto-form&status=error&msg=" . urlencode("La imagen excede el peso máximo permitido (2MB)."));
            exit;
        }

        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = __DIR__ . '/../assets/img/';
        move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName);
        $nombre_imagen = $newFileName;
    }

    $modelProducto->guardar([
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'modelo' => $modelo,
        'precio' => $precio,
        'categoria_id' => $categoria_id,
        'marca_id' => $marca_id,
        'imagen' => $nombre_imagen,
        'destacado' => $destacado
    ], $id);

    header("Location: " . BASE_URL . "index.php?page=admin-productos&status=success&msg=" . urlencode("Producto guardado con éxito."));
    exit;
}
