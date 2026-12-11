<?php
/**
 * Arranque común: sesión segura, rutas base, conexión, helpers y modelos.
 * Cada controlador (index.php, admin/*.php, ...) empieza con require 'app/bootstrap.php'.
 */
define('BASE_PATH', dirname(__DIR__));

// URL base (sirve en la raíz, en una subcarpeta, y dentro de /admin o /api)
$dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
foreach (['/admin', '/api'] as $sub) {
    if (substr($dir, -strlen($sub)) === $sub) { $dir = substr($dir, 0, -strlen($sub)); }
}
define('BASE_URL', $dir . '/');

// Cabeceras de seguridad básicas
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,       // JS no puede leer la cookie de sesión
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('huellas_sid');   // nombre propio: en XAMPP varios proyectos comparten localhost
session_start();

require_once BASE_PATH . '/app/config/conexion.php';
date_default_timezone_set(config()['zona_horaria']);
require_once BASE_PATH . '/app/helpers.php';
foreach (['Auditoria', 'Usuario', 'Mascota', 'Solicitud', 'Tienda', 'Clinica', 'Mensaje', 'Recuperacion'] as $modelo) {
    require_once BASE_PATH . "/app/models/$modelo.php";
}
