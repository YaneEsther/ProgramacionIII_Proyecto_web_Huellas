<?php
require __DIR__ . '/app/bootstrap.php';

$tipo = isset($_GET['tipo']) && is_string($_GET['tipo']) ? $_GET['tipo'] : '';
$cat  = max(0, (int)($_GET['cat'] ?? 0));
$q    = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 60)) : '';

render('tienda', [
    'titulo' => 'Tienda', 'activo' => 'tienda',
    'productos' => Producto::catalogo($tipo, $cat, $q),
    'tipo' => $tipo, 'cat' => $cat, 'q' => $q,
    'categorias' => Mascota::categorias(),
    'clinica' => Clinica::principal(),
]);
