<?php

class UsuarioController
{
    private Usuario $modelUsuario;
    private Perfil $modelPerfil;

    public function __construct(Usuario $modelUsuario, Perfil $modelPerfil)
    {
        $this->modelUsuario = $modelUsuario;
        $this->modelPerfil  = $modelPerfil;
    }

    public function index(): array
    {
        return [
            'usuarios' => $this->modelUsuario->obtenerTodos(),
            'perfiles' => $this->modelPerfil->obtenerTodos(),
        ];
    }

    public function actualizar(): array
    {
        if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
            return ['ok' => false, 'error' => 'El token CSRF es inválido o ha expirado.'];
        }

        $usuarioId = (int) ($_POST['usuario_id'] ?? 0);
        $perfilId  = !empty($_POST['perfil_id']) ? (int) $_POST['perfil_id'] : null;
        $activo    = isset($_POST['activo']) ? 1 : 0;

        if ($usuarioId <= 0) {
            return ['ok' => false, 'error' => 'ID de usuario no válido.'];
        }

        $usuarioActual = usuarioAutenticado();
        if ($usuarioActual && (int) $usuarioActual['id'] === $usuarioId && $activo === 0) {
            return ['ok' => false, 'error' => 'No podés desactivar tu propio usuario en sesión.'];
        }

        $this->modelUsuario->actualizarAcceso($usuarioId, $perfilId, $activo);

        return ['ok' => true, 'mensaje' => 'Acceso y perfil de usuario actualizados correctamente.'];
    }
}
