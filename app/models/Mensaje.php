<?php
/** Mensajería entre usuarios y administrador: solicitudes de publicación, sugerencias y consultas. */
class Mensaje
{
    const TIPOS = [
        'publicar_mascota' => 'Quiero publicar una mascota en adopción',
        'sugerencia'       => 'Sugerencia',
        'consulta'         => 'Consulta o ayuda',
    ];

    /**
     * Entradas: id del usuario, tipo, asunto y texto. Salida: null si ok o texto de error.
     * Límite anti-spam: máximo 5 mensajes por hora por usuario.
     */
    public static function crear(int $usuarioId, string $tipo, string $asunto, string $texto): ?string
    {
        if (!isset(self::TIPOS[$tipo])) { return 'Elige el motivo del mensaje.'; }
        if (mb_strlen($asunto) < 3 || mb_strlen($asunto) > 100) { return 'El asunto debe tener entre 3 y 100 caracteres.'; }
        if (mb_strlen($texto) < 10 || mb_strlen($texto) > 1000) { return 'El mensaje debe tener entre 10 y 1000 caracteres.'; }
        $recientes = (int)escalar("SELECT COUNT(*) FROM mensajes WHERE usuario_id = :u AND creado_en >= DATE_SUB(NOW(), INTERVAL 1 HOUR)",
                                  [':u' => $usuarioId]);
        if ($recientes >= 5) { return 'Enviaste varios mensajes seguidos. Espera un rato antes de escribir otro.'; }
        ejecutar('INSERT INTO mensajes (usuario_id, tipo, asunto, mensaje) VALUES (:u, :t, :a, :m)',
                 [':u' => $usuarioId, ':t' => $tipo, ':a' => $asunto, ':m' => $texto]);
        Auditoria::registrar('crear', 'mensaje', (int)db()->lastInsertId(), 'Envió un mensaje al administrador: «' . $asunto . '» (' . self::TIPOS[$tipo] . ')');
        return null;
    }

    /** Salida: mensajes de un usuario (con la respuesta del admin si ya la hay). */
    public static function deUsuario(int $usuarioId): array
    {
        return consulta('SELECT id, tipo, asunto, mensaje, estado, respuesta, respondido_en, creado_en
                         FROM mensajes WHERE usuario_id = :u ORDER BY id DESC', [':u' => $usuarioId]);
    }

    /** Entrada: filtro de estado ('' = todos). Salida: mensajes con datos de quien escribe (JOIN). */
    public static function todos(string $estado = ''): array
    {
        $sql = 'SELECT m.*, u.nombre AS autor, u.email AS autor_email, u.rol AS autor_rol
                FROM mensajes m JOIN usuarios u ON u.id = m.usuario_id';
        if (in_array($estado, ['nuevo', 'leido', 'resuelto'], true)) {
            return consulta("$sql WHERE m.estado = :e ORDER BY m.id DESC", [':e' => $estado]);
        }
        return consulta("$sql ORDER BY m.estado = 'resuelto', m.id DESC");
    }

    public static function porId(int $id): ?array
    {
        return consulta_una('SELECT m.*, u.nombre AS autor, u.rol AS autor_rol FROM mensajes m
                             JOIN usuarios u ON u.id = m.usuario_id WHERE m.id = :id', [':id' => $id]);
    }

    /** Salida: cuántos mensajes están sin abrir (para la insignia del panel). */
    public static function nuevos(): int
    {
        return (int)escalar("SELECT COUNT(*) FROM mensajes WHERE estado = 'nuevo'");
    }

    public static function marcarLeido(int $id): void
    {
        ejecutar("UPDATE mensajes SET estado = 'leido' WHERE id = :id AND estado = 'nuevo'", [':id' => $id]);
    }

    /** El admin responde: queda guardado, visible para el usuario, y el mensaje pasa a "resuelto". */
    public static function responder(int $id, int $adminId, string $respuesta): ?string
    {
        if (mb_strlen($respuesta) < 2 || mb_strlen($respuesta) > 1000) { return 'La respuesta debe tener entre 2 y 1000 caracteres.'; }
        $m = self::porId($id);
        if (!$m) { return 'El mensaje no existe.'; }
        ejecutar("UPDATE mensajes SET respuesta = :r, respondido_por = :a, respondido_en = CURRENT_TIMESTAMP, estado = 'resuelto' WHERE id = :id",
                 [':r' => $respuesta, ':a' => $adminId, ':id' => $id]);
        Auditoria::registrar('responder', 'mensaje', $id, 'Respondió el mensaje «' . $m['asunto'] . '» de ' . $m['autor']);
        return null;
    }
}
