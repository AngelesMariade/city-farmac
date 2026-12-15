<?php

class ContactoValidator
{
    public static function validar(array $data, array $areasPermitidas = []): array
    {
        $errores = [];
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $area = trim((string) ($data['area'] ?? ''));
        $mensaje = trim((string) ($data['mensaje'] ?? ''));

        if ($nombre === '' || mb_strlen($nombre) < 2) {
            $errores[] = 'Ingresá tu nombre completo.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresá un correo electrónico válido.';
        }

        if ($area === '' || (!empty($areasPermitidas) && !array_key_exists($area, $areasPermitidas))) {
            $errores[] = 'Seleccioná un área de consulta válida.';
        }

        if ($mensaje === '' || mb_strlen($mensaje) < 10) {
            $errores[] = 'El mensaje debe contener al menos 10 caracteres.';
        }

        return $errores;
    }
}