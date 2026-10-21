<?php if ($error): ?><div class="alert alert-danger py-2 small" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="POST" action="<?= e(url('registro.php')) ?>" data-validar>
  <?= csrf_campo() ?>
  <div class="mb-3">
    <label class="form-label" for="nombre">Nombre completo</label>
    <div class="input-icon"><i class="fa-solid fa-user lead-icon"></i>
      <input class="form-control" type="text" id="nombre" name="nombre" value="<?= e($d['nombre']) ?>" placeholder="Tu nombre completo" autocomplete="name" required maxlength="80"></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="email">Correo electrónico</label>
    <div class="input-icon"><i class="fa-solid fa-envelope lead-icon"></i>
      <input class="form-control" type="email" id="email" name="email" value="<?= e($d['email']) ?>" placeholder="tu@email.com" autocomplete="email" required></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="password">Contraseña</label>
    <div class="input-icon"><i class="fa-solid fa-lock lead-icon"></i>
      <input class="form-control" type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" minlength="8" autocomplete="new-password" required>
      <button type="button" class="toggle-pass" aria-label="Mostrar u ocultar contraseña"><i class="fa-solid fa-eye"></i></button></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="confirmar">Confirmar contraseña</label>
    <div class="input-icon"><i class="fa-solid fa-lock lead-icon"></i>
      <input class="form-control" type="password" id="confirmar" name="confirmar" placeholder="Repite la contraseña" data-igual="#password" autocomplete="new-password" required></div>
  </div>
  <button class="btn btn-huellas w-100 mt-2" type="submit">Registrarme</button>
  <p class="text-center small mt-3 mb-0">¿Ya tienes cuenta? <a href="<?= e(url('login.php')) ?>">Iniciar sesión</a></p>
</form>
