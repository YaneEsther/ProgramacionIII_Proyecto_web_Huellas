<?php
/** Modelo de solicitudes de adopción. */
class Solicitud
{
    /**
     * Un usuario con sesión pide adoptar una mascota.
     * Salida: null si ok o texto de error.
     */
    public static function crear(int $mascotaId, array $usuario, string $mensaje): ?string
    {
        $m = Mascota::porId($mascotaId);
        if (!$m || $m['estado'] === 'adoptada') { return 'Esa mascota ya no está disponible.'; }
        $ya = escalar("SELECT COUNT(*) FROM solicitudes WHERE mascota_id = :m AND usuario_id = :u AND estado = 'pendiente'",
                      [':m' => $mascotaId, ':u' => (int)$usuario['id']]);
        if ((int)$ya > 0) { return 'Ya tienes una solicitud pendiente para esta mascota.'; }
        ejecutar('INSERT INTO solicitudes (mascota_id, usuario_id, nombre_solicitante, email_solicitante, mensaje)
                  VALUES (:m, :u, :n, :e, :msg)',
                 [':m' => $mascotaId, ':u' => (int)$usuario['id'], ':n' => $usuario['nombre'],
                  ':e' => $usuario['email'], ':msg' => mb_substr($mensaje, 0, 500)]);
        Auditoria::registrar('crear', 'solicitud', (int)db()->lastInsertId(), 'Pidió adoptar a «' . $m['nombre'] . '»', null, null, $usuario);
        return null;
    }

    /** Salida: solicitudes que el usuario puede gestionar (admin: todas; editor: las de sus mascotas). */
    public static function gestion(array $usuario): array
    {
        $sql = 'SELECT s.*, m.nombre AS mascota_nombre, m.estado AS mascota_estado, m.usuario_id AS dueno_id
                FROM solicitudes s JOIN mascotas m ON m.id = s.mascota_id';
        if ($usuario['rol'] === 'admin') {
            return consulta("$sql ORDER BY s.estado = 'pendiente' DESC, s.id DESC");
        }
        return consulta("$sql WHERE m.usuario_id = :u ORDER BY s.estado = 'pendiente' DESC, s.id DESC", [':u' => (int)$usuario['id']]);
    }

    public static function porId(int $id): ?array
    {
        return consulta_una('SELECT * FROM solicitudes WHERE id = :id', [':id' => $id]);
    }

    public static function rechazar(int $id): void
    {
        $s = self::porId($id);
        $cambio = ejecutar("UPDATE solicitudes SET estado = 'rechazada' WHERE id = :id AND estado = 'pendiente'", [':id' => $id]);
        if ($cambio > 0 && $s) {
            $m = Mascota::porId((int)$s['mascota_id'], true);
            Auditoria::registrar('rechazar', 'solicitud', $id,
                'Rechazó la solicitud de ' . $s['nombre_solicitante'] . ' para «' . ($m['nombre'] ?? '#' . $s['mascota_id']) . '»',
                ['estado' => 'pendiente'], ['estado' => 'rechazada']);
        }
    }

    /** Salida: solicitudes hechas por un usuario (para "Mi cuenta"). */
    public static function deUsuario(int $usuarioId): array
    {
        return consulta('SELECT s.id, s.estado, s.fecha_solicitud, m.nombre AS mascota_nombre
                         FROM solicitudes s JOIN mascotas m ON m.id = s.mascota_id
                         WHERE s.usuario_id = :u ORDER BY s.id DESC', [':u' => $usuarioId]);
    }
}
