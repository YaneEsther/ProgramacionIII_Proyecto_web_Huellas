<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h1 class="section-title mb-0">Usuarios y permisos</h1>
    <p class="text-muted mb-0">Crea cuentas, decide quién es administrador o editor y activa o desactiva accesos.</p></div>
  <button class="btn btn-huellas" data-bs-toggle="modal" data-bs-target="#modalCrearUsuario"><i class="fa-solid fa-user-plus me-2"></i>Nueva cuenta</button>
</div>
<?php if ($unico !== null): ?>
  <div class="disclaimer mb-3"><i class="fa-solid fa-shield-halved me-1"></i>Solo hay un administrador activo. Esa cuenta está protegida: no se puede degradar, desactivar ni eliminar hasta que nombres a otro administrador.</div>
<?php endif; ?>
<div class="h-card"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Usuario</th><th>Rol</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead><tbody>
  <?php foreach ($lista as $f): $protegido = $unico === (int)$f['id']; $esYo = (int)$f['id'] === (int)$yo['id']; ?>
    <tr class="<?= (int)$f['activo'] ? '' : 'opacity-50' ?>">
      <td><strong><?= e($f['nombre']) ?></strong> <?php if ($esYo): ?><span class="tag tag-blue">Tú</span><?php endif; ?>
        <?php if ($protegido): ?><span class="tag tag-warn"><i class="fa-solid fa-lock me-1"></i>Único admin</span><?php endif; ?>
        <div class="small text-muted"><?= e($f['email']) ?> · <?= (int)$f['publicadas'] ?> publicada(s)</div></td>
      <td>
        <form method="POST" class="d-flex gap-1" style="min-width:230px"><?= csrf_campo() ?><input type="hidden" name="accion" value="rol"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
          <select class="form-select form-select-sm" name="rol" aria-label="Rol de <?= e($f['nombre']) ?>" <?= $protegido ? 'disabled' : '' ?>>
            <?php foreach (Usuario::ROLES as $clave => $texto): ?><option value="<?= e($clave) ?>" <?= $f['rol'] === $clave ? 'selected' : '' ?>><?= e($texto) ?></option><?php endforeach; ?>
          </select>
          <button class="btn btn-soft btn-sm" <?= $protegido ? 'disabled' : '' ?>>Guardar</button>
        </form>
      </td>
      <td><span class="tag <?= (int)$f['activo'] ? 'tag-ok' : 'tag-muted' ?>"><?= (int)$f['activo'] ? 'Activa' : 'Desactivada' ?></span></td>
      <td class="text-end text-nowrap">
        <button class="btn btn-soft btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalPassword" data-f-id="<?= (int)$f['id'] ?>" data-f-usuario="<?= e($f['nombre']) ?>" title="Restablecer contraseña"><i class="fa-solid fa-key"></i></button>
        <?php if ((int)$f['activo']): ?>
          <button class="btn btn-soft btn-sm js-confirmar" <?= $protegido ? 'disabled' : '' ?> data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="desactivar" data-id="<?= (int)$f['id'] ?>"
                  data-texto="¿Desactivar la cuenta de <?= e($f['nombre']) ?>? No podrá iniciar sesión, pero sus datos se conservan." data-boton="Sí, desactivar" title="Desactivar"><i class="fa-solid fa-user-slash"></i></button>
        <?php else: ?>
          <form method="POST" class="d-inline"><?= csrf_campo() ?><input type="hidden" name="accion" value="activar"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="btn btn-mint btn-sm" title="Activar"><i class="fa-solid fa-user-check"></i></button></form>
        <?php endif; ?>
        <button class="btn btn-peligro btn-sm js-confirmar" <?= $protegido ? 'disabled' : '' ?> data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="eliminar" data-id="<?= (int)$f['id'] ?>"
                data-texto="¿Eliminar la cuenta de <?= e($f['nombre']) ?>? No podrá entrar y desaparece de la lista, pero sus datos se conservan y puedes restaurarla desde Auditoría y papelera." data-boton="Sí, eliminar" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
      </td>
    </tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<div class="modal fade" id="modalCrearUsuario" tabindex="-1" aria-labelledby="tituloCU" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" data-validar><?= csrf_campo() ?><input type="hidden" name="accion" value="crear">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloCU">Nueva cuenta</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="cu_n">Nombre completo</label><input class="form-control mb-3" id="cu_n" name="nombre" maxlength="80" required>
        <label class="form-label" for="cu_e">Correo</label><input class="form-control mb-3" type="email" id="cu_e" name="email" required>
        <label class="form-label" for="cu_p">Contraseña inicial</label><input class="form-control mb-3" type="password" id="cu_p" name="password" minlength="8" required autocomplete="new-password">
        <label class="form-label" for="cu_r">Rol</label>
        <select class="form-select" id="cu_r" name="rol"><?php foreach (Usuario::ROLES as $clave => $texto): ?><option value="<?= e($clave) ?>" <?= $clave === 'usuario' ? 'selected' : '' ?>><?= e($texto) ?></option><?php endforeach; ?></select>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas">Crear cuenta</button></div>
    </form>
  </div></div>
</div>
<div class="modal fade" id="modalPassword" tabindex="-1" aria-labelledby="tituloPW" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" data-validar><?= csrf_campo() ?><input type="hidden" name="accion" value="password"><input type="hidden" name="id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloPW">Restablecer contraseña</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="pw_u">Usuario</label><input class="form-control mb-3" id="pw_u" name="usuario" readonly>
        <label class="form-label" for="pw_p">Nueva contraseña</label><input class="form-control" type="password" id="pw_p" name="password" minlength="8" required autocomplete="new-password">
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas">Guardar</button></div>
    </form>
  </div></div>
</div>
