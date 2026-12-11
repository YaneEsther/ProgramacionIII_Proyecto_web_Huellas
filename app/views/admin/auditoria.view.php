<?php
$qs = function (array $extra = []) use ($f, $pestana): string {
    $q = array_filter(array_merge($f, ['vista' => $pestana], $extra), fn($v) => $v !== '' && $v !== null);
    return url('admin/auditoria.php') . ($q ? '?' . http_build_query($q) : '');
};
$totalPapelera = count($papelera['mascota']) + count($papelera['usuario']) + count($papelera['servicio']);
?>
<div class="mb-3">
  <h1 class="section-title">Auditoría y papelera</h1>
  <p class="text-muted mb-0">Aquí queda el registro de quién creó, editó, eliminó o restauró algo. Solo el administrador puede ver esta página. Nada de lo que se elimina se borra de la base de datos.</p>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
  <a class="filter-pill <?= $pestana === 'historial' ? 'active' : '' ?>" href="<?= e(url('admin/auditoria.php')) ?>"><i class="fa-solid fa-clipboard-list me-1"></i>Historial</a>
  <a class="filter-pill <?= $pestana === 'papelera' ? 'active' : '' ?>" href="<?= e(url('admin/auditoria.php?vista=papelera')) ?>"><i class="fa-solid fa-trash-can-arrow-up me-1"></i>Papelera (<?= (int)$totalPapelera ?>)</a>
</div>

