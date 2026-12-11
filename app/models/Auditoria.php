<?php
/**
 * Bitácora de auditoría: quién hizo qué y cuándo.
 * - Solo se INSERTA (la base de datos además bloquea UPDATE y DELETE con triggers).
 * - Solo el administrador la ve (admin/auditoria.php).
 * - Los registros "eliminados" de mascotas, usuarios y servicios no se borran: quedan marcados
 *   (eliminado_en) y aparecen en la Papelera de esa misma página, donde se pueden restaurar.
 */
class Auditoria
{
    const POR_PAGINA = 20;

    const ENTIDADES = [
        'mascota' => 'Mascotas', 'usuario' => 'Usuarios', 'producto' => 'Productos', 'servicio' => 'Servicios de la clínica',
        'solicitud' => 'Solicitudes', 'pedido' => 'Pedidos', 'cita' => 'Citas', 'mensaje' => 'Mensajes', 'sesion' => 'Sesiones', 'mi_mascota' => 'Mascotas personales',
    ];

    const ACCIONES = [
        'crear' => 'Creó', 'editar' => 'Editó', 'eliminar' => 'Eliminó', 'restaurar' => 'Restauró', 'adopcion' => 'Adopción',
        'aprobar' => 'Aprobó', 'rechazar' => 'Rechazó', 'estado' => 'Cambió estado', 'permisos' => 'Cambió permisos',
        'password' => 'Restableció contraseña', 'responder' => 'Respondió', 'login' => 'Inició sesión',
        'login_fallido' => 'Intento fallido', 'logout' => 'Cerró sesión', 'recuperar' => 'Recuperó contraseña',
    ];

    /** Clase de etiqueta (pill) para cada acción. */
    public static function clase(string $accion): string
    {
        $mapa = ['eliminar' => 'tag-bad', 'rechazar' => 'tag-bad', 'login_fallido' => 'tag-bad',
                 'crear' => 'tag-ok', 'restaurar' => 'tag-ok', 'adopcion' => 'tag-ok', 'aprobar' => 'tag-ok',
                 'editar' => 'tag-blue', 'estado' => 'tag-blue', 'permisos' => 'tag-warn', 'password' => 'tag-warn', 'recuperar' => 'tag-warn'];
        return $mapa[$accion] ?? 'tag-muted';
    }

