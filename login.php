<?php
require __DIR__ . '/app/bootstrap.php';

if (usuario_actual()) { redirigir('mi_cuenta.php'); }

$error = '';
$email = '';
if (es_post()) {
    csrf_validar();
    $email = post('email');
    $pass  = $_POST['password'] ?? '';

    // Freno simple contra fuerza bruta: 5 intentos fallidos => 60 segundos de espera
    if (($_SESSION['bloqueo_hasta'] ?? 0) > time()) {
        $error = 'Demasiados intentos. Espera un minuto e inténtalo otra vez.';
    } elseif ($email !== '' && is_string($pass) && $pass !== '') {
        $u = Usuario::porEmail($email);
        if ($u && password_verify($pass, $u['password_hash'])) {
            if (!(int)$u['activo']) {
                $error = 'Tu cuenta está desactivada. Contacta a un administrador.';
            } else {
                session_regenerate_id(true);               // evita fijación de sesión
                $_SESSION['usuario_id'] = (int)$u['id'];
                unset($_SESSION['intentos'], $_SESSION['bloqueo_hasta']);
                redirigir(in_array($u['rol'], ['admin', 'editor'], true) ? 'admin/index.php' : 'mi_cuenta.php');
            }
        } else {
            $_SESSION['intentos'] = ($_SESSION['intentos'] ?? 0) + 1;
            if ($_SESSION['intentos'] >= 5) { $_SESSION['bloqueo_hasta'] = time() + 60; $_SESSION['intentos'] = 0; }
            $error = 'Correo o contraseña incorrectos.';
        }
    } else {
        $error = 'Escribe tu correo y tu contraseña.';
    }
}
render('login', ['titulo' => 'Iniciar sesión', 'error' => $error, 'email' => $email,
                 'subtitulo' => 'Adopción de mascotas'], 'auth');
