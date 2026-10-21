<?php $qs = function (array $x) use ($tipo, $cat, $q) { return '?' . http_build_query(array_filter(array_merge(['tipo' => $tipo, 'cat' => $cat, 'q' => $q], $x))); }; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div><h1 class="section-title"><i class="fa-solid fa-bag-shopping me-2" style="color:var(--h-orange)"></i>Tienda para tu mascota</h1>
    <p class="text-muted mb-0">Comida, accesorios, juguetes e higiene. Los productos de salud llevan el aval de nuestra clínica aliada.</p></div>
  <form method="GET" class="d-flex gap-2" role="search">
    <?php if ($tipo): ?><input type="hidden" name="tipo" value="<?= e($tipo) ?>"><?php endif; ?>
    <?php if ($cat): ?><input type="hidden" name="cat" value="<?= (int)$cat ?>"><?php endif; ?>
    <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar producto" aria-label="Buscar producto" maxlength="60">
    <button class="btn btn-huellas" type="submit" aria-label="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
  </form>
</div>
<div class="d-flex flex-wrap gap-2 mb-2">
  <a class="filter-pill <?= $tipo === '' ? 'active' : '' ?>" href="<?= e($qs(['tipo' => ''])) ?>">Todo</a>
  <?php foreach (Producto::TIPOS as $clave => $nombre): ?>
    <a class="filter-pill <?= $tipo === $clave ? 'active' : '' ?>" href="<?= e($qs(['tipo' => $clave])) ?>"><i class="fa-solid <?= e(Producto::ICONOS[$clave]) ?> me-1"></i><?= e($nombre) ?></a>
  <?php endforeach; ?>
</div>
<div class="d-flex flex-wrap gap-2 mb-4">
  <span class="small text-muted align-self-center me-1">Para:</span>
  <a class="filter-pill <?= $cat === 0 ? 'active' : '' ?>" href="<?= e($qs(['cat' => ''])) ?>">Todas</a>
  <?php foreach ($categorias as $c): ?>
    <a class="filter-pill <?= $cat === (int)$c['id'] ? 'active' : '' ?>" href="<?= e($qs(['cat' => $c['id']])) ?>"><i class="fa-solid <?= e(icono_categoria($c['nombre'])) ?> me-1"></i><?= e($c['nombre']) ?></a>
  <?php endforeach; ?>
</div>

<?php if (!$productos): ?><div class="h-card pad text-center text-muted">No hay productos con ese filtro.</div><?php endif; ?>
<div class="row g-4">
  <?php foreach ($productos as $p): $foto = img_url($p['imagen']); ?>
  <div class="col-6 col-lg-3">
    <article class="h-card pet-card">
      <div class="pet-photo">
        <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="<?= e($p['nombre']) ?>" loading="lazy">
        <?php else: ?><i class="fa-solid <?= e(Producto::ICONOS[$p['tipo']] ?? 'fa-box') ?>" aria-hidden="true"></i><?php endif; ?>
      </div>
      <div class="body">
        <div class="d-flex flex-wrap gap-1">
          <span class="tag tag-orange"><?= e(Producto::TIPOS[$p['tipo']] ?? $p['tipo']) ?></span>
          <?php if ($p['clinica_nombre']): ?><span class="tag tag-ok" title="Asociado a <?= e($p['clinica_nombre']) ?>"><i class="fa-solid fa-stethoscope me-1"></i>Avalado por clínica</span><?php endif; ?>
        </div>
        <h3 class="h6 mt-1"><?= e($p['nombre']) ?></h3>
        <p class="small text-muted mb-1"><?= e($p['descripcion']) ?></p>
        <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
          <span class="price"><?= e(dinero($p['precio'])) ?></span>
          <?php if ((int)$p['stock'] > 0): ?>
            <button type="button" class="btn btn-huellas btn-sm js-add-cart" data-id="<?= (int)$p['id'] ?>" data-url="<?= e(url('api/carrito.php')) ?>"><i class="fa-solid fa-cart-plus me-1"></i>Agregar</button>
          <?php else: ?><span class="tag tag-bad">Agotado</span><?php endif; ?>
        </div>
      </div>
    </article>
  </div>
  <?php endforeach; ?>
</div>