    /**
     * Guarda un evento. Entradas: acción, entidad, id del registro afectado, texto corto, datos antes/después
     * (arreglos o null) y, si hace falta, quién actúa (por defecto, el usuario con sesión).
     * Nunca pases contraseñas ni hashes en $antes / $despues.
     */
    public static function registrar(string $accion, string $entidad, ?int $entidadId, string $descripcion,
                                     $antes = null, $despues = null, ?array $actor = null): void
    {
        $actor = $actor ?? usuario_actual();
        ejecutar('INSERT INTO auditoria (usuario_id, usuario_nombre, usuario_rol, accion, entidad, entidad_id, descripcion, datos_antes, datos_despues, ip)
                  VALUES (:u, :n, :r, :a, :e, :eid, :d, :antes, :despues, :ip)', [
            ':u'      => $actor ? (int)$actor['id'] : null,
            ':n'      => $actor ? mb_substr((string)$actor['nombre'], 0, 80) : null,
            ':r'      => $actor ? (string)$actor['rol'] : null,
            ':a'      => $accion,
            ':e'      => $entidad,
            ':eid'    => $entidadId,
            ':d'      => mb_substr($descripcion, 0, 255),
            ':antes'  => self::json($antes),
            ':despues' => self::json($despues),
            ':ip'     => ip_cliente(),
        ]);
    }

    private static function json($v): ?string
    {
        if ($v === null) { return null; }
        $t = json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
        return $t === false ? null : $t;
    }

    /**
     * Compara dos arreglos y devuelve [soloLoQueCambióAntes, soloLoQueCambióDespués],
     * o null si no cambió nada. Sirve para registrar ediciones sin guardar datos de más.
     */
    public static function diff(array $antes, array $despues, array $campos): ?array
    {
        $a = []; $d = [];
        foreach ($campos as $c) {
            $x = $antes[$c] ?? null;
            $y = $despues[$c] ?? null;
            $igual = (is_numeric($x) && is_numeric($y)) ? (float)$x === (float)$y : (string)$x === (string)$y;
            if (!$igual) { $a[$c] = $x; $d[$c] = $y; }
        }
        return $a ? [$a, $d] : null;
    }

    /** Entrada: filtros (entidad, accion, q, desde, hasta) y página. Salida: ['items','total','paginas','pagina']. */
    public static function listar(array $f, int $pagina): array
    {
        $donde = '1 = 1';
        $p = [];
        $ent = (string)($f['entidad'] ?? '');
        $acc = (string)($f['accion'] ?? '');
        $q   = (string)($f['q'] ?? '');
        if (isset(self::ENTIDADES[$ent])) { $donde .= ' AND entidad = :ent'; $p[':ent'] = $ent; }
        if (isset(self::ACCIONES[$acc]))  { $donde .= ' AND accion = :acc';  $p[':acc'] = $acc; }
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $donde .= ' AND (descripcion LIKE :q1 OR usuario_nombre LIKE :q2)';
            $p[':q1'] = $like; $p[':q2'] = $like;
        }
        if (self::fechaValida((string)($f['desde'] ?? ''))) { $donde .= ' AND creado_en >= :fd'; $p[':fd'] = $f['desde'] . ' 00:00:00'; }
        if (self::fechaValida((string)($f['hasta'] ?? ''))) { $donde .= ' AND creado_en <= :fh'; $p[':fh'] = $f['hasta'] . ' 23:59:59'; }

        $total   = (int)escalar("SELECT COUNT(*) FROM auditoria WHERE $donde", $p);
        $paginas = max(1, (int)ceil($total / self::POR_PAGINA));
        $pagina  = min(max(1, $pagina), $paginas);

        $p[':limite'] = self::POR_PAGINA;
        $p[':salto']  = ($pagina - 1) * self::POR_PAGINA;
        $items = consulta("SELECT * FROM auditoria WHERE $donde ORDER BY id DESC LIMIT :limite OFFSET :salto", $p);
        return ['items' => $items, 'total' => $total, 'paginas' => $paginas, 'pagina' => $pagina];
    }

    private static function fechaValida(string $s): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $s);
        return $d && $d->format('Y-m-d') === $s;
    }

    /** Salida: los últimos eventos (para el resumen del panel). */
    public static function recientes(int $n = 6): array
    {
        return consulta('SELECT id, usuario_nombre, accion, entidad, descripcion, creado_en FROM auditoria ORDER BY id DESC LIMIT :n', [':n' => $n]);
    }

    /** Salida: cuántas veces esta IP hizo esa acción en los últimos N minutos (frenos contra abuso). */
    public static function eventosRecientes(string $accion, int $minutos): int
    {
        $ip = ip_cliente();
        if ($ip === null) { return 0; }
        return (int)escalar('SELECT COUNT(*) FROM auditoria WHERE accion = :a AND ip = :ip AND creado_en >= DATE_SUB(NOW(), INTERVAL :m MINUTE)',
                            [':a' => $accion, ':ip' => $ip, ':m' => $minutos]);
    }

    /** Salida: intentos de inicio de sesión fallidos desde esta IP en los últimos 10 minutos (freno contra fuerza bruta). */
    public static function fallosRecientes(): int
    {
        return self::eventosRecientes('login_fallido', 10);
    }

    /**
     * "Mi actividad": lo que ESTE usuario hizo en el sitio (solo lo suyo). Sin IP ni datos internos.
     * Entradas: id del usuario, entidad opcional para filtrar, página. Salida: ['items','total','paginas','pagina'].
     */
    public static function deUsuario(int $usuarioId, string $entidad, int $pagina, int $porPagina = 10): array
    {
        $donde = "usuario_id = :u AND accion <> 'login_fallido'";
        $p = [':u' => $usuarioId];
        if (isset(self::ENTIDADES[$entidad])) { $donde .= ' AND entidad = :e'; $p[':e'] = $entidad; }
        $total   = (int)escalar("SELECT COUNT(*) FROM auditoria WHERE $donde", $p);
        $paginas = max(1, (int)ceil($total / $porPagina));
        $pagina  = min(max(1, $pagina), $paginas);
        $p[':limite'] = $porPagina;
        $p[':salto']  = ($pagina - 1) * $porPagina;
        $items = consulta("SELECT accion, entidad, descripcion, creado_en FROM auditoria WHERE $donde ORDER BY id DESC LIMIT :limite OFFSET :salto", $p);
        return ['items' => $items, 'total' => $total, 'paginas' => $paginas, 'pagina' => $pagina];
    }

    /** Salida: todo lo que fue "eliminado" y se puede restaurar (mascotas, usuarios y servicios). */
    public static function papelera(): array
    {
        return [
            'mascota' => consulta('SELECT m.id, m.nombre, m.estado, c.nombre AS categoria_nombre, m.eliminado_en, ue.nombre AS eliminado_por_nombre
                                   FROM mascotas m JOIN categorias c ON c.id = m.categoria_id
                                   LEFT JOIN usuarios ue ON ue.id = m.eliminado_por
                                   WHERE m.eliminado_en IS NOT NULL ORDER BY m.eliminado_en DESC'),
            'usuario' => consulta('SELECT u.id, u.nombre, u.email, u.rol, u.eliminado_en, ue.nombre AS eliminado_por_nombre
                                   FROM usuarios u LEFT JOIN usuarios ue ON ue.id = u.eliminado_por
                                   WHERE u.eliminado_en IS NOT NULL ORDER BY u.eliminado_en DESC'),
            'servicio' => consulta('SELECT s.id, s.nombre, s.tipo, s.eliminado_en, ue.nombre AS eliminado_por_nombre
                                    FROM servicios_clinica s LEFT JOIN usuarios ue ON ue.id = s.eliminado_por
                                    WHERE s.eliminado_en IS NOT NULL ORDER BY s.eliminado_en DESC'),
        ];
    }
}
