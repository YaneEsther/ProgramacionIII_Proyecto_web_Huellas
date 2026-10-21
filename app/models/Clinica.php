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
                             WHERE s.categoria_id IS NULL OR s.categoria_id = :c ORDER BY s.tipo, s.nombre', [':c' => $catId]);
        }
        return consulta('SELECT s.*, c.nombre AS categoria_nombre FROM servicios_clinica s
                         LEFT JOIN categorias c ON c.id = s.categoria_id ORDER BY s.tipo, s.nombre');
    }

    public static function servicioPorId(int $id): ?array
    {
        return consulta_una('SELECT * FROM servicios_clinica WHERE id = :id', [':id' => $id]);
    }

    public static function guardarServicio(int $id, array $d): ?string
    {
        if ($d['nombre'] === '' || !isset(self::TIPOS[$d['tipo']])) { return 'Revisa el nombre y el tipo.'; }
        $precio = $d['precio_ref'] === '' ? null : (is_numeric($d['precio_ref']) ? (float)$d['precio_ref'] : false);
        if ($precio === false) { return 'El precio de referencia no es válido.'; }
        $p = [':cli' => 1, ':cat' => $d['categoria_id'] ?: null, ':t' => $d['tipo'], ':n' => $d['nombre'],
              ':d' => $d['descripcion'], ':f' => $d['frecuencia'], ':pr' => $precio];
        if ($id > 0) {
            $p[':id'] = $id; unset($p[':cli']);
            ejecutar('UPDATE servicios_clinica SET categoria_id = :cat, tipo = :t, nombre = :n, descripcion = :d,
                             frecuencia = :f, precio_ref = :pr WHERE id = :id', $p);
        } else {
            ejecutar('INSERT INTO servicios_clinica (clinica_id, categoria_id, tipo, nombre, descripcion, frecuencia, precio_ref)
                      VALUES (:cli, :cat, :t, :n, :d, :f, :pr)', $p);
        }
        return null;
    }

    public static function eliminarServicio(int $id): ?string
    {
        if ((int)escalar('SELECT COUNT(*) FROM citas WHERE servicio_id = :id', [':id' => $id]) > 0) {
            return 'Ese servicio ya tiene citas registradas; no se puede eliminar.';
        }
        ejecutar('DELETE FROM servicios_clinica WHERE id = :id', [':id' => $id]);
        return null;
    }
}

class MiMascota
{
    public static function deUsuario(int $usuarioId): array
    {
        return consulta('SELECT mm.*, c.nombre AS categoria_nombre, m.imagen
                         FROM mis_mascotas mm
                         JOIN categorias c ON c.id = mm.categoria_id
                         LEFT JOIN mascotas m ON m.id = mm.mascota_id
                         WHERE mm.usuario_id = :u ORDER BY mm.id DESC', [':u' => $usuarioId]);
    }

    public static function porId(int $id, int $usuarioId): ?array
    {
        return consulta_una('SELECT * FROM mis_mascotas WHERE id = :id AND usuario_id = :u', [':id' => $id, ':u' => $usuarioId]);
    }

    public static function crear(int $usuarioId, int $catId, string $nombre, string $raza, string $edad): ?string
    {
        if ($nombre === '' || $catId <= 0) { return 'Escribe el nombre y elige el tipo de mascota.'; }
        ejecutar("INSERT INTO mis_mascotas (usuario_id, categoria_id, nombre, raza, edad, origen) VALUES (:u, :c, :n, :r, :e, 'propia')",
                 [':u' => $usuarioId, ':c' => $catId, ':n' => $nombre, ':r' => $raza, ':e' => $edad]);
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
            ejecutar('UPDATE citas SET estado = :e WHERE id = :id', [':e' => $estado, ':id' => $id]);
        }
    }
}
