<?php $u = usuario_actual(); $activo = $activo ?? ''; $unidades = Carrito::unidades(); ?>
<!DOCTYPE html>
<html lang="es">
<head><?php require __DIR__ . '/_head.php'; ?></head>
<body>
<nav class="site-nav navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>">
      <span class="brand-mark"><i class="fa-solid fa-paw"></i></span><span class="brand-name">Huellas</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuPrincipal">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
        <li class="nav-item"><a class="nav-link <?= $activo === 'mascotas' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>"><i class="fa-solid fa-paw me-1"></i>Adopta</a></li>
        <li class="nav-item"><a class="nav-link <?= $activo === 'adoptadas' ? 'active' : '' ?>" href="<?= e(url('adoptadas.php')) ?>"><i class="fa-solid fa-heart me-1"></i>Adoptadas</a></li>
        <li class="nav-item"><a class="nav-link <?= $activo === 'tienda' ? 'active' : '' ?>" href="<?= e(url('tienda.php')) ?>"><i class="fa-solid fa-bag-shopping me-1"></i>Tienda</a></li>
        <li class="nav-item"><a class="nav-link <?= $activo === 'clinica' ? 'active' : '' ?>" href="<?= e(url('clinica.php')) ?>"><i class="fa-solid fa-stethoscope me-1"></i>Clínica</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <a class="btn btn-soft btn-sm position-relative" href="<?= e(url('carrito.php')) ?>" aria-label="Carrito">
          <i class="fa-solid fa-cart-shopping"></i>
          <span class="cart-badge js-cart-count <?= $unidades ? '' : 'd-none' ?>"><?= (int)$unidades ?></span>
        </a>
        <button type="button" class="theme-toggle" aria-label="Cambiar entre modo claro y oscuro"><i class="fa-solid fa-moon"></i></button>
        <?php if ($u): ?>
          <div class="dropdown">
            <button class="btn btn-outline-huellas btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-user me-1"></i><?= e(explode(' ', $u['nombre'])[0]) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= e(url('mi_cuenta.php')) ?>"><i class="fa-solid fa-house-user me-2"></i>Mi cuenta</a></li>
              <li><a class="dropdown-item" href="<?= e(url('contacto.php')) ?>"><i class="fa-solid fa-envelope me-2"></i>Mensajes al administrador</a></li>
              <?php if (es_staff()): ?>
                <li><a class="dropdown-item" href="<?= e(url('admin/index.php')) ?>"><i class="fa-solid fa-gauge me-2"></i>Panel <?= es_admin() ? 'de administración' : 'de editor' ?></a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="<?= e(url('logout.php')) ?>"><?= csrf_campo() ?>
                  <button class="dropdown-item text-danger" type="submit"><i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar sesión</button>
                </form>
              </li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-soft btn-sm" href="<?= e(url('login.php')) ?>">Iniciar sesión</a>
          <a class="btn btn-huellas btn-sm" href="<?= e(url('registro.php')) ?>">Registrarme</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="container py-4 py-lg-5">
  <?php require __DIR__ . '/_flash.php'; ?>
  <?= $contenido ?>
</main>

<footer class="site-footer">
  <div class="container d-flex flex-wrap justify-content-between gap-3">
    <span><i class="fa-solid fa-paw me-1" style="color:var(--h-orange)"></i> Huellas — Proyecto Final, Lenguaje de Programación III</span>
    <span class="d-flex gap-3"><a href="<?= e(url('contacto.php')) ?>">Contacto</a><a href="<?= e(url('clinica.php')) ?>">Clínica aliada</a></span>
  </div>
</footer>
<?php require __DIR__ . '/_modal_confirmar.php'; require __DIR__ . '/_scripts.php'; ?>
</body>
</html>
