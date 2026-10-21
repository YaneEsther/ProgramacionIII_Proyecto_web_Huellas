<div class="mb-4">
  <h1 class="section-title"><i class="fa-solid fa-heart me-2" style="color:var(--h-orange)"></i>Mascotas adoptadas</h1>
  <p class="text-muted">Ellas ya encontraron familia. Este historial se conserva: ninguna adopción se borra.</p>
</div>
<?php if (!$lista): ?>
  <div class="h-card pad text-center text-muted">Todavía no hay adopciones registradas. ¡La primera puede ser pronto!</div>
<?php endif; ?>
<div class="row g-4">
  <?php foreach ($lista as $m): $foto = img_url($m['imagen']); ?>
  <div class="col-sm-6 col-lg-4"><article class="h-card pet-card">
    <div class="pet-photo">
      <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="Foto de <?= e($m['nombre']) ?>" loading="lazy">
      <?php else: ?><i class="fa-solid <?= e(icono_categoria($m['categoria_nombre'])) ?>" aria-hidden="true"></i><?php endif; ?>
    </div>
    <div class="body">
      <div class="d-flex justify-content-between align-items-start"><h3><?= e($m['nombre']) ?></h3><span class="tag tag-muted">Adoptada</span></div>
      <div class="pet-meta"><?= e($m['categoria_nombre']) ?> · <?= e($m['raza']) ?> · <?= e($m['edad']) ?></div>
      <p class="small mb-0 mt-1"><i class="fa-solid fa-house-chimney me-1" style="color:var(--h-orange)"></i>
        Ahora vive con <strong><?= e($m['adoptante'] ? explode(' ', $m['adoptante'])[0] : 'una familia de Huellas') ?></strong>
        <span class="text-muted">· <?= e(date('d/m/Y', strtotime($m['fecha_adopcion']))) ?></span></p>
    </div>
  </article></div>
  <?php endforeach; ?>
</div>
