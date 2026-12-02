<?php
require __DIR__ . '/app/bootstrap.php';

if (usuario_actual()) { redirigir('mi_cuenta.php'); }

$error = '';
$email = '';
if (es_post()) {
    csrf_validar();
    $email = post('email');
    $pass  = $_POST['password'] ?? '';

    // Freno contra fuerza bruta: 5 fallos en la sesión => 60 s de espera; y 10 fallos desde la misma IP en 10 min => bloqueo
    // (el segundo se cuenta en la auditoría, así que no se evita borrando las cookies).
    if (($_SESSION['bloqueo_hasta'] ?? 0) > time() || Auditoria::fallosRecientes() >= 10) {
        $error = 'Demasiados intentos. Espera unos minutos e inténtalo otra vez.';
    } elseif ($email !== '' && is_string($pass) && $pass !== '') {
        $u = Usuario::porEmail($email);
        if ($u && password_verify($pass, $u['password_hash'])) {
            if (!(int)$u['activo'] || $u['eliminado_en'] !== null) {
                $error = 'Tu cuenta no está disponible. Contacta a un administrador.';
                Auditoria::registrar('login_fallido', 'sesion', (int)$u['id'], 'Intento de ingreso a una cuenta desactivada o eliminada: ' . mb_substr($email, 0, 100), null, null, $u);
            } else {
                session_regenerate_id(true);               // evita fijación de sesión
                $_SESSION['usuario_id'] = (int)$u['id'];
                unset($_SESSION['intentos'], $_SESSION['bloqueo_hasta']);
                Auditoria::registrar('login', 'sesion', (int)$u['id'], 'Inició sesión', null, null, $u);
                redirigir(in_array($u['rol'], ['admin', 'editor'], true) ? 'admin/index.php' : 'mi_cuenta.php');
            }
        } else {
            $_SESSION['intentos'] = ($_SESSION['intentos'] ?? 0) + 1;
            if ($_SESSION['intentos'] >= 5) { $_SESSION['bloqueo_hasta'] = time() + 60; $_SESSION['intentos'] = 0; }
            $error = 'Correo o contraseña incorrectos.';
            Auditoria::registrar('login_fallido', 'sesion', null, 'Intento fallido de inicio de sesión con el correo ' . mb_substr($email, 0, 100));
        }
    } else {
        $error = 'Escribe tu correo y tu contraseña.';
    }
}
render('login', ['titulo' => 'Iniciar sesión', 'error' => $error, 'email' => $email,
                 'subtitulo' => 'Adopción de mascotas'], 'auth');
