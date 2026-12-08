<?php

class AuthController
{
    private Usuario $modelUsuario;
    private Perfil $modelPerfil;

    public function __construct(Usuario $modelUsuario, Perfil $modelPerfil)
    {
        $this->modelUsuario = $modelUsuario;
        $this->modelPerfil  = $modelPerfil;
    }

    public function procesarLogin(): array
    {
        $errores = [];
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
            $errores[] = 'El token de seguridad expiró o es inválido. Recargá la página e intentá nuevamente.';
            return ['ok' => false, 'errores' => $errores, 'old' => ['email' => $email]];
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresá un correo electrónico válido.';
        }

        if ($password === '') {
            $errores[] = 'Ingresá tu contraseña.';
        }

        if (!empty($errores)) {
            return ['ok' => false, 'errores' => $errores, 'old' => ['email' => $email]];
        }

        $usuario = $this->modelUsuario->buscarPorEmail($email);

        if ($usuario === null || !password_verify($password, (string) $usuario['password'])) {
            $errores[] = 'Correo o contraseña incorrectos.';
            return ['ok' => false, 'errores' => $errores, 'old' => ['email' => $email]];
        }

        if ((int) ($usuario['activo'] ?? 0) !== 1) {
            $errores[] = 'Tu cuenta se encuentra inactiva. Consultá con el administrador.';
            return ['ok' => false, 'errores' => $errores, 'old' => ['email' => $email]];
        }

        if (empty($usuario['perfil_id'])) {
            $errores[] = 'Tu cuenta todavía no tiene un perfil asignado para ingresar al panel.';
            return ['ok' => false, 'errores' => $errores, 'old' => ['email' => $email]];
        }

        $secciones = $this->modelPerfil->obtenerClavesSeccionesPorPerfil((int) $usuario['perfil_id']);
        iniciarSesionUsuario($usuario, $secciones);

        return ['ok' => true, 'redirect' => BASE_URL . 'index.php?page=admin-dashboard'];
    }

    public function procesarRegistro(): array
    {
        $errores = [];
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $old = [
            'nombre' => $nombre,
            'email'  => $email,
        ];

        if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
            $errores[] = 'El token de seguridad expiró o es inválido. Recargá la página e intentá nuevamente.';
            return ['ok' => false, 'errores' => $errores, 'old' => $old];
        }

        if ($nombre === '' || mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
            $errores[] = 'El nombre debe tener entre 2 y 100 caracteres.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $errores[] = 'Ingresá un correo electrónico válido.';
        } elseif ($this->modelUsuario->existeEmail($email)) {
            $errores[] = 'Ya existe una cuenta registrada con ese correo electrónico.';
        }

        if (strlen($password) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        }

        if ($password !== $passwordConfirm) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        if (!empty($errores)) {
            return ['ok' => false, 'errores' => $errores, 'old' => $old];
        }

        // Se crea con perfil_id = null: no tiene permisos hasta que un administrador le asigne perfil
        $this->modelUsuario->crear($nombre, $email, $password, null, 1);

        return [
            'ok'      => true,
            'mensaje' => 'Registro completado. Un administrador debe asignarte un perfil antes de poder ingresar al panel.',
        ];
    }

    public function logout(): void
    {
        cerrarSesionUsuario();
        header('Location: ' . BASE_URL . 'index.php?page=admin-login');
        exit;
    }
}
