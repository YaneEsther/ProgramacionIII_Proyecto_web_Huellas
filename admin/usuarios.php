<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin']);            // solo administradores gestionan usuarios y permisos

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    $id = (int)post('id');
    $destino = Usuario::porId($id);
    $soyYo = $destino && (int)$destino['id'] === (int)$u['id'];
    $cierraSesion = false;

    if ($accion === 'crear') {
        $error = Usuario::crear(post('nombre'), post('email'), post_raw('password'), post('rol', 'usuario'));
        $error === null ? flash('success', 'Cuenta creada.') : flash('danger', $error);
    } elseif (!$destino) {
        flash('danger', 'Usuario no encontrado.');
    } elseif ($accion === 'rol') {
        $error = Usuario::cambiarRol($id, post('rol'));
        if ($error) { flash('warning', $error); }
        else { flash('success', 'Permisos actualizados.'); $cierraSesion = $soyYo && post('rol') !== 'admin'; }
    } elseif ($accion === 'desactivar' || $accion === 'activar') {
        $error = Usuario::cambiarActivo($id, $accion === 'activar');
        if ($error) { flash('warning', $error); }
        else { flash('success', $accion === 'activar' ? 'Cuenta activada.' : 'Cuenta desactivada.'); $cierraSesion = $soyYo && $accion === 'desactivar'; }
    } elseif ($accion === 'eliminar') {
        $error = Usuario::eliminar($id);
        if ($error) { flash('warning', $error); }
        else { flash('success', 'Cuenta eliminada.'); $cierraSesion = $soyYo; }
    } elseif ($accion === 'password') {
        $error = Usuario::restablecerPassword($id, post_raw('password'));
        $error === null ? flash('success', 'Contraseña restablecida.') : flash('danger', $error);
    }
    if ($cierraSesion) { redirigir('mi_cuenta.php'); }
    redirigir('admin/usuarios.php');
}

$lista = Usuario::listar();
$unico = null;                                   // id del único admin activo (si solo hay uno)
foreach ($lista as $f) { if ($f['rol'] === 'admin' && (int)$f['activo'] === 1 && Usuario::adminsActivos() <= 1) { $unico = (int)$f['id']; } }

render('admin/usuarios', ['titulo' => 'Usuarios y permisos', 'activo' => 'usuarios', 'lista' => $lista, 'yo' => $u, 'unico' => $unico], 'admin');
