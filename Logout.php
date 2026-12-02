<?php
require __DIR__ . '/app/bootstrap.php';

// Cerrar sesión solo por POST + token CSRF (evita que otra web cierre tu sesión con un enlace)
if (es_post()) {
    csrf_validar();
    if ($quien = usuario_actual()) {
        Auditoria::registrar('logout', 'sesion', (int)$quien['id'], 'Cerró sesión');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $c = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $c['path'], $c['domain'] ?? '', $c['secure'], $c['httponly']);
    }
    session_destroy();
    session_start();
    flash('info', 'Cerraste sesión. ¡Hasta pronto!');
}
redirigir('index.php');
