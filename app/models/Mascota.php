<?php
/** Modelo de mascotas, categorías y adopciones (el historial de adopciones nunca se borra). */
class Mascota
{
    const POR_PAGINA = 5;   // Requisito Unidad 5: paginación de 5 en 5

    public static function categorias(): array
    {
        return consulta('SELECT id, nombre FROM categorias ORDER BY id');
    }

    /**
     * Catálogo público con filtros y paginación.
     * Entradas: id de categoría (0 = todas), texto de búsqueda, número de página.
     * Salida: ['items','total','paginas','pagina']. Las adoptadas NO aparecen aquí (van a su propia sección).
     * Nota: $donde se arma solo con fragmentos fijos; los valores del usuario siempre van como parámetros.
     */
    public static function catalogo(int $catId, string $q, int $pagina): array
    {
        $donde = "m.estado <> 'adoptada'";
        $p = [];
        if ($catId > 0) { $donde .= ' AND m.categoria_id = :cat'; $p[':cat'] = $catId; }
        if ($q !== '')  { $donde .= ' AND (m.nombre LIKE :q1 OR m.raza LIKE :q2)'; $p[':q1'] = "%$q%"; $p[':q2'] = "%$q%"; }

        $total   = (int)escalar("SELECT COUNT(*) FROM mascotas m WHERE $donde", $p);
        $paginas = max(1, (int)ceil($total / self::POR_PAGINA));
        $pagina  = min(max(1, $pagina), $paginas);

        $p[':limite'] = self::POR_PAGINA;
        $p[':desde']  = ($pagina - 1) * self::POR_PAGINA;
        $items = consulta("SELECT m.*, c.nombre AS categoria_nombre, u.nombre AS usuario_nombre
                           FROM mascotas m
                           JOIN categorias c ON c.id = m.categoria_id
                           JOIN usuarios u ON u.id = m.usuario_id
                           WHERE $donde ORDER BY m.id DESC LIMIT :limite OFFSET :desde", $p);
        return ['items' => $items, 'total' => $total, 'paginas' => $paginas, 'pagina' => $pagina];
    }

    /** Conteos para el inicio: total, disponibles, adoptadas (COUNT con CASE). */
    public static function resumen(): array
    {
        return consulta_una("SELECT COUNT(*) AS total,
                                    COALESCE(SUM(estado = 'disponible'), 0) AS disponibles,
                                    COALESCE(SUM(estado = 'adoptada'), 0)   AS adoptadas
                             FROM mascotas");
    }

    /** Mascotas por categoría (COUNT + GROUP BY) — para el panel y los filtros. */
    public static function porCategoria(): array
    {
        return consulta("SELECT c.id, c.nombre, COUNT(m.id) AS total
                         FROM categorias c LEFT JOIN mascotas m ON m.categoria_id = c.id AND m.estado <> 'adoptada'
                         GROUP BY c.id ORDER BY c.id");
    }

    public static function porId(int $id): ?array
    {
        return consulta_una('SELECT m.*, c.nombre AS categoria_nombre FROM mascotas m
                             JOIN categorias c ON c.id = m.categoria_id WHERE m.id = :id', [':id' => $id]);
    }

    /** Salida: lista de gestión. Admin ve todo; editor solo lo que publicó. */
    public static function gestion(array $usuario): array
    {
        $sql = "SELECT m.*, c.nombre AS categoria_nombre, u.nombre AS usuario_nombre,
                       (SELECT COUNT(*) FROM solicitudes s WHERE s.mascota_id = m.id AND s.estado = 'pendiente') AS pendientes
                FROM mascotas m
                JOIN categorias c ON c.id = m.categoria_id
                JOIN usuarios u ON u.id = m.usuario_id";
        if ($usuario['rol'] === 'admin') {
            return consulta("$sql ORDER BY m.estado = 'adoptada', m.id DESC");
        }
        return consulta("$sql WHERE m.usuario_id = :u ORDER BY m.estado = 'adoptada', m.id DESC", [':u' => (int)$usuario['id']]);
    }

    /** Salida: true si el usuario puede editar esa mascota (admin siempre; editor solo las suyas). */
    public static function puedeGestionar(int $mascotaId, array $usuario): bool
    {
        if ($usuario['rol'] === 'admin') { return true; }
        if ($usuario['rol'] !== 'editor') { return false; }
        $dueno = escalar('SELECT usuario_id FROM mascotas WHERE id = :id', [':id' => $mascotaId]);
        return $dueno !== false && (int)$dueno === (int)$usuario['id'];
    }

    public static function crear(array $d, int $usuarioId): void
    {
        ejecutar("INSERT INTO mascotas (categoria_id, usuario_id, nombre, descripcion, edad, tamano, raza, estado, imagen)
                  VALUES (:cat, :u, :n, :d, :e, :t, :r, 'disponible', :i)",
                 [':cat' => (int)$d['categoria_id'], ':u' => $usuarioId, ':n' => $d['nombre'], ':d' => $d['descripcion'],
                  ':e' => $d['edad'], ':t' => $d['tamano'], ':r' => $d['raza'], ':i' => $d['imagen'] ?: null]);
    }

    /** Actualiza datos. El estado 'adoptada' NO se puede fijar aquí: se hace con registrarAdopcion(). */
    public static function actualizar(int $id, array $d): void
    {
        $estado = in_array($d['estado'], ['disponible', 'en_proceso'], true) ? $d['estado'] : 'disponible';
        ejecutar("UPDATE mascotas SET categoria_id = :cat, nombre = :n, descripcion = :d, edad = :e, tamano = :t,
                         raza = :r, estado = :s, imagen = COALESCE(:i, imagen)
                  WHERE id = :id AND estado <> 'adoptada'",
                 [':cat' => (int)$d['categoria_id'], ':n' => $d['nombre'], ':d' => $d['descripcion'], ':e' => $d['edad'],
                  ':t' => $d['tamano'], ':r' => $d['raza'], ':s' => $estado, ':i' => $d['imagen'] ?: null, ':id' => $id]);
    }

    /** Elimina SOLO si no fue adoptada ni tiene solicitudes. Salida: null si ok o texto de error. */
    public static function eliminar(int $id): ?string
    {
        $m = self::porId($id);
        if (!$m) { return 'La mascota no existe.'; }
        if ($m['estado'] === 'adoptada') { return 'Las mascotas adoptadas no se eliminan: quedan en el historial de adopciones.'; }
        if ((int)escalar('SELECT COUNT(*) FROM solicitudes WHERE mascota_id = :id', [':id' => $id]) > 0) {
            return 'Tiene solicitudes de adopción registradas, por eso no se puede eliminar.';
        }
        ejecutar('DELETE FROM mascotas WHERE id = :id', [':id' => $id]);
        return null;
    }

    /**
     * Registra una adopción en una transacción: marca la mascota, la copia al historial (adopciones),
     * aprueba la solicitud, rechaza las demás pendientes y, si el adoptante tiene cuenta,
     * la agrega a "Mis mascotas". NO borra nada.
     * Entradas: mascota, id del adoptante (o null), nombre del adoptante (si no tiene cuenta), id de solicitud (o 0).
     */
    public static function registrarAdopcion(int $mascotaId, ?int $adoptanteId, ?string $nombre, int $solicitudId = 0): void
    {
        $db = db();
        $db->beginTransaction();
        try {
            ejecutar("UPDATE mascotas SET estado = 'adoptada' WHERE id = :id AND estado <> 'adoptada'", [':id' => $mascotaId]);
            ejecutar('INSERT OR IGNORE INTO adopciones (mascota_id, adoptante_id, adoptante_nombre, solicitud_id)
                      VALUES (:m, :a, :n, :s)',
                     [':m' => $mascotaId, ':a' => $adoptanteId, ':n' => $nombre, ':s' => $solicitudId ?: null]);
            ejecutar("UPDATE solicitudes SET estado = 'rechazada'
                      WHERE mascota_id = :m AND estado = 'pendiente' AND id <> :s", [':m' => $mascotaId, ':s' => $solicitudId]);
            if ($solicitudId) {
                ejecutar("UPDATE solicitudes SET estado = 'aprobada' WHERE id = :s", [':s' => $solicitudId]);
            }
            if ($adoptanteId) {
                ejecutar("INSERT INTO mis_mascotas (usuario_id, categoria_id, nombre, raza, edad, origen, mascota_id)
                          SELECT :u, categoria_id, nombre, raza, edad, 'adoptada', id FROM mascotas WHERE id = :m",
                         [':u' => $adoptanteId, ':m' => $mascotaId]);
            }
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** Salida: historial de adopciones (JOIN) para la página pública y el panel. */
    public static function adoptadas(): array
    {
        return consulta("SELECT m.id, m.nombre, m.raza, m.edad, m.imagen, c.nombre AS categoria_nombre,
                                a.fecha_adopcion, COALESCE(u.nombre, a.adoptante_nombre) AS adoptante
                         FROM adopciones a
                         JOIN mascotas m ON m.id = a.mascota_id
                         JOIN categorias c ON c.id = m.categoria_id
                         LEFT JOIN usuarios u ON u.id = a.adoptante_id
                         ORDER BY a.fecha_adopcion DESC, a.id DESC");
    }
}
