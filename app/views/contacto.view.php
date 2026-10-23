<div class="mb-4">
  <h1 class="section-title"><i class="fa-solid fa-envelope me-2" style="color:var(--h-orange)"></i>Escríbele al administrador</h1>
  <p class="text-muted mb-0">Pide permiso para publicar una mascota en adopción, deja una sugerencia o haz una consulta. La respuesta aparece abajo, en esta misma página.</p>
</div>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="h-card pad">
      <form method="POST" action="<?= e(url('contacto.php')) ?>" data-validar>
        <?= csrf_campo() ?>
        <div class="mb-3">
          <label class="form-label" for="tipo">Motivo</label>
          <select class="form-select" id="tipo" name="tipo" required data-msg="Elige un motivo.">
            <?php foreach (Mensaje::TIPOS as $clave => $texto): ?><option value="<?= e($clave) ?>" <?= $d['tipo'] === $clave ? 'selected' : '' ?>><?= e($texto) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label" for="asunto">Asunto</label>
          <input class="form-control" id="asunto" name="asunto" value="<?= e($d['asunto']) ?>" minlength="3" maxlength="100" required placeholder="Ej: Quiero dar en adopción a mi gata">
        </div>
        <div class="mb-3">
          <label class="form-label" for="mensaje">Mensaje</label>
          <textarea class="form-control" id="mensaje" name="mensaje" rows="5" minlength="10" maxlength="1000" required
                    data-msg="Escribe al menos 10 caracteres."><?= e($d['mensaje']) ?></textarea>
          <div class="form-text">Si quieres publicar una mascota, cuéntanos su especie, edad y por qué buscas un hogar para ella.</div>
        </div>
        <button class="btn btn-huellas w-100" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Enviar mensaje</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <h2 class="h5">Mis mensajes</h2>
    <?php if (!$mensajes): ?><div class="h-card pad text-center text-muted">Todavía no has enviado mensajes.</div><?php endif; ?>
    <?php foreach ($mensajes as $m): ?>
      <div class="h-card pad mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
          <strong><?= e($m['asunto']) ?></strong>
          <span class="tag <?= e(etiqueta_estado($m['estado'])) ?>"><?= $m['estado'] === 'resuelto' ? 'Respondido' : e(estado_texto($m['estado'])) ?></span>
        </div>
        <div class="small text-muted mb-2"><?= e(Mensaje::TIPOS[$m['tipo']] ?? $m['tipo']) ?> · <?= e(date('d/m/Y H:i', strtotime($m['creado_en']))) ?></div>
        <p class="mb-2" style="white-space:pre-line"><?= e($m['mensaje']) ?></p>
        <?php if ($m['respuesta']): ?>
          <div class="disclaimer"><strong><i class="fa-solid fa-reply me-1"></i>Respuesta del administrador</strong>
            <div style="white-space:pre-line"><?= e($m['respuesta']) ?></div></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>
