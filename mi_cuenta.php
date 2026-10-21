<?php
require __DIR__ . '/app/bootstrap.php';
$u = requiere_login();

if (es_post()) {
    csrf_validar();
    if (post('accion') === 'nueva_mascota') {
        $error = MiMascota::crear((int)$u['id'], (int)post('categoria_id'), post('nombre'), post('raza'), post('edad'));
        $error === null ? flash('success', 'Mascota agregada a tu perfil.') : flash('warning', $error);
    } elseif (post('accion') === 'cancelar_cita') {
        // Solo puede cancelar sus propias citas
        $mia = consulta_una('SELECT id FROM citas WHERE id = :id AND usuario_id = :u', [':id' => (int)post('id'), ':u' => (int)$u['id']]);
        if ($mia) { Cita::cambiarEstado((int)$mia['id'], 'cancelada'); flash('info', 'Cita cancelada.'); }
    }
    redirigir('mi_cuenta.php');
}

render('mi_cuenta', [
    'titulo' => 'Mi cuenta', 'activo' => '', 'yo' => $u,
    'misMascotas' => MiMascota::deUsuario((int)$u['id']),
    'solicitudes' => Solicitud::deUsuario((int)$u['id']),
    'pedidos' => Pedido::deUsuario((int)$u['id']),
    'citas' => Cita::deUsuario((int)$u['id']),
    'categorias' => Mascota::categorias(),
]);
