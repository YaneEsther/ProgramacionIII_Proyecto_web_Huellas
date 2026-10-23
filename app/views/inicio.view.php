<?php
$qs = function (array $extra) use ($cat, $q) {
    return '?' . http_build_query(array_filter(array_merge(['cat' => $cat, 'q' => $q], $extra)));
};
?>
<section class="hero row align-items-center g-5 mb-5">
  <div class="col-lg-6">
    <?php if ($yo && es_staff()): ?>
      <span class="tag tag-orange mb-3"><i class="fa-solid fa-shield-halved me-1"></i>Sesión de <?= es_admin() ? 'administrador' : 'editor' ?></span>
    <?php elseif ($yo): ?>
      <span class="tag tag-blue mb-3"><i class="fa-solid fa-heart me-1"></i>Hola, <?= e(explode(' ', $yo['nombre'])[0]) ?></span>
    <?php endif; ?>
    <h1>Cada huella merece <span>un hogar</span></h1>
    <p class="lead text-muted mt-3 mb-4">Adopta, cuida y compra lo que tu mascota necesita, con el respaldo de una clínica veterinaria aliada.</p>
    <div class="d-flex flex-wrap gap-2 mb-4">
      <a href="#listado" class="btn btn-huellas"><i class="fa-solid fa-heart me-2"></i>Ver mascotas</a>
      <?php if ($yo && es_staff()): ?>
        <a href="<?= e(url('admin/index.php')) ?>" class="btn btn-outline-huellas"><i class="fa-solid fa-gauge me-2"></i>Ir al panel</a>
      <?php elseif ($yo): ?>
        <a href="<?= e(url('mi_cuenta.php')) ?>" class="btn btn-outline-huellas"><i class="fa-solid fa-house-user me-2"></i>Mi cuenta</a>
        <a href="<?= e(url('contacto.php?tipo=publicar_mascota')) ?>" class="btn btn-soft"><i class="fa-solid fa-hand-holding-heart me-2"></i>Quiero publicar una mascota</a>
      <?php else: ?>
        <a href="<?= e(url('registro.php')) ?>" class="btn btn-outline-huellas"><i class="fa-solid fa-user-plus me-2"></i>Crear cuenta</a>
      <?php endif; ?>
    </div>
    <div class="d-flex flex-wrap gap-4">
      <div class="stat"><span class="num"><?= (int)$resumen['disponibles'] ?></span><span class="small text-muted">esperando familia</span></div>
      <div class="stat"><span class="num"><?= (int)$resumen['adoptadas'] ?></span><span class="small text-muted">ya adoptadas</span></div>
      <div class="stat"><span class="num"><?= (int)$productos ?></span><span class="small text-muted">productos en la tienda</span></div>
    </div>
  </div>
  <div class="col-lg-6"><div class="hero-visual" aria-hidden="true"><i class="fa-solid fa-dog"></i><i class="fa-solid fa-cat ms-3"></i></div></div>
</section>

