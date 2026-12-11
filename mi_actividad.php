<?php
// "Mi actividad": historial de todo lo que el usuario hizo en el sitio (solo ve lo suyo).
require __DIR__ . '/app/bootstrap.php';
$u = requiere_login();

$tipo   = isset($_GET['tipo']) && is_string($_GET['tipo']) ? $_GET['tipo'] : '';
$pagina = max(1, (int)($_GET['pagina'] ?? 1));

render('mi_actividad', [
    'titulo' => 'Mi actividad', 'activo' => '', 'yo' => $u,
    'tipo' => isset(Auditoria::ENTIDADES[$tipo]) ? $tipo : '',
    'res'  => Auditoria::deUsuario((int)$u['id'], $tipo, $pagina, 10),
]);
