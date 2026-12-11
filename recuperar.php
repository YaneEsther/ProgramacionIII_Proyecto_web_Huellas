<?php
// Paso 1 de "¿Olvidaste tu contraseña?": el usuario escribe su correo y se le genera un enlace de un solo uso.
require __DIR__ . '/app/bootstrap.php';

if (usuario_actual()) { redirigir('mi_cuenta.php'); }

$error = '';
$email = '';
$resultado = null;
if (es_post()) {
    csrf_validar();
    $email = post('email');
    if ($email === '') {
        $error = 'Escribe tu correo electrónico.';
    } else {
        $r = Recuperacion::crear($email);
        if ($r['ok']) { $resultado = $r; } else { $error = $r['mensaje']; }
    }
}
render('recuperar', ['titulo' => 'Recuperar contraseña', 'error' => $error, 'email' => $email, 'resultado' => $resultado,
                     'subtitulo' => 'Recupera el acceso a tu cuenta'], 'auth');
