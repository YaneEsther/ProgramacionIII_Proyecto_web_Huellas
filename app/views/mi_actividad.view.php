<?php
$url = function (array $extra) use ($tipo): string {
    $q = array_filter(array_merge(['tipo' => $tipo], $extra), fn($v) => $v !== '' && $v !== null);
    return url('mi_actividad.php') . ($q ? '?' . http_build_query($q) : '');
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div>
    <h1 class="section-title mb-1">Mi actividad</h1>
    <p class="text-muted mb-0">Todo lo que has hecho en Huellas: solicitudes, compras, citas, mascotas, mensajes y cambios de tu cuenta. Solo tú puedes ver este historial.</p>
  </div>
  <a class="btn btn-soft" href="<?= e(url('mi_cuenta.php')) ?>"><i class="fa-solid fa-arrow-left me-2"></i>Volver a mi cuenta</a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 align-items-end mb-3" action="<?= e(url('mi_actividad.php')) ?>">
  <div><label class="form-label small mb-1" for="tipo">Mostrar</label>
    <select class="form-select form-select-sm" id="tipo" name="tipo">
      <option value="">Todo</option>
      <?php foreach (Auditoria::ENTIDADES as $k => $v): ?><option value="<?= e($k) ?>" <?= $tipo === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
    </select></div>
  <button class="btn btn-huellas btn-sm">Filtrar</button>
  <?php if ($tipo !== ''): ?><a class="btn btn-soft btn-sm" href="<?= e(url('mi_actividad.php')) ?>">Quitar filtro</a><?php endif; ?>
</form>

<p class="text-muted small mb-2"><?= (int)$res['total'] ?> movimiento<?= $res['total'] === 1 ? '' : 's' ?> · página <?= (int)$res['pagina'] ?> de <?= (int)$res['paginas'] ?></p>
<div class="h-card"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Fecha</th><th>Qué hiciste</th><th>Detalle</th></tr></thead><tbody>
  <?php if (!$res['items']): ?><tr><td colspan="3" class="text-center text-muted py-4">Todavía no hay movimientos<?= $tipo !== '' ? ' de este tipo' : '' ?>.</td></tr><?php endif; ?>
  <?php foreach ($res['items'] as $r): ?>
    <tr>
      <td class="text-nowrap small"><?= e(date('d/m/Y H:i', strtotime($r['creado_en']))) ?></td>
      <td><span class="tag <?= e(Auditoria::clase($r['accion'])) ?>"><?= e(Auditoria::ACCIONES[$r['accion']] ?? $r['accion']) ?></span>
        <div class="small text-muted mt-1"><?= e(Auditoria::ENTIDADES[$r['entidad']] ?? $r['entidad']) ?></div></td>
      <td class="small"><?= e($r['descripcion']) ?></td>
    </tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<?php if ($res['paginas'] > 1): ?>
<nav class="mt-4" aria-label="Páginas del historial">
  <ul class="pagination justify-content-center flex-wrap">
    <li class="page-item <?= $res['pagina'] <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($url(['pagina' => $res['pagina'] - 1])) ?>">Anterior</a></li>
    <?php for ($i = 1; $i <= $res['paginas']; $i++): ?>
      <li class="page-item <?= $i === $res['pagina'] ? 'active' : '' ?>"><a class="page-link" href="<?= e($url(['pagina' => $i])) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
    <li class="page-item <?= $res['pagina'] >= $res['paginas'] ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($url(['pagina' => $res['pagina'] + 1])) ?>">Siguiente</a></li>
  </ul>
</nav>
<?php endif; ?>
