<!DOCTYPE html>
<html lang="es">
<head><?php require __DIR__ . '/_head.php'; ?></head>
<body>
<div class="auth-wrap">
  <button type="button" class="theme-toggle" aria-label="Cambiar entre modo claro y oscuro"><i class="fa-solid fa-moon"></i></button>
  <div class="auth-brand">
    <a class="brand-mark mb-2 text-decoration-none" href="<?= e(url('index.php')) ?>" aria-label="Ir al inicio"><i class="fa-solid fa-paw"></i></a>
    <h1 class="h3 mb-0">Huellas</h1>
    <p class="mb-0 small text-muted"><?= e($subtitulo ?? 'Adopción de mascotas') ?></p>
  </div>
  <div class="auth-card">
    <?php require __DIR__ . '/_flash.php'; ?>
    <?= $contenido ?>
  </div>
  <p class="small text-muted mt-3 mb-0">© <?= date('Y') ?> Huellas. Conectando corazones con mascotas.</p>
</div>
<?php require __DIR__ . '/_scripts.php'; ?>
</body>
</html>
