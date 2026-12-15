<?php

require_once __DIR__ . '/../validators/ContactoValidator.php';

class ContactoService
{
    private MailService $mailService;

    public function __construct(MailService $mailService)
    {
        $this->mailService = $mailService;
    }

    /**
     * Podés alimentar esto desde una tabla `areas_contacto` o dejarlo centralizado acá.
     */
    public function obtenerAreas(): array
    {
        return [
            'atencion_cliente' => ['nombre' => 'Atención al Cliente',       'email' => 'atencion@cityfarmac.com'],
            'ventas_pedidos'   => ['nombre' => 'Ventas y Pedidos',           'email' => 'ventas@cityfarmac.com'],
            'perfumeria'       => ['nombre' => 'Perfumería y Cosmética',    'email' => 'perfumeria@cityfarmac.com'],
            'farmacia_os'      => ['nombre' => 'Farmacia y Obras Sociales', 'email' => 'farmacia@cityfarmac.com'],
            'rrhh'             => ['nombre' => 'Recursos Humanos',          'email' => 'rrhh@cityfarmac.com'],
        ];
    }

    public function procesarEnvio(array $input): array
    {
        $areas = $this->obtenerAreas();

        $nombre     = trim((string) ($input['nombre'] ?? ''));
        $apellido   = trim((string) ($input['apellido'] ?? ''));
        $email      = trim((string) ($input['email'] ?? ''));
        $telefono   = trim((string) ($input['telefono'] ?? ''));
        $areaClave  = trim((string) ($input['area'] ?? ''));
        $comentario = trim((string) ($input['comentario'] ?? ''));

        $old = [
            'nombre'     => $nombre,
            'apellido'   => $apellido,
            'email'      => $email,
            'telefono'   => $telefono,
            'area'       => $areaClave,
            'comentario' => $comentario,
        ];

        $errores = ContactoValidator::validar([
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'email'    => $email,
            'telefono' => $telefono,
            'area'     => $areaClave,
            'mensaje'  => $comentario,
        ], $areas);

        if ($apellido === '' || mb_strlen($apellido) < 2) {
            $errores[] = 'Ingresá tu apellido.';
        }

        if ($telefono === '' || !preg_match('/^[0-9\s\-\+]{8,15}$/', $telefono)) {
            $errores[] = 'Ingresá un teléfono válido (entre 8 y 15 caracteres).';
        }

        if (mb_strlen($comentario) < 5 || mb_strlen($comentario) > 1500) {
            $errores[] = 'El mensaje debe tener entre 5 y 1500 caracteres.';
        }

        $errores = array_values(array_unique($errores));

        if (!empty($errores)) {
            return ['ok' => false, 'errores' => $errores, 'old' => $old];
        }

        $areaDestino = $areas[$areaClave];
        $asunto = "Contacto web — {$areaDestino['nombre']} — {$nombre} {$apellido}";
        $cuerpo = "Nueva consulta desde el formulario de contacto:\n\n"
            . "Área: {$areaDestino['nombre']} ({$areaDestino['email']})\n"
            . "Nombre y Apellido: {$nombre} {$apellido}\n"
            . "Email: {$email}\n"
            . "Teléfono: {$telefono}\n\n"
            . "Mensaje:\n{$comentario}\n";

        $enviado = $this->mailService->enviar(
            $areaDestino['email'],
            $areaDestino['nombre'],
            $asunto,
            $cuerpo,
            $email
        );

        if (!$enviado) {
            return [
                'ok'      => false,
                'errores' => ['No se pudo enviar el mensaje. Intentá nuevamente más tarde.'],
                'old'     => $old,
            ];
        }

        return [
            'ok'      => true,
            'mensaje' => "¡Mensaje enviado con éxito al área de {$areaDestino['nombre']}! Nos comunicaremos a la brevedad.",
            'old'     => [],
        ];
    }
}