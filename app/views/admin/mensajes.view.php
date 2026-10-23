<div class="mb-3">
  <h1 class="section-title">Mensajes</h1>
  <p class="text-muted mb-0">Solicitudes para publicar mascotas, sugerencias y consultas de los usuarios.</p>
</div>
<div class="d-flex flex-wrap gap-2 mb-4">
  <?php foreach (['' => 'Todos', 'nuevo' => 'Nuevos', 'leido' => 'Leídos', 'resuelto' => 'Respondidos'] as $clave => $texto): ?>
    <a class="filter-pill <?= $estado === $clave ? 'active' : '' ?>" href="<?= e(url('admin/mensajes.php') . ($clave ? '?estado=' . $clave : '')) ?>"><?= e($texto) ?></a>
  <?php endforeach; ?>
</div>
<?php if (!$lista): ?><div class="h-card pad text-center text-muted">No hay mensajes en esta vista.</div><?php endif; ?>
<?php foreach ($lista as $m): ?>
  <div class="h-card pad mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
      <div>
        <strong><?= e($m['asunto']) ?></strong>
        <div class="small text-muted"><?= e($m['autor']) ?> (<?= e($m['autor_email']) ?>) · <?= e(date('d/m/Y H:i', strtotime($m['creado_en']))) ?></div>
      </div>
      <div class="d-flex gap-1 flex-wrap">
        <span class="tag tag-orange"><?= e(Mensaje::TIPOS[$m['tipo']] ?? $m['tipo']) ?></span>
        <span class="tag <?= e(etiqueta_estado($m['estado'])) ?>"><?= $m['estado'] === 'resuelto' ? 'Respondido' : e(estado_texto($m['estado'])) ?></span>
      </div>
    </div>
    <p class="my-3" style="white-space:pre-line"><?= e($m['mensaje']) ?></p>
    <?php if ($m['respuesta']): ?>
      <div class="disclaimer mb-3"><strong>Tu respuesta</strong><div style="white-space:pre-line"><?= e($m['respuesta']) ?></div></div>
    <?php endif; ?>
    <div class="d-flex flex-wrap gap-2">
      <button class="btn btn-huellas btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalResponder" data-f-id="<?= (int)$m['id'] ?>" data-f-para="<?= e($m['autor']) ?>" data-f-respuesta="<?= e($m['respuesta']) ?>"><i class="fa-solid fa-reply me-1"></i>Responder</button>
      <?php if ($m['tipo'] === 'publicar_mascota' && $m['autor_rol'] === 'usuario'): ?>
        <button class="btn btn-mint btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="permiso_editor" data-id="<?= (int)$m['id'] ?>"
                data-texto="¿Darle a <?= e($m['autor']) ?> el rol de editor para que pueda publicar mascotas? Solo verá y gestionará las que él/ella publique." data-boton="Sí, dar permiso"><i class="fa-solid fa-user-check me-1"></i>Dar permiso de editor</button>
      <?php endif; ?>
      <?php if ($m['estado'] === 'nuevo'): ?>
        <form method="POST" class="d-inline"><?= csrf_campo() ?><input type="hidden" name="accion" value="leido"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-soft btn-sm">Marcar leído</button></form>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

<div class="modal fade" id="modalResponder" tabindex="-1" aria-labelledby="tituloRp" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" data-validar><?= csrf_campo() ?><input type="hidden" name="accion" value="responder"><input type="hidden" name="id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloRp">Responder mensaje</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="rp_para">Para</label><input class="form-control mb-3" id="rp_para" name="para" readonly>
        <label class="form-label" for="rp_txt">Respuesta</label><textarea class="form-control" id="rp_txt" name="respuesta" rows="4" minlength="2" maxlength="1000" required></textarea>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas">Enviar respuesta</button></div>
    </form>
  </div></div>
</div>
