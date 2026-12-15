<?php

require_once __DIR__ . '/../validators/AuthValidator.php';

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
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
            return [
                'ok'      => false,
                'errores' => ['El token de seguridad expiró o es inválido. Recargá la página e intentá nuevamente.'],
                'old'     => ['email' => $email],
            ];
        }

        $errores = AuthValidator::validarLogin([
            'email'    => $email,
            'password' => $password,
        ]);

        if (!empty($errores)) {
            return [
                'ok'      => false,
                'errores' => $errores,
                'old'     => ['email' => $email],
            ];
        }

        $usuario = $this->modelUsuario->buscarPorEmail($email);

        if ($usuario === null || !password_verify($password, (string) $usuario['password'])) {
            return [
                'ok'      => false,
                'errores' => ['Correo o contraseña incorrectos.'],
                'old'     => ['email' => $email],
            ];
        }

        if ((int) ($usuario['activo'] ?? 0) !== 1) {
            return [
                'ok'      => false,
                'errores' => ['Tu cuenta se encuentra inactiva. Consultá con el administrador.'],
                'old'     => ['email' => $email],
            ];
        }

        if (empty($usuario['perfil_id'])) {
            return [
                'ok'      => false,
                'errores' => ['Tu cuenta todavía no tiene un perfil asignado para ingresar al panel.'],
                'old'     => ['email' => $email],
            ];
        }

        $secciones = $this->modelPerfil->obtenerClavesSeccionesPorPerfil((int) $usuario['perfil_id']);
        iniciarSesionUsuario($usuario, $secciones);

        return ['ok' => true, 'redirect' => BASE_URL . 'index.php?page=admin-dashboard'];
    }

    public function procesarRegistro(): array
    {
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $old = [
            'nombre' => $nombre,
            'email'  => $email,
        ];

        if (!validarCsrf($_POST['_csrf_token'] ?? null)) {
            return [
                'ok'      => false,
                'errores' => ['El token de seguridad expiró o es inválido. Recargá la página e intentá nuevamente.'],
                'old'     => $old,
            ];
        }

        $errores = AuthValidator::validarRegistro([
            'nombre'           => $nombre,
            'email'            => $email,
            'password'         => $password,
            'password_confirm' => $passwordConfirm,
        ]);

        if (mb_strlen($nombre) > 100) {
            $errores[] = 'El nombre no puede superar los 100 caracteres.';
        }

        if (mb_strlen($email) > 150) {
            $errores[] = 'El correo electrónico no puede superar los 150 caracteres.';
        } elseif ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $this->modelUsuario->existeEmail($email)) {
            $errores[] = 'Ya existe una cuenta registrada con ese correo electrónico.';
        }

        if (!empty($errores)) {
            return [
                'ok'      => false,
                'errores' => $errores,
                'old'     => $old,
            ];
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