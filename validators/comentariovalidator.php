<?php

class ComentarioValidator
{
    public static function validar(array $data): array
    {
        $errores = [];
        $productoId = (int) ($data['producto_id'] ?? 0);
        $email = trim((string) ($data['email'] ?? ''));
        $ranking = (int) ($data['ranking'] ?? 0);
        $comentario = trim((string) ($data['comentario'] ?? ''));

        if ($productoId <= 0) {
            $errores[] = 'El producto seleccionado no es válido.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresá un correo electrónico válido.';
        }

        if ($ranking < 1 || $ranking > 5) {
            $errores[] = 'Seleccioná una valoración entre 1 y 5 estrellas.';
        }

        if ($comentario === '' || mb_strlen($comentario) < 5) {
            $errores[] = 'El comentario debe tener al menos 5 caracteres.';
        }

        return $errores;
    }
}