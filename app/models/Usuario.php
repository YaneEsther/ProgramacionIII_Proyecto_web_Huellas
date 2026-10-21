<?php
/** Modelo de usuarios: autenticación, roles y la regla del "único administrador". */
class Usuario
{
    const ROLES = ['admin' => 'Administrador', 'editor' => 'Editor (publica mascotas)', 'usuario' => 'Usuario (adopta y compra)'];

    public static function porEmail(string $email): ?array
    {
        return consulta_una('SELECT * FROM usuarios WHERE email = :e', [':e' => mb_strtolower($email)]);
    }

    public static function porId(int $id): ?array
    {
        return consulta_una('SELECT id, nombre, email, rol, activo, creado_en FROM usuarios WHERE id = :id', [':id' => $id]);
    }

    /** Salida: todos los usuarios, con COUNT de mascotas publicadas (LEFT JOIN + GROUP BY). */
    public static function listar(): array
    {
        return consulta('SELECT u.id, u.nombre, u.email, u.rol, u.activo, u.creado_en, COUNT(m.id) AS publicadas
                         FROM usuarios u LEFT JOIN mascotas m ON m.usuario_id = u.id
                         GROUP BY u.id ORDER BY u.activo DESC, u.rol, u.nombre');
    }

    /**
     * Entradas: nombre, email, contraseña en claro, rol. Salida: null si todo bien o texto de error.
     * La contraseña se guarda con password_hash (bcrypt).
     */
    public static function crear(string $nombre, string $email, string $pass, string $rol = 'usuario'): ?string
    {
        $email = mb_strtolower($email);
        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { return 'Revisa el nombre y el correo.'; }
        if (strlen($pass) < 8) { return 'La contraseña debe tener al menos 8 caracteres.'; }
        if (!isset(self::ROLES[$rol])) { return 'Rol no válido.'; }
        if (self::porEmail($email)) { return 'Ese correo ya está registrado.'; }
        ejecutar('INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:n, :e, :p, :r)',
                 [':n' => $nombre, ':e' => $email, ':p' => password_hash($pass, PASSWORD_BCRYPT), ':r' => $rol]);
        return null;
    }

    /** Salida: cuántos administradores ACTIVOS hay. */
    public static function adminsActivos(): int
    {
        return (int)escalar("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin' AND activo = 1");
    }

    /** Salida: true si este usuario es el ÚNICO administrador activo (no se puede degradar, desactivar ni borrar). */
    public static function esUnicoAdmin(int $id): bool
    {
        $u = self::porId($id);
        return $u && $u['rol'] === 'admin' && (int)$u['activo'] === 1 && self::adminsActivos() <= 1;
    }

    /** Cambia el rol. Salida: null si ok o mensaje de error. */
    public static function cambiarRol(int $id, string $rol): ?string
    {
        if (!isset(self::ROLES[$rol])) { return 'Rol no válido.'; }
        if ($rol !== 'admin' && self::esUnicoAdmin($id)) {
            return 'Es el único administrador: primero nombra a otro administrador.';
        }
        ejecutar('UPDATE usuarios SET rol = :r WHERE id = :id', [':r' => $rol, ':id' => $id]);
        return null;
    }

    /** Activa o desactiva una cuenta (sin borrar sus datos). */
    public static function cambiarActivo(int $id, bool $activo): ?string
    {
        if (!$activo && self::esUnicoAdmin($id)) {
            return 'Es el único administrador: no se puede desactivar su cuenta.';
        }
        ejecutar('UPDATE usuarios SET activo = :a WHERE id = :id', [':a' => $activo ? 1 : 0, ':id' => $id]);
        return null;
    }

    /** Borra la cuenta solo si no tiene historial. Si tiene, se recomienda desactivarla. */
    public static function eliminar(int $id): ?string
    {
        if (self::esUnicoAdmin($id)) { return 'Es el único administrador: no se puede eliminar su cuenta.'; }
        try {
            ejecutar('DELETE FROM usuarios WHERE id = :id', [':id' => $id]);
        } catch (PDOException $e) {
            return 'Esa cuenta tiene mascotas, solicitudes o pedidos asociados. Mejor desactívala.';
        }
        return null;
    }

    public static function restablecerPassword(int $id, string $nueva): ?string
    {
        if (strlen($nueva) < 8) { return 'La contraseña debe tener al menos 8 caracteres.'; }
        ejecutar('UPDATE usuarios SET password_hash = :p WHERE id = :id',
                 [':p' => password_hash($nueva, PASSWORD_BCRYPT), ':id' => $id]);
        return null;
    }
}
