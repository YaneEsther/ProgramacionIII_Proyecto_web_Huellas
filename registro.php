<?php
require __DIR__ . '/app/bootstrap.php';

if (usuario_actual()) { redirigir('mi_cuenta.php'); }

$error = '';
$d = ['nombre' => '', 'email' => ''];
if (es_post()) {
    csrf_validar();
    $d = ['nombre' => post('nombre'), 'email' => post('email')];
    $pass = $_POST['password'] ?? '';
    $conf = $_POST['confirmar'] ?? '';
    if (!is_string($pass) || $pass !== $conf) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        // Todo registro público entra como "usuario"; solo un administrador puede dar otros roles.
        $error = Usuario::crear($d['nombre'], $d['email'], $pass, 'usuario');
        if ($error === null) {
            flash('success', '¡Cuenta creada! Ya puedes iniciar sesión.');
            redirigir('login.php');
        }
    }
}
render('registro', ['titulo' => 'Crear cuenta', 'error' => $error, 'd' => $d, 'subtitulo' => 'Únete a nuestra familia'], 'auth');
