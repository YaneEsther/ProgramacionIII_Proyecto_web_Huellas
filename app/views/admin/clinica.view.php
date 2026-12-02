<?php $vacio = ['id' => '', 'nombre' => '', 'tipo' => 'chequeo', 'categoria_id' => '', 'frecuencia' => '', 'precio_ref' => '', 'descripcion' => '']; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h1 class="section-title mb-0">Clínica y citas</h1><p class="text-muted mb-0"><?= e($clinica['nombre'] ?? '') ?> · servicios, recomendaciones y citas de los usuarios.</p></div>
  <button class="btn btn-huellas js-editar" data-bs-toggle="modal" data-bs-target="#modalServicio"<?= data_f($vacio) ?>><i class="fa-solid fa-plus me-2"></i>Nuevo servicio</button>
</div>
<div class="h-card mb-5"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Servicio</th><th>Tipo</th><th>Para</th><th>Frecuencia</th><th class="text-end">Acciones</th></tr></thead><tbody>
  <?php foreach ($servicios as $s): ?>
    <tr><td><strong><?= e($s['nombre']) ?></strong></td><td><?= e(Clinica::TIPOS[$s['tipo']] ?? $s['tipo']) ?></td><td><?= e($s['categoria_nombre'] ?? 'Todas') ?></td><td class="small"><?= e($s['frecuencia']) ?></td>
      <td class="text-end text-nowrap">
        <button class="btn btn-soft btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalServicio"<?= data_f([
          'id' => $s['id'], 'nombre' => $s['nombre'], 'tipo' => $s['tipo'], 'categoria_id' => $s['categoria_id'], 'frecuencia' => $s['frecuencia'],
          'precio_ref' => $s['precio_ref'], 'descripcion' => $s['descripcion']]) ?>><i class="fa-solid fa-pen"></i></button>
        <button class="btn btn-peligro btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="eliminar" data-id="<?= (int)$s['id'] ?>"
                data-texto="¿Eliminar el servicio «<?= e($s['nombre']) ?>»? Dejará de mostrarse, pero queda guardado y puedes restaurarlo desde Auditoría y papelera." data-boton="Sí, eliminar"><i class="fa-solid fa-trash"></i></button></td></tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<h2 class="h4">Citas de los usuarios</h2>
<div class="h-card"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Fecha</th><th>Mascota</th><th>Dueño</th><th>Servicio</th><th>Estado</th></tr></thead><tbody>
  <?php if (!$citas): ?><tr><td colspan="5" class="text-center text-muted py-3">Aún no hay citas.</td></tr><?php endif; ?>
  <?php foreach ($citas as $c): ?>
    <tr><td><?= e(date('d/m/Y', strtotime($c['fecha_cita']))) ?></td><td><?= e($c['mascota']) ?></td><td><?= e($c['dueno']) ?></td><td><?= e($c['servicio']) ?><?php if ($c['nota']): ?><div class="small text-muted"><?= e($c['nota']) ?></div><?php endif; ?></td>
      <td><form method="POST" class="d-flex gap-1" style="min-width:220px"><?= csrf_campo() ?><input type="hidden" name="accion" value="cita"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <select class="form-select form-select-sm" name="estado" aria-label="Estado de la cita <?= (int)$c['id'] ?>"><?php foreach (['pendiente', 'confirmada', 'completada', 'cancelada'] as $est): ?><option value="<?= e($est) ?>" <?= $c['estado'] === $est ? 'selected' : '' ?>><?= e(ucfirst($est)) ?></option><?php endforeach; ?></select>
        <button class="btn btn-soft btn-sm">OK</button></form></td></tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<div class="modal fade" id="modalServicio" tabindex="-1" aria-labelledby="tituloSv" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" data-validar><?= csrf_campo() ?><input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloSv">Servicio de la clínica</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body"><div class="row g-3">
        <div class="col-12"><label class="form-label" for="s_n">Nombre</label><input class="form-control" id="s_n" name="nombre" maxlength="80" required></div>
        <div class="col-md-6"><label class="form-label" for="s_t">Tipo</label><select class="form-select" id="s_t" name="tipo"><?php foreach (Clinica::TIPOS as $k => $v): ?><option value="<?= e($k) ?>"><?= e($v) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-6"><label class="form-label" for="s_c">Para</label><select class="form-select" id="s_c" name="categoria_id"><option value="">Todas</option><?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-8"><label class="form-label" for="s_f">Frecuencia</label><input class="form-control" id="s_f" name="frecuencia" maxlength="80"></div>
        <div class="col-md-4"><label class="form-label" for="s_p">Precio ref.</label><input class="form-control" type="number" step="0.01" min="0" id="s_p" name="precio_ref"></div>
        <div class="col-12"><label class="form-label" for="s_d">Descripción</label><textarea class="form-control" id="s_d" name="descripcion" rows="3" maxlength="300"></textarea></div>
        <div class="col-12"><div class="disclaimer">No escribas dosis: los medicamentos se recomiendan de forma general y solo tras consulta.</div></div>
      </div></div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas">Guardar</button></div>
    </form>
  </div></div>
</div>
