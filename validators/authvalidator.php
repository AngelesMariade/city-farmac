<?php

class AuthValidator
{
    public static function validarLogin(array $data): array
    {
        $errores = [];
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresá un correo electrónico válido.';
        }

        if ($password === '') {
            $errores[] = 'Ingresá tu contraseña.';
        }

        return $errores;
    }

    public static function validarRegistro(array $data): array
    {
        $errores = [];
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $confirmar = (string) ($data['password_confirm'] ?? '');

        if ($nombre === '' || mb_strlen($nombre) < 3) {
            $errores[] = 'El nombre debe tener al menos 3 caracteres.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresá un correo electrónico válido.';
        }

        if (strlen($password) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif ($confirmar !== '' && $password !== $confirmar) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        return $errores;
    }
}