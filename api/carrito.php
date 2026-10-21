<?php
// Endpoint JSON para agregar al carrito con fetch() sin recargar la página.
require dirname(__DIR__) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
if (!es_post()) { http_response_code(405); echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']); exit; }
csrf_validar();

$error = Carrito::agregar((int)post('id'), 1);
echo json_encode([
    'ok'       => $error === null,
    'mensaje'  => $error ?? 'Agregado al carrito.',
    'unidades' => Carrito::unidades(),
]);
