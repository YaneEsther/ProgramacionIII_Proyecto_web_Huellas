<?php
// Paso 2: el usuario abre el enlace recibido y crea su contraseña nueva.
require __DIR__ . '/app/bootstrap.php';

if (usuario_actual()) { redirigir('mi_cuenta.php'); }

$token = es_post() ? post('token') : (isset($_GET['token']) && is_string($_GET['token']) ? $_GET['token'] : '');
$fila  = Recuperacion::validar($token);
$error = '';

if ($fila && es_post()) {
    csrf_validar();
    $pass = post_raw('password');
    $conf = post_raw('confirmar');
    if ($pass !== $conf) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $error = Recuperacion::usar($token, $pass) ?? '';
        if ($error === '') {
            flash('success', 'Listo, tu contraseña se actualizó. Ya puedes iniciar sesión.');
            redirigir('login.php');
        }
    }
}
render('restablecer', ['titulo' => 'Crear contraseña nueva', 'valido' => (bool)$fila, 'token' => $token, 'error' => $error,
                       'nombre' => $fila['nombre'] ?? '', 'subtitulo' => 'Crea una contraseña nueva'], 'auth');
