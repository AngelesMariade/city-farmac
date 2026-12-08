<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function csrfToken(): string
{
    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrfInput(): string
{
    $token = htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
}

function validarCsrf(?string $token): bool
{
    $sessionToken = $_SESSION['_csrf_token'] ?? '';
    if (!is_string($sessionToken) || $sessionToken === '' || !is_string($token) || $token === '') {
        return false;
    }

    return hash_equals($sessionToken, $token);
}

function regenerarTokenCsrf(): void
{
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
}

function usuarioAutenticado(): ?array
{
    $user = $_SESSION['usuario'] ?? null;
    if (!is_array($user) || empty($user['id'])) {
        return null;
    }

    return $user;
}

function iniciarSesionUsuario(array $usuario, array $seccionesPermitidas): void
{
    session_regenerate_id(true);
    regenerarTokenCsrf();

    $_SESSION['usuario'] = [
        'id'           => (int) $usuario['id'],
        'nombre'       => (string) $usuario['nombre'],
        'email'        => (string) $usuario['email'],
        'perfil_id'    => isset($usuario['perfil_id']) ? (int) $usuario['perfil_id'] : null,
        'perfil_nombre' => (string) ($usuario['perfil_nombre'] ?? 'Sin perfil'),
        'activo'       => (int) ($usuario['activo'] ?? 0),
        'secciones'    => array_values(array_unique(array_map('strval', $seccionesPermitidas))),
    ];
}

function cerrarSesionUsuario(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?: '/',
            $params['domain'] ?: '',
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function tienePermisoSeccion(string $claveSeccion): bool
{
    $user = usuarioAutenticado();
    if ($user === null) {
        return false;
    }

    if ((int) ($user['activo'] ?? 0) !== 1) {
        return false;
    }

    if (empty($user['perfil_id'])) {
        return false;
    }

    $secciones = $user['secciones'] ?? [];
    return in_array($claveSeccion, $secciones, true);
}

/**
 * Control centralizado para rutas de administración.
 * Devuelve:
 * - ['ok' => true]
 * - ['ok' => false, 'redirect' => 'url']
 * - ['ok' => false, 'forbidden' => true]
 */
function verificarAccesoAdmin(string $page, ?string $seccionRequerida, Perfil $modelPerfil, ?Usuario $modelUsuario = null): array
{
    $rutasPublicasAuth = ['admin-login', 'admin-registro'];

    // Si ya está autenticado y quiere ir al login, lo mandamos al dashboard
    if ($page === 'admin-login' && usuarioAutenticado() !== null) {
        $user = usuarioAutenticado();
        if ((int) ($user['activo'] ?? 0) === 1 && !empty($user['perfil_id'])) {
            return ['ok' => false, 'redirect' => BASE_URL . 'index.php?page=admin-dashboard'];
        }
    }

    if (in_array($page, $rutasPublicasAuth, true)) {
        return ['ok' => true];
    }

    $user = usuarioAutenticado();
    if ($user === null) {
        return ['ok' => false, 'redirect' => BASE_URL . 'index.php?page=admin-login'];
    }

    // Refrescar estado del usuario desde BD si se pasa el modelo
    if ($modelUsuario !== null) {
        $dbUser = $modelUsuario->buscarPorId((int) $user['id']);
        if ($dbUser === null || (int) $dbUser['activo'] !== 1) {
            cerrarSesionUsuario();
            return ['ok' => false, 'redirect' => BASE_URL . 'index.php?page=admin-login'];
        }

        $perfilId = isset($dbUser['perfil_id']) ? (int) $dbUser['perfil_id'] : null;
        $seccionesActuales = $modelPerfil->obtenerClavesSeccionesPorPerfil($perfilId);

        $_SESSION['usuario']['perfil_id'] = $perfilId;
        $_SESSION['usuario']['perfil_nombre'] = (string) ($dbUser['perfil_nombre'] ?? 'Sin perfil');
        $_SESSION['usuario']['activo'] = (int) $dbUser['activo'];
        $_SESSION['usuario']['secciones'] = $seccionesActuales;
        $user = $_SESSION['usuario'];
    }

    // Usuario sin perfil asignado o inactivo no puede entrar al panel
    if ((int) ($user['activo'] ?? 0) !== 1 || empty($user['perfil_id'])) {
        return ['ok' => false, 'forbidden' => true];
    }

    // Si la ruta exige una sección específica, validar contra las secciones del perfil
    if ($seccionRequerida !== null && !tienePermisoSeccion($seccionRequerida)) {
        return ['ok' => false, 'forbidden' => true];
    }

    return ['ok' => true];
}
