<?php
require __DIR__ . '/app/bootstrap.php';
$u = requiere_login();

if (es_post()) {
    csrf_validar();
    $accion = post('accion');

    if ($accion === 'nueva_mascota' || $accion === 'editar_mascota') {
        $errorFoto = null;
        $foto = guardar_imagen('foto', $errorFoto);              // la foto es opcional
        if ($errorFoto) {
            flash('warning', $errorFoto);
        } elseif ($accion === 'nueva_mascota') {
            $error = MiMascota::crear((int)$u['id'], (int)post('categoria_id'), post('nombre'), post('raza'), post('edad'), $foto);
            $error === null ? flash('success', 'Mascota agregada a tu perfil.') : flash('warning', $error);
            if ($error !== null && $foto) { @unlink(BASE_PATH . '/uploads/' . $foto); }   // no dejar fotos huérfanas
        } else {
            $error = MiMascota::actualizar((int)post('id'), (int)$u['id'], (int)post('categoria_id'), post('nombre'), post('raza'), post('edad'), $foto);
            $error === null ? flash('success', 'Los datos de tu mascota se actualizaron.') : flash('warning', $error);
            if ($error !== null && $foto) { @unlink(BASE_PATH . '/uploads/' . $foto); }
        }
    } elseif ($accion === 'cancelar_cita') {
        // Solo puede cancelar sus propias citas
        $mia = consulta_una('SELECT id FROM citas WHERE id = :id AND usuario_id = :u', [':id' => (int)post('id'), ':u' => (int)$u['id']]);
        if ($mia) { Cita::cambiarEstado((int)$mia['id'], 'cancelada'); flash('info', 'Cita cancelada.'); }
    } elseif ($accion === 'cambiar_password') {
        $nueva = post_raw('nueva');
        if ($nueva !== post_raw('confirmar')) {
            flash('warning', 'Las contraseñas nuevas no coinciden.');
        } else {
            $error = Usuario::cambiarPassword((int)$u['id'], post_raw('actual'), $nueva);
            $error === null ? flash('success', 'Tu contraseña se actualizó.') : flash('warning', $error);
        }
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
    'actividad' => Auditoria::deUsuario((int)$u['id'], '', 1, 5)['items'],
]);
