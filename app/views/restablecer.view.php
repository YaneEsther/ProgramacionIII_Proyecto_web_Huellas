<?php if (!$valido): ?>
  <h2 class="h4 text-center mb-3">Enlace no válido</h2>
  <div class="alert alert-warning small" role="alert"><i class="fa-solid fa-triangle-exclamation me-1"></i>Este enlace no existe, ya se usó o caducó. Pide uno nuevo para continuar.</div>
  <a class="btn btn-huellas w-100" href="<?= e(url('recuperar.php')) ?>">Pedir un enlace nuevo</a>
  <p class="text-center small mt-3 mb-0"><a href="<?= e(url('login.php')) ?>">← Volver a iniciar sesión</a></p>
<?php else: ?>
  <h2 class="h4 text-center mb-1">Crea tu contraseña nueva</h2>
  <p class="text-center small text-muted mb-4">Hola, <?= e(explode(' ', $nombre)[0]) ?>. Elige una contraseña de al menos 8 caracteres.</p>
  <?php if ($error): ?><div class="alert alert-danger py-2 small" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="POST" action="<?= e(url('restablecer.php')) ?>" data-validar>
    <?= csrf_campo() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="mb-3">
      <label class="form-label" for="password">Contraseña nueva</label>
      <div class="input-icon"><i class="fa-solid fa-lock lead-icon"></i>
        <input class="form-control" type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" minlength="8" autocomplete="new-password" required>
        <button type="button" class="toggle-pass" aria-label="Mostrar u ocultar contraseña"><i class="fa-solid fa-eye"></i></button></div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="confirmar">Confirmar contraseña</label>
      <div class="input-icon"><i class="fa-solid fa-lock lead-icon"></i>
        <input class="form-control" type="password" id="confirmar" name="confirmar" placeholder="Repite la contraseña" data-igual="#password" autocomplete="new-password" required></div>
    </div>
    <button class="btn btn-huellas w-100" type="submit"><i class="fa-solid fa-key me-2"></i>Guardar contraseña</button>
  </form>
<?php endif; ?>
