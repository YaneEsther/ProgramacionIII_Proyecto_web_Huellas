<?php
require __DIR__ . '/app/bootstrap.php';

$u = usuario_actual();

// Agendar un chequeo para una de MIS mascotas (adoptada o propia)
if (es_post() && post('accion') === 'agendar') {
    csrf_validar();
    $u = requiere_login();
    $error = Cita::crear((int)$u['id'], (int)post('mi_mascota_id'), (int)post('servicio_id'), post('fecha'), post('nota'));
    $error === null ? flash('success', 'Cita solicitada. La clínica la confirmará pronto.') : flash('warning', $error);
    redirigir('clinica.php');
}

$cat = max(0, (int)($_GET['cat'] ?? 0));
render('clinica', [
    'titulo' => 'Clínica aliada', 'activo' => 'clinica',
    'clinica' => Clinica::principal(),
    'servicios' => Clinica::servicios($cat),
    'categorias' => Mascota::categorias(),
    'cat' => $cat, 'yo' => $u,
    'misMascotas' => $u ? MiMascota::deUsuario((int)$u['id']) : [],
    'recomendados' => Producto::catalogo('', 0, ''),
]);
