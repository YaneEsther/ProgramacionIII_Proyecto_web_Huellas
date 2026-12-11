<?php
/**
 * Modelo de usuarios: autenticación, roles y la regla del "único administrador".
 * "Eliminar" una cuenta es BORRADO LÓGICO (eliminado_en): la cuenta no puede entrar ni aparece en las listas,
 * pero sus datos y su historial siguen en la base. El administrador la ve y la restaura en Auditoría > Papelera.
 */
class Usuario
{
    const ROLES = ['admin' => 'Administrador', 'editor' => 'Editor (publica mascotas)', 'usuario' => 'Usuario (adopta y compra)'];

    /** Incluye cuentas eliminadas a propósito: el correo sigue "ocupado" y el login las rechaza. */
    public static function porEmail(string $email): ?array
    {
        return consulta_una('SELECT * FROM usuarios WHERE email = :e', [':e' => mb_strtolower($email)]);
    }

    public static function porId(int $id, bool $conEliminados = false): ?array
    {
        $extra = $conEliminados ? '' : ' AND eliminado_en IS NULL';
        return consulta_una("SELECT id, nombre, email, rol, activo, creado_en, eliminado_en FROM usuarios WHERE id = :id$extra", [':id' => $id]);
    }

    /** Salida: usuarios no eliminados, con COUNT de mascotas publicadas (LEFT JOIN + GROUP BY). */
    public static function listar(): array
    {
        return consulta('SELECT u.id, u.nombre, u.email, u.rol, u.activo, u.creado_en, COUNT(m.id) AS publicadas
                         FROM usuarios u LEFT JOIN mascotas m ON m.usuario_id = u.id AND m.eliminado_en IS NULL
                         WHERE u.eliminado_en IS NULL
                         GROUP BY u.id, u.nombre, u.email, u.rol, u.activo, u.creado_en
                         ORDER BY u.activo DESC, u.rol, u.nombre');
    }

    /**
     * Entradas: nombre, email, contraseña en claro, rol. Salida: null si todo bien o texto de error.
     * La contraseña se guarda con password_hash (bcrypt).
     */
    public static function crear(string $nombre, string $email, string $pass, string $rol = 'usuario'): ?string
    {
        $email = mb_strtolower($email);
        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { return 'Revisa el nombre y el correo.'; }
        if (mb_strlen($nombre) > 80 || mb_strlen($email) > 190) { return 'El nombre (máx. 80) o el correo (máx. 190) es demasiado largo.'; }
        if (strlen($pass) < 8) { return 'La contraseña debe tener al menos 8 caracteres.'; }
        if (!isset(self::ROLES[$rol])) { return 'Rol no válido.'; }
        $existe = self::porEmail($email);
        if ($existe) {
            return $existe['eliminado_en'] !== null
                ? 'Ese correo pertenece a una cuenta eliminada. Pide a un administrador que la restaure.'
                : 'Ese correo ya está registrado.';
        }
        ejecutar('INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:n, :e, :p, :r)',
                 [':n' => $nombre, ':e' => $email, ':p' => password_hash($pass, PASSWORD_BCRYPT), ':r' => $rol]);
        $id = (int)db()->lastInsertId();
        // Si nadie tiene sesión, es un registro público: el "actor" es la propia cuenta nueva.
        $actor = usuario_actual() ?? ['id' => $id, 'nombre' => $nombre, 'rol' => $rol];
        Auditoria::registrar('crear', 'usuario', $id, 'Creó la cuenta de ' . $nombre . ' (' . $email . ') con rol ' . $rol,
                             null, ['nombre' => $nombre, 'email' => $email, 'rol' => $rol], $actor);
        return null;
    }

    /** Salida: cuántos administradores ACTIVOS (y no eliminados) hay. */
    public static function adminsActivos(): int
    {
        return (int)escalar("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin' AND activo = 1 AND eliminado_en IS NULL");
    }

    /** Salida: true si este usuario es el ÚNICO administrador activo (no se puede degradar, desactivar ni eliminar). */
    public static function esUnicoAdmin(int $id): bool
    {
        $u = self::porId($id);
        return $u && $u['rol'] === 'admin' && (int)$u['activo'] === 1 && self::adminsActivos() <= 1;
    }

    /** Cambia el rol. Salida: null si ok o mensaje de error. */
    public static function cambiarRol(int $id, string $rol): ?string
    {
        if (!isset(self::ROLES[$rol])) { return 'Rol no válido.'; }
        $u = self::porId($id);
        if (!$u) { return 'Usuario no encontrado.'; }
        if ($rol !== 'admin' && self::esUnicoAdmin($id)) {
            return 'Es el único administrador: primero nombra a otro administrador.';
        }
        if ($u['rol'] !== $rol) {
            ejecutar('UPDATE usuarios SET rol = :r WHERE id = :id', [':r' => $rol, ':id' => $id]);
            Auditoria::registrar('permisos', 'usuario', $id, 'Cambió el rol de ' . $u['nombre'] . ': ' . $u['rol'] . ' → ' . $rol,
                                 ['rol' => $u['rol']], ['rol' => $rol]);
        }
        return null;
    }

    /** Activa o desactiva una cuenta (sin borrar sus datos). */
    public static function cambiarActivo(int $id, bool $activo): ?string
    {
        $u = self::porId($id);
        if (!$u) { return 'Usuario no encontrado.'; }
        if (!$activo && self::esUnicoAdmin($id)) {
            return 'Es el único administrador: no se puede desactivar su cuenta.';
        }
        ejecutar('UPDATE usuarios SET activo = :a WHERE id = :id', [':a' => $activo ? 1 : 0, ':id' => $id]);
        Auditoria::registrar('estado', 'usuario', $id, ($activo ? 'Activó' : 'Desactivó') . ' la cuenta de ' . $u['nombre'],
                             ['activo' => (int)$u['activo']], ['activo' => $activo ? 1 : 0]);
        return null;
    }

    /**
     * BORRADO LÓGICO de la cuenta: queda desactivada y marcada como eliminada, pero NO se borra de la base.
     * El único administrador no se puede eliminar. Salida: null si ok o mensaje de error.
     */
    public static function eliminar(int $id): ?string
    {
        $u = self::porId($id);
        if (!$u) { return 'Usuario no encontrado.'; }
        if (self::esUnicoAdmin($id)) { return 'Es el único administrador: no se puede eliminar su cuenta.'; }
        $actor = usuario_actual();
        $db = db();
        $db->beginTransaction();
        try {
            ejecutar('UPDATE usuarios SET eliminado_en = NOW(), eliminado_por = :por, activo = 0 WHERE id = :id AND eliminado_en IS NULL',
                     [':por' => $actor ? (int)$actor['id'] : null, ':id' => $id]);
            Auditoria::registrar('eliminar', 'usuario', $id, 'Eliminó la cuenta de ' . $u['nombre'] . ' (' . $u['email'] . ')', $u, null);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        return null;
    }

    /** Saca una cuenta de la papelera (vuelve activa). Salida: null si ok o texto de error. */
    public static function restaurar(int $id): ?string
    {
        $u = self::porId($id, true);
        if (!$u || $u['eliminado_en'] === null) { return 'Esa cuenta no está en la papelera.'; }
        ejecutar('UPDATE usuarios SET eliminado_en = NULL, eliminado_por = NULL, activo = 1 WHERE id = :id', [':id' => $id]);
        Auditoria::registrar('restaurar', 'usuario', $id, 'Restauró la cuenta de ' . $u['nombre'] . ' (' . $u['email'] . ')', null, null);
        return null;
    }

    /** Cambio de contraseña por el propio usuario: exige la contraseña actual. Salida: null si ok o texto de error. */
    public static function cambiarPassword(int $id, string $actual, string $nueva): ?string
    {
        $fila = consulta_una('SELECT password_hash FROM usuarios WHERE id = :id AND eliminado_en IS NULL', [':id' => $id]);
        if (!$fila || !password_verify($actual, $fila['password_hash'])) { return 'La contraseña actual no es correcta.'; }
        if (strlen($nueva) < 8) { return 'La nueva contraseña debe tener al menos 8 caracteres.'; }
        if ($nueva === $actual) { return 'La nueva contraseña debe ser distinta de la actual.'; }
        ejecutar('UPDATE usuarios SET password_hash = :p WHERE id = :id', [':p' => password_hash($nueva, PASSWORD_BCRYPT), ':id' => $id]);
        Auditoria::registrar('password', 'usuario', $id, 'Cambió su propia contraseña', null, null);
        return null;
    }

    public static function restablecerPassword(int $id, string $nueva): ?string
    {
        if (strlen($nueva) < 8) { return 'La contraseña debe tener al menos 8 caracteres.'; }
        $u = self::porId($id);
        if (!$u) { return 'Usuario no encontrado.'; }
        ejecutar('UPDATE usuarios SET password_hash = :p WHERE id = :id',
                 [':p' => password_hash($nueva, PASSWORD_BCRYPT), ':id' => $id]);
        Auditoria::registrar('password', 'usuario', $id, 'Restableció la contraseña de ' . $u['nombre'], null, null);   // nunca se guarda la clave
        return null;
    }
}
