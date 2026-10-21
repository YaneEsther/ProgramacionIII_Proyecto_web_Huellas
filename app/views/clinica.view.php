<?php
$agrupados = [];
foreach ($servicios as $s) { $agrupados[$s['tipo']][] = $s; }
$iconos = ['chequeo' => 'fa-clipboard-check', 'vacuna' => 'fa-syringe', 'medicamento' => 'fa-pills'];
$conClinica = array_filter($recomendados, function ($p) { return !empty($p['clinica_id']); });
?>
<?php if ($clinica): ?>
<div class="h-card pad mb-4">
  <div class="row g-3 align-items-center">
    <div class="col-md-8">
      <h1 class="section-title"><i class="fa-solid fa-stethoscope me-2" style="color:var(--h-orange)"></i><?= e($clinica['nombre']) ?></h1>
      <p class="text-muted mb-2"><?= e($clinica['descripcion']) ?></p>
      <div class="small d-flex flex-wrap gap-3">
        <span><i class="fa-solid fa-location-dot me-1" style="color:var(--h-orange)"></i><?= e($clinica['direccion']) ?></span>
        <span><i class="fa-solid fa-phone me-1" style="color:var(--h-orange)"></i><?= e($clinica['telefono']) ?></span>
        <span><i class="fa-solid fa-clock me-1" style="color:var(--h-orange)"></i><?= e($clinica['horario']) ?></span>
      </div>
    </div>
    <div class="col-md-4"><div class="disclaimer"><i class="fa-solid fa-circle-info me-1"></i>Información orientativa. Ningún medicamento se receta sin consulta veterinaria previa.</div></div>
  </div>
</div>
<?php endif; ?>

<div class="d-flex flex-wrap gap-2 mb-4">
  <span class="small text-muted align-self-center me-1">Ver servicios para:</span>
  <a class="filter-pill <?= $cat === 0 ? 'active' : '' ?>" href="<?= e(url('clinica.php')) ?>">Todas</a>
  <?php foreach ($categorias as $c): ?>
    <a class="filter-pill <?= $cat === (int)$c['id'] ? 'active' : '' ?>" href="<?= e(url('clinica.php') . '?cat=' . (int)$c['id']) ?>"><i class="fa-solid <?= e(icono_categoria($c['nombre'])) ?> me-1"></i><?= e($c['nombre']) ?></a>
  <?php endforeach; ?>
</div>

<?php foreach (Clinica::TIPOS as $tipo => $nombreTipo): if (empty($agrupados[$tipo])) { continue; } ?>
  <h2 class="h4 mt-4 mb-3"><i class="fa-solid <?= e($iconos[$tipo]) ?> me-2" style="color:var(--h-orange)"></i><?= e($nombreTipo) ?></h2>
  <div class="row g-3">
    <?php foreach ($agrupados[$tipo] as $s): ?>
    <div class="col-md-6 col-lg-4"><div class="h-card pad h-100 d-flex flex-column gap-2">
      <div class="d-flex justify-content-between align-items-start gap-2">
        <h3 class="h6 mb-0"><?= e($s['nombre']) ?></h3>
        <span class="tag tag-blue"><?= e($s['categoria_nombre'] ?? 'Todas') ?></span>
      </div>
      <p class="small text-muted mb-0"><?= e($s['descripcion']) ?></p>
      <p class="small mb-0"><i class="fa-solid fa-repeat me-1"></i><?= e($s['frecuencia']) ?><?php if ($s['precio_ref'] !== null): ?> · <strong><?= e(dinero($s['precio_ref'])) ?></strong> ref.<?php endif; ?></p>
      <?php if ($tipo !== 'medicamento'): ?>
        <div class="mt-auto">
        <?php if (!$yo): ?><a class="btn btn-outline-huellas btn-sm" href="<?= e(url('login.php')) ?>">Inicia sesión para agendar</a>
        <?php elseif (!$misMascotas): ?><a class="btn btn-outline-huellas btn-sm" href="<?= e(url('mi_cuenta.php')) ?>">Agrega tu mascota primero</a>
        <?php else: ?><button type="button" class="btn btn-huellas btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalCita"
              data-f-servicio_id="<?= (int)$s['id'] ?>" data-f-servicio_nombre="<?= e($s['nombre']) ?>"><i class="fa-solid fa-calendar-plus me-1"></i>Agendar</button><?php endif; ?>
        </div>
      <?php else: ?><span class="tag tag-warn mt-auto align-self-start">Solo tras consulta</span><?php endif; ?>
    </div></div>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>

<?php if ($conClinica): ?>
  <h2 class="h4 mt-5 mb-3"><i class="fa-solid fa-bag-shopping me-2" style="color:var(--h-orange)"></i>Productos de salud avalados por la clínica</h2>
  <div class="row g-3">
    <?php foreach ($conClinica as $p): ?>
      <div class="col-md-6"><div class="h-card pad d-flex justify-content-between align-items-center gap-3">
        <div><strong><?= e($p['nombre']) ?></strong><div class="small text-muted"><?= e($p['descripcion']) ?></div></div>
        <div class="text-end"><div class="price"><?= e(dinero($p['precio'])) ?></div>
          <button type="button" class="btn btn-huellas btn-sm js-add-cart" data-id="<?= (int)$p['id'] ?>" data-url="<?= e(url('api/carrito.php')) ?>">Agregar</button></div>
      </div></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($yo && $misMascotas): ?>
<div class="modal fade" id="modalCita" tabindex="-1" aria-labelledby="tituloCita" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" action="<?= e(url('clinica.php')) ?>" data-validar>
      <?= csrf_campo() ?><input type="hidden" name="accion" value="agendar"><input type="hidden" name="servicio_id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloCita">Agendar cita</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="servicio_nombre">Servicio</label>
        <input class="form-control mb-3" id="servicio_nombre" name="servicio_nombre" readonly>
        <label class="form-label" for="mi_mascota_id">Mascota</label>
        <select class="form-select mb-3" id="mi_mascota_id" name="mi_mascota_id" required data-msg="Elige una mascota.">
          <option value="">Selecciona una opción</option>
          <?php foreach ($misMascotas as $mm): ?><option value="<?= (int)$mm['id'] ?>"><?= e($mm['nombre']) ?> (<?= e($mm['categoria_nombre']) ?>)</option><?php endforeach; ?>
        </select>
        <label class="form-label" for="fecha">Fecha</label>
        <input class="form-control mb-3" type="date" id="fecha" name="fecha" min="<?= e(date('Y-m-d')) ?>" required data-msg="Elige una fecha.">
        <label class="form-label" for="nota">Nota (opcional)</label>
        <textarea class="form-control" id="nota" name="nota" rows="2" maxlength="300"></textarea>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas" type="submit">Solicitar cita</button></div>
    </form>
  </div></div>
</div>
<?php endif; ?>
