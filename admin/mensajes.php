<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin']);

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    $m = Mensaje::porId((int)post('id'));
    if (!$m) {
        flash('danger', 'Mensaje no encontrado.');
    } elseif ($accion === 'leido') {
        Mensaje::marcarLeido((int)$m['id']);
    } elseif ($accion === 'responder') {
        $error = Mensaje::responder((int)$m['id'], (int)$u['id'], post('respuesta'));
        $error === null ? flash('success', 'Respuesta enviada.') : flash('danger', $error);
    } elseif ($accion === 'permiso_editor') {
        // Solo para solicitudes de "publicar una mascota" hechas por un usuario normal
        if ($m['tipo'] !== 'publicar_mascota' || $m['autor_rol'] !== 'usuario') {
            flash('warning', 'Ese mensaje no pide permiso para publicar.');
        } else {
            $error = Usuario::cambiarRol((int)$m['usuario_id'], 'editor');
            if ($error) { flash('warning', $error); }
            else { Mensaje::marcarLeido((int)$m['id']); flash('success', $m['autor'] . ' ahora es editor y ya puede publicar mascotas. Puedes responderle desde aquí.'); }
        }
    }
    redirigir('admin/mensajes.php' . (in_array($_GET['estado'] ?? '', ['nuevo', 'leido', 'resuelto'], true) ? '?estado=' . $_GET['estado'] : ''));
}

$estado = isset($_GET['estado']) && is_string($_GET['estado']) ? $_GET['estado'] : '';
render('admin/mensajes', [
    'titulo' => 'Mensajes', 'activo' => 'mensajes',
    'estado' => in_array($estado, ['nuevo', 'leido', 'resuelto'], true) ? $estado : '',
    'lista'  => Mensaje::todos($estado),
], 'admin');
