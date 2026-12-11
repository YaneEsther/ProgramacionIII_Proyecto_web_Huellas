<h2 class="h4 text-center mb-1">¿Olvidaste tu contraseña?</h2>
<p class="text-center small text-muted mb-4">Escribe el correo de tu cuenta y te enviaremos un enlace para crear una nueva.</p>

<?php if ($resultado): ?>
  <div class="alert alert-success small" role="status"><i class="fa-solid fa-circle-check me-1"></i><?= e($resultado['mensaje']) ?></div>
  <?php if ($resultado['enlace']): ?>
    <div class="alert alert-warning small" role="alert">
      <strong><i class="fa-solid fa-flask me-1"></i>Modo demostración.</strong> Como este equipo no tiene servidor de correo,
      el enlace se muestra aquí. En un sitio real solo llegaría al correo.
      <div class="mt-2"><a class="btn btn-huellas btn-sm" href="<?= e($resultado['enlace']) ?>"><i class="fa-solid fa-key me-1"></i>Crear contraseña nueva</a></div>
    </div>
  <?php endif; ?>
  <p class="text-center small mt-3 mb-0"><a href="<?= e(url('login.php')) ?>">← Volver a iniciar sesión</a></p>
<?php else: ?>
  <?php if ($error): ?><div class="alert alert-danger py-2 small" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="POST" action="<?= e(url('recuperar.php')) ?>" data-validar>
    <?= csrf_campo() ?>
    <div class="mb-3">
      <label class="form-label" for="email">Correo electrónico</label>
      <div class="input-icon"><i class="fa-solid fa-envelope lead-icon"></i>
        <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="tu@email.com" autocomplete="email" required></div>
    </div>
    <button class="btn btn-huellas w-100" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Enviar enlace</button>
  </form>
  <p class="text-center small mt-3 mb-0"><a href="<?= e(url('login.php')) ?>">← Volver a iniciar sesión</a></p>
<?php endif; ?>
