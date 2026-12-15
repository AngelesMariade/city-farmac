<?php

class CatalogoValidator
{
    public static function validarCategoria(array $data): array
    {
        $errores = [];
        $nombre = trim((string) ($data['nombre'] ?? ''));

        if ($nombre === '') {
            $errores[] = 'El nombre de la categoría es obligatorio.';
        }

        return $errores;
    }

    public static function validarMarca(array $data): array
    {
        $errores = [];
        $nombre = trim((string) ($data['nombre'] ?? ''));

        if ($nombre === '') {
            $errores[] = 'El nombre de la marca es obligatorio.';
        }

        return $errores;
    }

    public static function validarProducto(array $data): array
    {
        $errores = [];
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $descripcion = trim((string) ($data['descripcion'] ?? ''));
        $modelo = trim((string) ($data['modelo'] ?? ''));
        $precioRaw = $data['precio'] ?? '';
        $precio = is_numeric($precioRaw) ? (float) $precioRaw : 0.0;
        $categoriaId = (int) ($data['categoria_id'] ?? 0);
        $marcaId = (int) ($data['marca_id'] ?? 0);

        if ($nombre === '' || $descripcion === '' || $modelo === '') {
            $errores[] = 'Nombre, modelo y descripción son obligatorios.';
        }

        if (!is_numeric($precioRaw) || $precio <= 0) {
            $errores[] = 'Ingresá un precio válido mayor a 0.';
        }

        if ($categoriaId <= 0 || $marcaId <= 0) {
            $errores[] = 'Seleccioná una categoría y una marca válidas.';
        }

        return $errores;
    }
}
