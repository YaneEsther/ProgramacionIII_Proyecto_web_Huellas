<h2 class="h4 text-center mb-1">Inicia sesión en Huellas</h2>
<p class="text-center small text-muted mb-4">Conecta con corazones peludos que buscan un hogar</p>
<?php if ($error): ?><div class="alert alert-danger py-2 small" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="POST" action="<?= e(url('login.php')) ?>" data-validar>
  <?= csrf_campo() ?>
  <div class="mb-3">
    <label class="form-label" for="email">Correo electrónico</label>
    <div class="input-icon"><i class="fa-solid fa-envelope lead-icon"></i>
      <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="tu@email.com" autocomplete="email" required></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="password">Contraseña</label>
    <div class="input-icon"><i class="fa-solid fa-lock lead-icon"></i>
      <input class="form-control" type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
      <button type="button" class="toggle-pass" aria-label="Mostrar u ocultar contraseña"><i class="fa-solid fa-eye"></i></button></div>
    <div class="text-end mt-1"><a class="small" href="<?= e(url('recuperar.php')) ?>">¿Olvidaste tu contraseña?</a></div>
  </div>
  <button class="btn btn-huellas w-100 mt-2" type="submit"><i class="fa-solid fa-right-to-bracket me-2"></i>Iniciar sesión</button>
</form>
<div class="divider">o</div>
<p class="text-center small mb-2">¿No tienes una cuenta?</p>
<a class="btn btn-outline-huellas w-100" href="<?= e(url('registro.php')) ?>"><i class="fa-solid fa-user-plus me-2"></i>Registrarme</a>
<p class="text-center small mt-3 mb-0"><a href="<?= e(url('index.php')) ?>">← Volver al inicio</a></p>