<section id="listado">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div><h2 class="section-title">Mascotas en adopción</h2><p class="text-muted mb-0"><?= (int)$res['total'] ?> resultado<?= $res['total'] === 1 ? '' : 's' ?></p></div>
    <form method="GET" class="d-flex gap-2" role="search">
      <?php if ($cat): ?><input type="hidden" name="cat" value="<?= (int)$cat ?>"><?php endif; ?>
      <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre o raza" aria-label="Buscar mascota" maxlength="60">
      <button class="btn btn-huellas" type="submit" aria-label="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
  </div>

  <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filtrar por categoría">
    <a class="filter-pill <?= $cat === 0 ? 'active' : '' ?>" href="<?= e(url('index.php') . ($q ? '?q=' . urlencode($q) : '')) ?>">Todas</a>
    <?php foreach ($categorias as $c): ?>
      <a class="filter-pill <?= $cat === (int)$c['id'] ? 'active' : '' ?>" href="<?= e(url('index.php') . '?' . http_build_query(array_filter(['cat' => $c['id'], 'q' => $q]))) ?>">
        <i class="fa-solid <?= e(icono_categoria($c['nombre'])) ?> me-1"></i><?= e($c['nombre']) ?> <span class="opacity-75">(<?= (int)$c['total'] ?>)</span></a>
    <?php endforeach; ?>
  </div>

  <?php if (!$res['items']): ?>
    <div class="h-card pad text-center text-muted"><i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i><p class="mb-0">No encontramos mascotas con ese filtro.</p></div>
  <?php endif; ?>

  <div class="row g-4">
    <?php foreach ($res['items'] as $m): $foto = img_url($m['imagen']); ?>
    <div class="col-sm-6 col-lg-4">
      <article class="h-card pet-card">
        <div class="pet-photo">
          <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="Foto de <?= e($m['nombre']) ?>" loading="lazy">
          <?php else: ?><i class="fa-solid <?= e(icono_categoria($m['categoria_nombre'])) ?>" aria-hidden="true"></i><?php endif; ?>
        </div>
        <div class="body">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <h3><?= e($m['nombre']) ?></h3>
            <span class="tag <?= e(etiqueta_estado($m['estado'])) ?>"><?= e(estado_texto($m['estado'])) ?></span>
          </div>
          <div class="pet-meta"><?= e($m['categoria_nombre']) ?> · <?= e($m['raza']) ?> · <?= e($m['edad']) ?> · <?= e(ucfirst((string)$m['tamano'])) ?></div>
          <p class="mb-2 small"><?= e($m['descripcion']) ?></p>
          <div class="mt-auto d-flex flex-wrap gap-2 align-items-center">
            <?php if ($yo): ?>
              <button type="button" class="btn btn-huellas btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalAdoptar"
                      data-f-mascota_id="<?= (int)$m['id'] ?>" data-f-nombre_mascota="<?= e($m['nombre']) ?>"><i class="fa-solid fa-heart me-1"></i>Me interesa</button>
            <?php else: ?>
              <a class="btn btn-huellas btn-sm" href="<?= e(url('login.php')) ?>"><i class="fa-solid fa-heart me-1"></i>Me interesa</a>
            <?php endif; ?>
            <?php if ($yo && (es_admin() || ($yo['rol'] === 'editor' && (int)$yo['id'] === (int)$m['usuario_id']))): ?>
              <a class="btn btn-soft btn-sm" href="<?= e(url('admin/mascotas.php')) ?>"><i class="fa-solid fa-pen me-1"></i>Gestionar</a>
            <?php endif; ?>
          </div>
        </div>
      </article>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if ($res['paginas'] > 1): ?>
  <nav class="mt-5" aria-label="Páginas">
    <ul class="pagination justify-content-center flex-wrap">
      <li class="page-item <?= $res['pagina'] <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($qs(['pagina' => $res['pagina'] - 1])) ?>">Anterior</a></li>
      <?php for ($i = 1; $i <= $res['paginas']; $i++): ?>
        <li class="page-item <?= $i === $res['pagina'] ? 'active' : '' ?>"><a class="page-link" href="<?= e($qs(['pagina' => $i])) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
      <li class="page-item <?= $res['pagina'] >= $res['paginas'] ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($qs(['pagina' => $res['pagina'] + 1])) ?>">Siguiente</a></li>
    </ul>
  </nav>
  <?php endif; ?>
</section>

<!-- Modal: pedir adopción -->
<div class="modal fade" id="modalAdoptar" tabindex="-1" aria-labelledby="tituloAdoptar" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" action="<?= e(url('index.php')) ?>" data-validar>
      <?= csrf_campo() ?>
      <input type="hidden" name="accion" value="solicitar">
      <input type="hidden" name="mascota_id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloAdoptar"><i class="fa-solid fa-heart me-2" style="color:var(--h-orange)"></i>Quiero adoptar</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="nombre_mascota">Mascota</label>
        <input class="form-control mb-3" id="nombre_mascota" name="nombre_mascota" readonly>
        <label class="form-label" for="mensaje">Cuéntanos sobre ti y tu hogar</label>
        <textarea class="form-control" id="mensaje" name="mensaje" rows="4" maxlength="500" minlength="10" required data-msg="Escribe al menos unas líneas (10 caracteres)."></textarea>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas" type="submit">Enviar solicitud</button></div>
    </form>
  </div></div>
</div>
