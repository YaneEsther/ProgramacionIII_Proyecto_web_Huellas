<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin']);          // SOLO el administrador ve la auditoría y la papelera (el editor recibe 403)

// Restaurar algo de la papelera (por POST + CSRF). La restauración también queda registrada en la auditoría.
if (es_post()) {
    csrf_validar();
    $id = (int)post('id');
    if (post('accion') === 'restaurar') {
        $entidad = post('entidad');
        if ($entidad === 'mascota')       { $error = Mascota::restaurar($id); }
        elseif ($entidad === 'usuario')   { $error = Usuario::restaurar($id); }
        elseif ($entidad === 'servicio')  { $error = Clinica::restaurarServicio($id); }
        else                              { $error = 'Elige qué restaurar.'; }
        $error === null ? flash('success', 'Restaurado. Ya vuelve a verse en el sistema.') : flash('warning', $error);
    }
    redirigir('admin/auditoria.php?vista=papelera');
}

$pestana = ($_GET['vista'] ?? '') === 'papelera' ? 'papelera' : 'historial';
$filtros = [];
foreach (['entidad', 'accion', 'q', 'desde', 'hasta'] as $campo) {
    $filtros[$campo] = isset($_GET[$campo]) && is_string($_GET[$campo]) ? trim(mb_substr($_GET[$campo], 0, 60)) : '';
}

render('admin/auditoria', [
    'titulo' => 'Auditoría', 'activo' => 'auditoria', 'pestana' => $pestana, 'f' => $filtros,
    'res' => $pestana === 'historial' ? Auditoria::listar($filtros, max(1, (int)($_GET['pagina'] ?? 1))) : null,
    'papelera' => Auditoria::papelera(),
], 'admin');