<?php if ($pestana === 'historial'): ?>
  <form method="GET" class="h-card pad mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-6 col-lg-2"><label class="form-label small mb-1" for="f_ent">Sobre qué</label>
        <select class="form-select form-select-sm" id="f_ent" name="entidad"><option value="">Todo</option>
          <?php foreach (Auditoria::ENTIDADES as $k => $v): ?><option value="<?= e($k) ?>" <?= $f['entidad'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
      <div class="col-6 col-lg-2"><label class="form-label small mb-1" for="f_acc">Acción</label>
        <select class="form-select form-select-sm" id="f_acc" name="accion"><option value="">Todas</option>
          <?php foreach (Auditoria::ACCIONES as $k => $v): ?><option value="<?= e($k) ?>" <?= $f['accion'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
      <div class="col-6 col-lg-2"><label class="form-label small mb-1" for="f_des">Desde</label><input class="form-control form-control-sm" type="date" id="f_des" name="desde" value="<?= e($f['desde']) ?>"></div>
      <div class="col-6 col-lg-2"><label class="form-label small mb-1" for="f_has">Hasta</label><input class="form-control form-control-sm" type="date" id="f_has" name="hasta" value="<?= e($f['hasta']) ?>"></div>
      <div class="col-12 col-lg-2"><label class="form-label small mb-1" for="f_q">Buscar</label><input class="form-control form-control-sm" id="f_q" name="q" maxlength="60" placeholder="Nombre o texto" value="<?= e($f['q']) ?>"></div>
      <div class="col-12 col-lg-2 d-flex gap-1"><button class="btn btn-huellas btn-sm flex-fill">Filtrar</button><a class="btn btn-soft btn-sm" href="<?= e(url('admin/auditoria.php')) ?>" title="Quitar filtros"><i class="fa-solid fa-xmark"></i></a></div>
    </div>
  </form>

  <p class="text-muted small mb-2"><?= (int)$res['total'] ?> registro<?= $res['total'] === 1 ? '' : 's' ?> · página <?= (int)$res['pagina'] ?> de <?= (int)$res['paginas'] ?></p>
  <div class="h-card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Fecha</th><th>Quién</th><th>Acción</th><th>Detalle</th><th>IP</th></tr></thead><tbody>
    <?php if (!$res['items']): ?><tr><td colspan="5" class="text-center text-muted py-4">No hay registros con esos filtros.</td></tr><?php endif; ?>
    <?php foreach ($res['items'] as $r): $antes = auditoria_pares($r['datos_antes']); $despues = auditoria_pares($r['datos_despues']); ?>
      <tr>
        <td class="text-nowrap small"><?= e(date('d/m/Y H:i', strtotime($r['creado_en']))) ?></td>
        <td class="small"><?= e($r['usuario_nombre'] ?: 'Sistema / visitante') ?><?php if ($r['usuario_rol']): ?><div class="text-muted"><?= e(Usuario::ROLES[$r['usuario_rol']] ?? $r['usuario_rol']) ?></div><?php endif; ?></td>
        <td><span class="tag <?= e(Auditoria::clase($r['accion'])) ?>"><?= e(Auditoria::ACCIONES[$r['accion']] ?? $r['accion']) ?></span>
          <div class="small text-muted mt-1"><?= e(Auditoria::ENTIDADES[$r['entidad']] ?? $r['entidad']) ?><?= $r['entidad_id'] ? ' #' . (int)$r['entidad_id'] : '' ?></div></td>
        <td class="small" style="min-width:260px"><?= e($r['descripcion']) ?>
          <?php if ($antes || $despues): ?>
            <details class="mt-1"><summary class="text-muted">Ver datos</summary>
              <div class="row g-2 mt-1">
                <?php if ($antes): ?><div class="col-12 col-md-6"><strong><?= $r['accion'] === 'eliminar' ? 'Copia del registro' : 'Antes' ?></strong>
                  <?php foreach ($antes as [$campo, $valor]): ?><div><span class="text-muted"><?= e($campo) ?>:</span> <?= e($valor) ?></div><?php endforeach; ?></div><?php endif; ?>
                <?php if ($despues): ?><div class="col-12 col-md-6"><strong>Después</strong>
                  <?php foreach ($despues as [$campo, $valor]): ?><div><span class="text-muted"><?= e($campo) ?>:</span> <?= e($valor) ?></div><?php endforeach; ?></div><?php endif; ?>
              </div></details>
          <?php endif; ?></td>
        <td class="small text-muted text-nowrap"><?= e($r['ip'] ?: '—') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody></table></div></div>

  <?php if ($res['paginas'] > 1): ?>
  <nav class="mt-4" aria-label="Páginas de la auditoría">
    <ul class="pagination justify-content-center flex-wrap">
      <li class="page-item <?= $res['pagina'] <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($qs(['pagina' => $res['pagina'] - 1])) ?>">Anterior</a></li>
      <?php for ($i = 1; $i <= $res['paginas']; $i++):
        if ($i !== 1 && $i !== $res['paginas'] && abs($i - $res['pagina']) > 2) { if (abs($i - $res['pagina']) === 3) { echo '<li class="page-item disabled"><span class="page-link">…</span></li>'; } continue; } ?>
        <li class="page-item <?= $i === $res['pagina'] ? 'active' : '' ?>"><a class="page-link" href="<?= e($qs(['pagina' => $i])) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
      <li class="page-item <?= $res['pagina'] >= $res['paginas'] ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($qs(['pagina' => $res['pagina'] + 1])) ?>">Siguiente</a></li>
    </ul>
  </nav>
  <?php endif; ?>

<?php else: ?>
  <div class="disclaimer mb-4"><i class="fa-solid fa-circle-info me-1"></i>Esto es lo que se "eliminó". Sigue guardado en la base de datos; al restaurarlo vuelve a verse en el sistema. (Las solicitudes pendientes que se rechazaron al eliminar una mascota no se reabren.)</div>
  <?php if ($totalPapelera === 0): ?><div class="h-card pad text-center text-muted">La papelera está vacía.</div><?php endif; ?>

  <?php
  $bloques = [
    'mascota'  => ['Mascotas', 'fa-paw'],
    'usuario'  => ['Cuentas de usuario', 'fa-users-gear'],
    'servicio' => ['Servicios de la clínica', 'fa-stethoscope'],
  ];
  foreach ($bloques as $clave => [$titulo, $icono]):
    if (!$papelera[$clave]) { continue; } ?>
    <h2 class="h5 mt-4"><i class="fa-solid <?= e($icono) ?> me-2" style="color:var(--h-orange)"></i><?= e($titulo) ?></h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0 align-middle">
      <thead><tr><th>Nombre</th><th>Eliminado</th><th>Por</th><th class="text-end">Acción</th></tr></thead><tbody>
      <?php foreach ($papelera[$clave] as $x): ?>
        <tr>
          <td><strong><?= e($x['nombre']) ?></strong>
            <div class="small text-muted"><?php
              if ($clave === 'mascota') { echo e($x['categoria_nombre'] . ' · ' . estado_texto($x['estado'])); }
              elseif ($clave === 'usuario') { echo e($x['email'] . ' · ' . (Usuario::ROLES[$x['rol']] ?? $x['rol'])); }
              else { echo e(Clinica::TIPOS[$x['tipo']] ?? $x['tipo']); } ?></div></td>
          <td class="small text-nowrap"><?= e(date('d/m/Y H:i', strtotime($x['eliminado_en']))) ?></td>
          <td class="small"><?= e($x['eliminado_por_nombre'] ?: '—') ?></td>
          <td class="text-end"><form method="POST" class="d-inline"><?= csrf_campo() ?>
            <input type="hidden" name="accion" value="restaurar"><input type="hidden" name="entidad" value="<?= e($clave) ?>"><input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
            <button class="btn btn-mint btn-sm"><i class="fa-solid fa-rotate-left me-1"></i>Restaurar</button></form></td>
        </tr>
      <?php endforeach; ?>
    </tbody></table></div></div>
  <?php endforeach; ?>
<?php endif; ?>
