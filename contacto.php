<?php
require __DIR__ . '/app/bootstrap.php';
$u = requiere_login();

$d = ['tipo' => isset($_GET['tipo']) && is_string($_GET['tipo']) ? $_GET['tipo'] : 'consulta', 'asunto' => '', 'mensaje' => ''];
if (es_post()) {
    csrf_validar();
    $d = ['tipo' => post('tipo'), 'asunto' => post('asunto'), 'mensaje' => post('mensaje')];
    $error = Mensaje::crear((int)$u['id'], $d['tipo'], $d['asunto'], $d['mensaje']);
    if ($error === null) {
        flash('success', 'Mensaje enviado. El administrador te responderá aquí mismo.');
        redirigir('contacto.php');
    }
    flash('danger', $error);
}
render('contacto', ['titulo' => 'Contacto con el administrador', 'activo' => '', 'yo' => $u, 'd' => $d,
                    'mensajes' => Mensaje::deUsuario((int)$u['id'])]);
