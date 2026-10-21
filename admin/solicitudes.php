<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin', 'editor']);

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    $s = Solicitud::porId((int)post('id'));
    if (!$s || !in_array($accion, ['aprobar', 'rechazar'], true)) {
        flash('danger', 'Solicitud no válida.');
    } elseif (!Mascota::puedeGestionar((int)$s['mascota_id'], $u)) {
        flash('danger', 'No tienes permiso sobre esa mascota.');      // control de acceso en el servidor
    } elseif ($s['estado'] !== 'pendiente') {
        flash('warning', 'Esa solicitud ya fue resuelta.');
    } elseif ($accion === 'rechazar') {
        Solicitud::rechazar((int)$s['id']);
        flash('info', 'Solicitud rechazada.');
    } else {
        $m = Mascota::porId((int)$s['mascota_id']);
        if (!$m || $m['estado'] === 'adoptada') { flash('warning', 'La mascota ya fue adoptada.'); }
        else {
            Mascota::registrarAdopcion((int)$s['mascota_id'], $s['usuario_id'] ? (int)$s['usuario_id'] : null, $s['nombre_solicitante'], (int)$s['id']);
            flash('success', 'Adopción aprobada. ' . $m['nombre'] . ' quedó en el historial de adoptadas y en "Mis mascotas" del adoptante.');
        }
    }
    redirigir('admin/solicitudes.php');
}

render('admin/solicitudes', [
    'titulo' => 'Solicitudes', 'activo' => 'solicitudes',
    'lista' => Solicitud::gestion($u), 'adoptadas' => Mascota::adoptadas(),
], 'admin');
