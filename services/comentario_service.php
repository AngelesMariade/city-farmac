<?php

require_once __DIR__ . '/../validators/ComentarioValidator.php';

class ComentarioService
{
    private Comentario $modelComentario;
    private MailService $mailService;

    public function __construct(Comentario $modelComentario, MailService $mailService)
    {
        $this->modelComentario = $modelComentario;
        $this->mailService     = $mailService;
    }

    public static function obtenerIpCliente(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    public function registrarComentarioPublico(
        int $productoId,
        string $email,
        string $comentarioTexto,
        int $ranking,
        string $ip
    ): array {
        $emailLimpio = mb_strtolower(trim($email));
        $comentarioLimpio = trim($comentarioTexto);

        $errores = ComentarioValidator::validar([
            'producto_id' => $productoId,
            'email'       => $emailLimpio,
            'ranking'     => $ranking,
            'comentario'  => $comentarioLimpio,
        ]);

        if (mb_strlen($comentarioLimpio) > 1000) {
            $errores[] = 'El comentario no puede superar los 1000 caracteres.';
        }

        if (!empty($errores)) {
            return ['ok' => false, 'errores' => $errores];
        }

        // Regla de negocio: máximo 1 comentario por IP por día
        if ($this->modelComentario->yaComentoHoyPorIp($ip)) {
            return [
                'ok'      => false,
                'errores' => ['Ya se registró un comentario desde tu dirección IP el día de hoy. Podés volver a comentar mañana.'],
            ];
        }

        $guardado = $this->modelComentario->crearPendiente([
            'producto_id' => $productoId,
            'email'       => $emailLimpio,
            'comentario'  => $comentarioLimpio,
            'ranking'     => $ranking,
            'ip'          => $ip,
            'aprobado'    => 0,
        ]);

        if (!$guardado) {
            return ['ok' => false, 'errores' => ['No se pudo guardar el comentario. Intentá nuevamente.']];
        }

        // Aviso por correo al moderador / administración
        $destinatario = MAIL_CONFIG['from'] ?: 'moderador@cityfarmac.com';
        $asunto = "Nuevo comentario pendiente de moderación (Producto #{$productoId})";
        $cuerpo = "Se recibió un nuevo comentario pendiente de aprobación:\n\n"
            . "Producto ID: {$productoId}\n"
            . "Autor (email): {$emailLimpio}\n"
            . "Calificación: {$ranking}/5\n"
            . "IP origen: {$ip}\n"
            . "Comentario:\n{$comentarioLimpio}\n";

        $this->mailService->enviar($destinatario, 'Moderación City Farmac', $asunto, $cuerpo, $emailLimpio);

        return [
            'ok'      => true,
            'mensaje' => '¡Gracias! Tu comentario se envió y quedó pendiente de aprobación.',
        ];
    }
}