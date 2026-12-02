<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin', 'editor']);
$admin = $u['rol'] === 'admin';
$uid = (int)$u['id'];

// KPIs (COUNT). El editor solo ve lo relacionado con sus mascotas.
if ($admin) {
    $kpi = [
        'disponibles' => (int)escalar("SELECT COUNT(*) FROM mascotas WHERE estado = 'disponible' AND eliminado_en IS NULL"),
        'pendientes'  => (int)escalar("SELECT COUNT(*) FROM solicitudes WHERE estado = 'pendiente'"),
        'adopciones'  => (int)escalar('SELECT COUNT(*) FROM adopciones'),
        'usuarios'    => (int)escalar('SELECT COUNT(*) FROM usuarios WHERE activo = 1 AND eliminado_en IS NULL'),
        'pedidos'     => (int)escalar("SELECT COUNT(*) FROM pedidos WHERE estado = 'confirmado'"),
        'citas'       => (int)escalar("SELECT COUNT(*) FROM citas WHERE estado = 'pendiente'"),
        'mensajes'    => Mensaje::nuevos(),
    ];
    $pendientes = consulta("SELECT s.id, s.nombre_solicitante, s.fecha_solicitud, m.nombre AS mascota
                            FROM solicitudes s JOIN mascotas m ON m.id = s.mascota_id
                            WHERE s.estado = 'pendiente' ORDER BY s.id DESC LIMIT 5");
} else {
    $kpi = [
        'disponibles' => (int)escalar("SELECT COUNT(*) FROM mascotas WHERE estado = 'disponible' AND usuario_id = :u AND eliminado_en IS NULL", [':u' => $uid]),
        'pendientes'  => (int)escalar("SELECT COUNT(*) FROM solicitudes s JOIN mascotas m ON m.id = s.mascota_id
                                       WHERE s.estado = 'pendiente' AND m.usuario_id = :u", [':u' => $uid]),
        'adopciones'  => (int)escalar('SELECT COUNT(*) FROM adopciones a JOIN mascotas m ON m.id = a.mascota_id WHERE m.usuario_id = :u', [':u' => $uid]),
    ];
    $pendientes = consulta("SELECT s.id, s.nombre_solicitante, s.fecha_solicitud, m.nombre AS mascota
                            FROM solicitudes s JOIN mascotas m ON m.id = s.mascota_id
                            WHERE s.estado = 'pendiente' AND m.usuario_id = :u ORDER BY s.id DESC LIMIT 5", [':u' => $uid]);
}

render('admin/index', [
    'titulo' => 'Panel', 'activo' => 'dashboard', 'admin' => $admin, 'u' => $u,
    'kpi' => $kpi, 'pendientes' => $pendientes,
    'porCategoria' => Mascota::porCategoria(),
    'porTipo' => $admin ? Producto::porTipo() : [],
    'actividad' => $admin ? Auditoria::recientes(6) : [],
], 'admin');
