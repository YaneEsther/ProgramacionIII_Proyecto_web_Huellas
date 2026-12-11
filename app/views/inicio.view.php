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
    <div><h2 class="section-title">Mascotas en adopción</h2></div>
    <form method="GET" class="d-flex gap-2" role="search" id="form-buscar" action="<?= e(url('index.php')) ?>">
      <?php if ($cat): ?><input type="hidden" name="cat" value="<?= (int)$cat ?>"><?php endif; ?>
      <input class="form-control" type="search" name="q" id="buscar-mascota" value="<?= e($q) ?>" placeholder="Buscar por nombre o raza" aria-label="Buscar mascota" maxlength="60" autocomplete="off">
      <button class="btn btn-huellas" type="submit" aria-label="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
  </div>

  <!-- Esta zona la actualiza JavaScript (fetch a api/catalogo.php) sin recargar la página.
       Sin JavaScript, los enlaces siguen funcionando como antes. -->
  <div id="catalogo-dinamico" data-api="<?= e(url('api/catalogo.php')) ?>" data-cat="<?= (int)$cat ?>" data-q="<?= e($q) ?>" aria-live="polite" tabindex="-1">
    <?php require BASE_PATH . '/app/views/partials/catalogo.php'; ?>
  </div>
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
