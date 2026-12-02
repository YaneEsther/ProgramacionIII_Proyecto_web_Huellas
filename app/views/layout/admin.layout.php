<?php $u = usuario_actual(); $activo = $activo ?? ''; $admin = es_admin();
$enlaces = [
  ['dashboard', 'index.php', 'fa-gauge', 'Resumen', false],
  ['mascotas', 'mascotas.php', 'fa-paw', 'Mascotas', false],
  ['solicitudes', 'solicitudes.php', 'fa-file-signature', 'Solicitudes', false],
  ['productos', 'productos.php', 'fa-bag-shopping', 'Tienda y pedidos', true],
  ['clinica', 'clinica.php', 'fa-stethoscope', 'Clínica y citas', true],
  ['mensajes', 'mensajes.php', 'fa-envelope', 'Mensajes', true],
  ['usuarios', 'usuarios.php', 'fa-users-gear', 'Usuarios y permisos', true],
  ['auditoria', 'auditoria.php', 'fa-clipboard-list', 'Auditoría y papelera', true],
];
$nuevosMsg = $admin ? Mensaje::nuevos() : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head><?php require __DIR__ . '/_head.php'; ?></head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <a class="d-flex align-items-center gap-2 text-decoration-none mb-4" href="<?= e(url('admin/index.php')) ?>">
      <span class="brand-mark"><i class="fa-solid fa-paw"></i></span><span class="brand-name">Huellas</span>
    </a>
    <div class="mb-3 px-2">
      <div class="fw-bold text-white"><?= e($u['nombre']) ?></div>
      <span class="role-chip"><?= $admin ? 'Administrador' : 'Editor' ?></span>
    </div>
    <nav aria-label="Panel">
      <div class="side-label">Gestión</div>
      <?php foreach ($enlaces as [$clave, $archivo, $icono, $texto, $soloAdmin]): ?>
        <?php if ($soloAdmin && !$admin) { continue; } ?>
        <a class="side-link <?= $activo === $clave ? 'active' : '' ?>" href="<?= e(url('admin/' . $archivo)) ?>"><i class="fa-solid <?= e($icono) ?>"></i><?= e($texto) ?><?php if ($clave === 'mensajes' && $nuevosMsg > 0): ?><span class="cart-badge ms-auto"><?= (int)$nuevosMsg ?></span><?php endif; ?></a>
      <?php endforeach; ?>
      <div class="side-label">Sitio</div>
      <a class="side-link" href="<?= e(url('index.php')) ?>"><i class="fa-solid fa-eye"></i>Ver sitio público</a>
      <a class="side-link" href="<?= e(url('mi_cuenta.php')) ?>"><i class="fa-solid fa-house-user"></i>Mi cuenta</a>
      <?php if (!$admin): ?><a class="side-link" href="<?= e(url('contacto.php')) ?>"><i class="fa-solid fa-envelope"></i>Escribir al admin</a><?php endif; ?>
      <button type="button" class="side-link theme-toggle-side w-100 border-0 bg-transparent theme-toggle-btn" onclick="document.querySelector('.theme-toggle').click()"><i class="fa-solid fa-circle-half-stroke"></i>Cambiar tema</button>
      <form method="POST" action="<?= e(url('logout.php')) ?>"><?= csrf_campo() ?>
        <button type="submit" class="side-link w-100 border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i>Cerrar sesión</button>
      </form>
    </nav>
    <button type="button" class="theme-toggle d-none" aria-hidden="true" tabindex="-1"><i class="fa-solid fa-moon"></i></button>
  </aside>
  <main class="admin-main">
    <?php require __DIR__ . '/_flash.php'; ?>
    <?= $contenido ?>
  </main>
</div>
<?php require __DIR__ . '/_modal_confirmar.php'; require __DIR__ . '/_scripts.php'; ?>
</body>
</html>
