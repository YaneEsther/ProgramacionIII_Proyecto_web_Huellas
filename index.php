<?php
require __DIR__ . '/app/bootstrap.php';

// Pedir adopción (requiere sesión). Se procesa por POST con token CSRF.
if (es_post() && post('accion') === 'solicitar') {
    csrf_validar();
    $u = requiere_login();
    $error = Solicitud::crear((int)post('mascota_id'), $u, post('mensaje'));
    $error === null
        ? flash('success', '¡Solicitud enviada! El equipo de Huellas la revisará pronto.')
        : flash('warning', $error);
    redirigir('index.php');
}

$cat    = max(0, (int)($_GET['cat'] ?? 0));
$q      = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 60)) : '';
$pagina = max(1, (int)($_GET['pagina'] ?? 1));

render('inicio', [
    'titulo'     => 'Adopta una mascota',
    'activo'     => 'mascotas',
    'resumen'    => Mascota::resumen(),
    'categorias' => Mascota::porCategoria(),
    'productos'  => (int)escalar('SELECT COUNT(*) FROM productos WHERE activo = 1'),
    'cat' => $cat, 'q' => $q,
    'res' => Mascota::catalogo($cat, $q, $pagina),
    'yo'  => usuario_actual(),
]);
