<h1 class="section-title">Solicitudes de adopción</h1>
<p class="text-muted">Al aprobar una solicitud, la mascota pasa al historial de adoptadas y se agrega a "Mis mascotas" del adoptante. Las demás solicitudes de esa mascota se rechazan.</p>
<div class="h-card mb-5"><div class="table-responsive"><table class="table mb-0">
  <thead><tr><th>Mascota</th><th>Solicitante</th><th>Mensaje</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead><tbody>
  <?php if (!$lista): ?><tr><td colspan="5" class="text-center text-muted py-4">No hay solicitudes.</td></tr><?php endif; ?>
  <?php foreach ($lista as $s): ?>
    <tr>
      <td><strong><?= e($s['mascota_nombre']) ?></strong></td>
      <td><?= e($s['nombre_solicitante']) ?><div class="small text-muted"><?= e($s['email_solicitante']) ?></div></td>
      <td class="small" style="max-width:280px"><?= e($s['mensaje']) ?></td>
      <td><span class="tag <?= e(etiqueta_estado($s['estado'])) ?>"><?= e(estado_texto($s['estado'])) ?></span></td>
      <td class="text-end text-nowrap">
        <?php if ($s['estado'] === 'pendiente' && $s['mascota_estado'] !== 'adoptada'): ?>
          <form method="POST" class="d-inline"><?= csrf_campo() ?><input type="hidden" name="accion" value="aprobar"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-mint btn-sm"><i class="fa-solid fa-check"></i> Aprobar</button></form>
          <button class="btn btn-peligro btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="rechazar" data-id="<?= (int)$s['id'] ?>"
                  data-texto="¿Rechazar la solicitud de <?= e($s['nombre_solicitante']) ?>?" data-boton="Sí, rechazar"><i class="fa-solid fa-xmark"></i> Rechazar</button>
        <?php else: ?><span class="text-muted small">—</span><?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<h2 class="h4"><i class="fa-solid fa-box-archive me-2" style="color:var(--h-orange)"></i>Historial de adopciones</h2>
<div class="h-card"><div class="table-responsive"><table class="table mb-0">
  <thead><tr><th>Mascota</th><th>Categoría</th><th>Adoptante</th><th>Fecha</th></tr></thead><tbody>
  <?php if (!$adoptadas): ?><tr><td colspan="4" class="text-center text-muted py-3">Aún no hay adopciones.</td></tr><?php endif; ?>
  <?php foreach ($adoptadas as $a): ?><tr><td><strong><?= e($a['nombre']) ?></strong></td><td><?= e($a['categoria_nombre']) ?></td><td><?= e($a['adoptante'] ?: '—') ?></td><td><?= e(date('d/m/Y', strtotime($a['fecha_adopcion']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
