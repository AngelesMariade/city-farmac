<?php

class PerfilController
{
    private Perfil $modelPerfil;

    public function __construct(Perfil $modelPerfil)
    {
        $this->modelPerfil = $modelPerfil;
    }

    public function index(): array
    {
        $perfiles  = $this->modelPerfil->obtenerTodos();
        $secciones = $this->modelPerfil->obtenerSecciones();

        $matriz = [];
        foreach ($perfiles as $p) {
            $matriz[$p['id']] = $this->modelPerfil->obtenerIdsSeccionesPorPerfil((int) $p['id']);
        }

        return [
            'perfiles'  => $perfiles,
            'secciones' => $secciones,
            'matriz'    => $matriz,
        ];
    }

    public function actualizarPermisos(): array
    {
        if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
            return ['ok' => false, 'error' => 'El token CSRF es inválido o ha expirado.'];
        }

        $perfilId   = (int) ($_POST['perfil_id'] ?? 0);
        $secciones  = $_POST['secciones'] ?? [];

        if ($perfilId <= 0) {
            return ['ok' => false, 'error' => 'ID de perfil no válido.'];
        }

        $this->modelPerfil->sincronizarSecciones($perfilId, is_array($secciones) ? $secciones : []);

        return ['ok' => true, 'mensaje' => 'Secciones del perfil actualizadas con éxito.'];
    }
}
