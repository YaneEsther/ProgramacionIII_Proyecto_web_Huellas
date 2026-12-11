<?php
// Endpoint JSON del catálogo de inicio: lo llama assets/js/huellas.js con fetch() para filtrar
// por categoría, buscar y paginar SIN recargar la página (así la pantalla no sube al principio).
require dirname(__DIR__) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

$cat    = max(0, (int)($_GET['cat'] ?? 0));
$q      = isset($_GET['q']) && is_string($_GET['q']) ? trim(mb_substr($_GET['q'], 0, 60)) : '';
$pagina = max(1, (int)($_GET['pagina'] ?? 1));

$res        = Mascota::catalogo($cat, $q, $pagina);
$categorias = Mascota::porCategoria();
$yo         = usuario_actual();

ob_start();
require BASE_PATH . '/app/views/partials/catalogo.php';
$html = ob_get_clean();

echo json_encode(['ok' => true, 'html' => $html, 'cat' => $cat, 'q' => $q, 'pagina' => $res['pagina'], 'total' => $res['total']],
                 JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
