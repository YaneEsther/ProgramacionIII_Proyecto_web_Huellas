<?php
/** Modelos de la clínica (ficticia), "Mis mascotas" y citas. */
class Clinica
{
    const TIPOS = ['chequeo' => 'Chequeos', 'vacuna' => 'Vacunas', 'medicamento' => 'Medicamentos recomendados'];

    public static function principal(): ?array
    {
        return consulta_una('SELECT * FROM clinicas ORDER BY id LIMIT 1');
    }

    /** Entrada: categoría de mascota (0 = todas). Salida: servicios que aplican a esa especie (o a todas). */
    public static function servicios(int $catId = 0): array
    {
        if ($catId > 0) {
            return consulta('SELECT s.*, c.nombre AS categoria_nombre FROM servicios_clinica s
                             LEFT JOIN categorias c ON c.id = s.categoria_id
                             WHERE s.eliminado_en IS NULL AND (s.categoria_id IS NULL OR s.categoria_id = :c)
                             ORDER BY s.tipo, s.nombre', [':c' => $catId]);
        }
        return consulta('SELECT s.*, c.nombre AS categoria_nombre FROM servicios_clinica s
                         LEFT JOIN categorias c ON c.id = s.categoria_id
                         WHERE s.eliminado_en IS NULL ORDER BY s.tipo, s.nombre');
    }

    public static function servicioPorId(int $id, bool $conEliminados = false): ?array
    {
        $extra = $conEliminados ? '' : ' AND eliminado_en IS NULL';
        return consulta_una("SELECT * FROM servicios_clinica WHERE id = :id$extra", [':id' => $id]);
    }

    public static function guardarServicio(int $id, array $d): ?string
    {
        if ($d['nombre'] === '' || !isset(self::TIPOS[$d['tipo']])) { return 'Revisa el nombre y el tipo.'; }
        if (mb_strlen($d['nombre']) > 120 || mb_strlen($d['frecuencia']) > 120) { return 'El nombre o la frecuencia son demasiado largos (máximo 120 caracteres).'; }
        $precio = $d['precio_ref'] === '' ? null : (is_numeric($d['precio_ref']) ? (float)$d['precio_ref'] : false);
        if ($precio === false) { return 'El precio de referencia no es válido.'; }
        $p = [':cli' => 1, ':cat' => $d['categoria_id'] ?: null, ':t' => $d['tipo'], ':n' => $d['nombre'],
              ':d' => $d['descripcion'], ':f' => $d['frecuencia'], ':pr' => $precio];
        $campos = ['categoria_id' => $d['categoria_id'] ?: null, 'tipo' => $d['tipo'], 'nombre' => $d['nombre'],
                   'descripcion' => $d['descripcion'], 'frecuencia' => $d['frecuencia'], 'precio_ref' => $precio];
        if ($id > 0) {
            $antes = self::servicioPorId($id);
            if (!$antes) { return 'Ese servicio no existe.'; }
            $p[':id'] = $id; unset($p[':cli']);
            ejecutar('UPDATE servicios_clinica SET categoria_id = :cat, tipo = :t, nombre = :n, descripcion = :d,
                             frecuencia = :f, precio_ref = :pr WHERE id = :id AND eliminado_en IS NULL', $p);
            $cambios = Auditoria::diff($antes, $campos, array_keys($campos));
            if ($cambios) {
                Auditoria::registrar('editar', 'servicio', $id, 'Editó el servicio «' . $antes['nombre'] . '»', $cambios[0], $cambios[1]);
            }
        } else {
            ejecutar('INSERT INTO servicios_clinica (clinica_id, categoria_id, tipo, nombre, descripcion, frecuencia, precio_ref)
                      VALUES (:cli, :cat, :t, :n, :d, :f, :pr)', $p);
            Auditoria::registrar('crear', 'servicio', (int)db()->lastInsertId(), 'Creó el servicio «' . $d['nombre'] . '»', null, $campos);
        }
        return null;
    }

    /** BORRADO LÓGICO: el servicio deja de mostrarse pero queda en la base (las citas antiguas lo siguen citando). */
    public static function eliminarServicio(int $id): ?string
    {
        $s = self::servicioPorId($id);
        if (!$s) { return 'Ese servicio no existe.'; }
        $actor = usuario_actual();
        ejecutar('UPDATE servicios_clinica SET eliminado_en = NOW(), eliminado_por = :u WHERE id = :id AND eliminado_en IS NULL',
                 [':u' => $actor ? (int)$actor['id'] : null, ':id' => $id]);
        Auditoria::registrar('eliminar', 'servicio', $id, 'Eliminó el servicio «' . $s['nombre'] . '»', $s, null);
        return null;
    }

    public static function restaurarServicio(int $id): ?string
    {
        $s = self::servicioPorId($id, true);
        if (!$s || $s['eliminado_en'] === null) { return 'Ese servicio no está en la papelera.'; }
        ejecutar('UPDATE servicios_clinica SET eliminado_en = NULL, eliminado_por = NULL WHERE id = :id', [':id' => $id]);
        Auditoria::registrar('restaurar', 'servicio', $id, 'Restauró el servicio «' . $s['nombre'] . '»', null, null);
        return null;
    }
}

class MiMascota
{
    /** Salida: las mascotas del usuario (propias y adoptadas en Huellas). La foto propia manda; si no hay, se usa la de la ficha adoptada. */
    public static function deUsuario(int $usuarioId): array
    {
        return consulta('SELECT mm.id, mm.usuario_id, mm.categoria_id, mm.nombre, mm.raza, mm.edad, mm.origen, mm.mascota_id, mm.creado_en,
                                c.nombre AS categoria_nombre, COALESCE(mm.imagen, m.imagen) AS imagen
                         FROM mis_mascotas mm
                         JOIN categorias c ON c.id = mm.categoria_id
                         LEFT JOIN mascotas m ON m.id = mm.mascota_id
                         WHERE mm.usuario_id = :u ORDER BY mm.id DESC', [':u' => $usuarioId]);
    }

    public static function porId(int $id, int $usuarioId): ?array
    {
        return consulta_una('SELECT * FROM mis_mascotas WHERE id = :id AND usuario_id = :u', [':id' => $id, ':u' => $usuarioId]);
    }

    /** Valida los datos comunes de crear y editar. Salida: null si están bien o el texto del error. */
    private static function validar(int $catId, string $nombre, string $raza, string $edad): ?string
    {
        if ($nombre === '' || $catId <= 0) { return 'Escribe el nombre y elige el tipo de mascota.'; }
        if (mb_strlen($nombre) > 100 || mb_strlen($raza) > 100 || mb_strlen($edad) > 50) { return 'El nombre, la raza o la edad son demasiado largos.'; }
        if ((int)escalar('SELECT COUNT(*) FROM categorias WHERE id = :c', [':c' => $catId]) === 0) { return 'Elige un tipo de mascota válido.'; }
        return null;
    }

    /** Entradas: usuario, tipo, nombre, raza, edad y nombre del archivo de la foto (o null). Salida: null o error. */
    public static function crear(int $usuarioId, int $catId, string $nombre, string $raza, string $edad, ?string $imagen = null): ?string
    {
        if ($error = self::validar($catId, $nombre, $raza, $edad)) { return $error; }
        ejecutar("INSERT INTO mis_mascotas (usuario_id, categoria_id, nombre, raza, edad, origen, imagen) VALUES (:u, :c, :n, :r, :e, 'propia', :i)",
                 [':u' => $usuarioId, ':c' => $catId, ':n' => $nombre, ':r' => $raza, ':e' => $edad, ':i' => $imagen]);
        Auditoria::registrar('crear', 'mi_mascota', (int)db()->lastInsertId(), 'Agregó su mascota «' . $nombre . '»', null,
                             ['nombre' => $nombre, 'categoria_id' => $catId, 'raza' => $raza, 'edad' => $edad]);
        return null;
    }

    /**
     * Corrige los datos de una mascota PROPIA del usuario (solo el dueño puede). La foto es opcional: si no se envía, se conserva.
     * En una mascota adoptada en Huellas el tipo no se puede cambiar (es la especie real de la ficha).
     */
    public static function actualizar(int $id, int $usuarioId, int $catId, string $nombre, string $raza, string $edad, ?string $imagen = null): ?string
    {
        $mm = self::porId($id, $usuarioId);
        if (!$mm) { return 'No encontramos esa mascota en tu perfil.'; }
        if ($mm['origen'] === 'adoptada') { $catId = (int)$mm['categoria_id']; }
        if ($error = self::validar($catId, $nombre, $raza, $edad)) { return $error; }
        ejecutar('UPDATE mis_mascotas SET categoria_id = :c, nombre = :n, raza = :r, edad = :e, imagen = COALESCE(:i, imagen)
                  WHERE id = :id AND usuario_id = :u',
                 [':c' => $catId, ':n' => $nombre, ':r' => $raza, ':e' => $edad, ':i' => $imagen, ':id' => $id, ':u' => $usuarioId]);
        $nuevo = ['categoria_id' => $catId, 'nombre' => $nombre, 'raza' => $raza, 'edad' => $edad];
        if ($imagen) { $nuevo['imagen'] = $imagen; }
        $cambios = Auditoria::diff($mm, $nuevo, array_keys($nuevo));
        if ($cambios) {
            Auditoria::registrar('editar', 'mi_mascota', $id, 'Editó su mascota «' . $mm['nombre'] . '»', $cambios[0], $cambios[1]);
        }
        return null;
    }
}

class Cita
{
    /** Entradas: usuario, su mascota, servicio y fecha (AAAA-MM-DD, hoy o futura). Salida: null o error. */
    public static function crear(int $usuarioId, int $miMascotaId, int $servicioId, string $fecha, string $nota): ?string
    {
        $mm = MiMascota::porId($miMascotaId, $usuarioId);        // la mascota debe ser del usuario
        $sv = Clinica::servicioPorId($servicioId);
        if (!$mm || !$sv) { return 'Elige una de tus mascotas y un servicio válido.'; }
        if ($sv['categoria_id'] && (int)$sv['categoria_id'] !== (int)$mm['categoria_id']) { return 'Ese servicio no aplica para esa especie.'; }
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$d || $d->format('Y-m-d') !== $fecha || $fecha < date('Y-m-d')) { return 'Elige una fecha válida (hoy o posterior).'; }
        ejecutar('INSERT INTO citas (usuario_id, mi_mascota_id, servicio_id, fecha_cita, nota) VALUES (:u, :m, :s, :f, :n)',
                 [':u' => $usuarioId, ':m' => $miMascotaId, ':s' => $servicioId, ':f' => $fecha, ':n' => mb_substr($nota, 0, 300)]);
        Auditoria::registrar('crear', 'cita', (int)db()->lastInsertId(),
            'Pidió cita de «' . $sv['nombre'] . '» para ' . $mm['nombre'] . ' el ' . $fecha);
        return null;
    }

    public static function deUsuario(int $usuarioId): array
    {
        return consulta('SELECT ci.id, ci.fecha_cita, ci.estado, mm.nombre AS mascota, s.nombre AS servicio, s.tipo
                         FROM citas ci JOIN mis_mascotas mm ON mm.id = ci.mi_mascota_id
                         JOIN servicios_clinica s ON s.id = ci.servicio_id
                         WHERE ci.usuario_id = :u ORDER BY ci.fecha_cita DESC', [':u' => $usuarioId]);
    }

    public static function todas(): array
    {
        return consulta('SELECT ci.id, ci.fecha_cita, ci.estado, ci.nota, mm.nombre AS mascota, u.nombre AS dueno, s.nombre AS servicio
                         FROM citas ci JOIN mis_mascotas mm ON mm.id = ci.mi_mascota_id
                         JOIN usuarios u ON u.id = ci.usuario_id
                         JOIN servicios_clinica s ON s.id = ci.servicio_id
                         ORDER BY ci.estado = \'pendiente\' DESC, ci.fecha_cita');
    }

    public static function cambiarEstado(int $id, string $estado): void
    {
        if (in_array($estado, ['pendiente', 'confirmada', 'completada', 'cancelada'], true)) {
            $antes = escalar('SELECT estado FROM citas WHERE id = :id', [':id' => $id]);
            if ($antes === false || $antes === $estado) { return; }
            ejecutar('UPDATE citas SET estado = :e WHERE id = :id', [':e' => $estado, ':id' => $id]);
            Auditoria::registrar('estado', 'cita', $id, "Cambió la cita #$id: $antes → $estado", ['estado' => $antes], ['estado' => $estado]);
        }
    }
}
