<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="section-title mb-1">Hola, <?= e(explode(' ', $yo['nombre'])[0]) ?> <i class="fa-solid fa-paw" style="color:var(--h-orange)"></i></h1>
    <span class="role-chip"><?= e(['admin' => 'Administrador', 'editor' => 'Editor', 'usuario' => 'Usuario'][$yo['rol']] ?? $yo['rol']) ?></span>
    <span class="small text-muted ms-2"><?= e($yo['email']) ?></span>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-soft" href="<?= e(url('contacto.php')) ?>"><i class="fa-solid fa-envelope me-2"></i>Mensajes al administrador</a>
    <?php if (es_staff()): ?><a class="btn btn-outline-huellas" href="<?= e(url('admin/index.php')) ?>"><i class="fa-solid fa-gauge me-2"></i>Ir al panel</a><?php endif; ?>
  </div>
</div>

<h2 class="h4 mb-3">Mis mascotas</h2>
<div class="row g-3 mb-2">
  <?php foreach ($misMascotas as $mm): $foto = img_url($mm['imagen'] ?? null); ?>
  <div class="col-sm-6 col-lg-3"><div class="h-card pet-card">
    <div class="pet-photo" style="aspect-ratio:16/9">
      <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="Foto de <?= e($mm['nombre']) ?>"><?php else: ?><i class="fa-solid <?= e(icono_categoria($mm['categoria_nombre'])) ?>" aria-hidden="true"></i><?php endif; ?>
    </div>
    <div class="body">
      <div class="d-flex justify-content-between"><h3><?= e($mm['nombre']) ?></h3><span class="tag <?= $mm['origen'] === 'adoptada' ? 'tag-ok' : 'tag-blue' ?>"><?= $mm['origen'] === 'adoptada' ? 'Adoptada en Huellas' : 'Mía' ?></span></div>
      <div class="pet-meta"><?= e($mm['categoria_nombre']) ?> · <?= e($mm['raza']) ?> · <?= e($mm['edad']) ?></div>
      <a class="btn btn-soft btn-sm mt-auto align-self-start" href="<?= e(url('clinica.php?cat=' . (int)$mm['categoria_id'])) ?>"><i class="fa-solid fa-stethoscope me-1"></i>Chequeos</a>
    </div>
  </div></div>
  <?php endforeach; ?>
  <div class="col-sm-6 col-lg-3">
    <button type="button" class="h-card w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 p-4 border-2 text-muted" style="border-style:dashed" data-bs-toggle="modal" data-bs-target="#modalNuevaMascota">
      <i class="fa-solid fa-plus fa-2x" style="color:var(--h-orange)"></i>Agregar mi mascota</button>
  </div>
</div>
<p class="small text-muted mb-4">Aquí aparecen las mascotas que adoptes en Huellas y las que ya tenías. Con ellas puedes pedir chequeos en la clínica.</p>

<div class="row g-4">
  <div class="col-lg-6">
    <h2 class="h5">Mis solicitudes de adopción</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Mascota</th><th>Fecha</th><th>Estado</th></tr></thead><tbody>
      <?php if (!$solicitudes): ?><tr><td colspan="3" class="text-center text-muted py-3">Aún no has pedido adoptar.</td></tr><?php endif; ?>
      <?php foreach ($solicitudes as $s): ?><tr><td><?= e($s['mascota_nombre']) ?></td><td><?= e(date('d/m/Y', strtotime($s['fecha_solicitud']))) ?></td><td><span class="tag <?= e(etiqueta_estado($s['estado'])) ?>"><?= e(estado_texto($s['estado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
  </div>
  <div class="col-lg-6" id="pedidos">
    <h2 class="h5">Mis pedidos</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Artículos</th><th>Total</th><th>Estado</th></tr></thead><tbody>
      <?php if (!$pedidos): ?><tr><td colspan="4" class="text-center text-muted py-3">Todavía no has comprado nada.</td></tr><?php endif; ?>
      <?php foreach ($pedidos as $p): ?><tr><td><?= (int)$p['id'] ?></td><td><?= (int)$p['articulos'] ?></td><td><?= e(dinero($p['total'])) ?></td><td><span class="tag <?= e(etiqueta_estado($p['estado'])) ?>"><?= e(estado_texto($p['estado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
  </div>
  <div class="col-12">
    <h2 class="h5">Mis citas en la clínica</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha</th><th>Mascota</th><th>Servicio</th><th>Estado</th><th></th></tr></thead><tbody>
      <?php if (!$citas): ?><tr><td colspan="5" class="text-center text-muted py-3">No tienes citas. Pide un chequeo desde la <a href="<?= e(url('clinica.php')) ?>">clínica</a>.</td></tr><?php endif; ?>
      <?php foreach ($citas as $c): ?><tr>
        <td><?= e(date('d/m/Y', strtotime($c['fecha_cita']))) ?></td><td><?= e($c['mascota']) ?></td><td><?= e($c['servicio']) ?></td>
        <td><span class="tag <?= e(etiqueta_estado($c['estado'])) ?>"><?= e(estado_texto($c['estado'])) ?></span></td>
        <td class="text-end"><?php if (in_array($c['estado'], ['pendiente', 'confirmada'], true)): ?>
          <button type="button" class="btn btn-peligro btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="cancelar_cita" data-id="<?= (int)$c['id'] ?>"
                  data-texto="¿Cancelar la cita de <?= e($c['mascota']) ?>?" data-boton="Sí, cancelar">Cancelar</button><?php endif; ?></td>
      </tr><?php endforeach; ?>
    </tbody></table></div></div>
  </div>
</div>

<div class="modal fade" id="modalNuevaMascota" tabindex="-1" aria-labelledby="tituloNM" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" action="<?= e(url('mi_cuenta.php')) ?>" data-validar>
      <?= csrf_campo() ?><input type="hidden" name="accion" value="nueva_mascota">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloNM">Agregar mi mascota</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="nm_nombre">Nombre</label><input class="form-control mb-3" id="nm_nombre" name="nombre" required maxlength="60" placeholder="Ej: Luna">
        <label class="form-label" for="nm_cat">Tipo</label>
        <select class="form-select mb-3" id="nm_cat" name="categoria_id" required data-msg="Elige el tipo.">
          <option value="">Selecciona una opción</option><?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?>
        </select>
        <div class="row g-2"><div class="col-6"><label class="form-label" for="nm_raza">Raza</label><input class="form-control" id="nm_raza" name="raza" maxlength="60"></div>
          <div class="col-6"><label class="form-label" for="nm_edad">Edad</label><input class="form-control" id="nm_edad" name="edad" maxlength="30" placeholder="Ej: 2 años"></div></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas" type="submit">Guardar</button></div>
    </form>
  </div></div>
</div>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="section-title mb-1">Hola, <?= e(explode(' ', $yo['nombre'])[0]) ?> <i class="fa-solid fa-paw" style="color:var(--h-orange)"></i></h1>
    <span class="role-chip"><?= e(['admin' => 'Administrador', 'editor' => 'Editor', 'usuario' => 'Usuario'][$yo['rol']] ?? $yo['rol']) ?></span>
    <span class="small text-muted ms-2"><?= e($yo['email']) ?></span>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-soft" href="<?= e(url('contacto.php')) ?>"><i class="fa-solid fa-envelope me-2"></i>Mensajes al administrador</a>
    <?php if (es_staff()): ?><a class="btn btn-outline-huellas" href="<?= e(url('admin/index.php')) ?>"><i class="fa-solid fa-gauge me-2"></i>Ir al panel</a><?php endif; ?>
  </div>
</div>

<h2 class="h4 mb-3">Mis mascotas</h2>
<div class="row g-3 mb-2">
  <?php foreach ($misMascotas as $mm): $foto = img_url($mm['imagen'] ?? null); ?>
  <div class="col-sm-6 col-lg-3"><div class="h-card pet-card">
    <div class="pet-photo" style="aspect-ratio:16/9">
      <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="Foto de <?= e($mm['nombre']) ?>"><?php else: ?><i class="fa-solid <?= e(icono_categoria($mm['categoria_nombre'])) ?>" aria-hidden="true"></i><?php endif; ?>
    </div>
    <div class="body">
      <div class="d-flex justify-content-between"><h3><?= e($mm['nombre']) ?></h3><span class="tag <?= $mm['origen'] === 'adoptada' ? 'tag-ok' : 'tag-blue' ?>"><?= $mm['origen'] === 'adoptada' ? 'Adoptada en Huellas' : 'Mía' ?></span></div>
      <div class="pet-meta"><?= e($mm['categoria_nombre']) ?> · <?= e($mm['raza']) ?> · <?= e($mm['edad']) ?></div>
      <a class="btn btn-soft btn-sm mt-auto align-self-start" href="<?= e(url('clinica.php?cat=' . (int)$mm['categoria_id'])) ?>"><i class="fa-solid fa-stethoscope me-1"></i>Chequeos</a>
    </div>
  </div></div>
  <?php endforeach; ?>
  <div class="col-sm-6 col-lg-3">
    <button type="button" class="h-card w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 p-4 border-2 text-muted" style="border-style:dashed" data-bs-toggle="modal" data-bs-target="#modalNuevaMascota">
      <i class="fa-solid fa-plus fa-2x" style="color:var(--h-orange)"></i>Agregar mi mascota</button>
  </div>
</div>
<p class="small text-muted mb-4">Aquí aparecen las mascotas que adoptes en Huellas y las que ya tenías. Con ellas puedes pedir chequeos en la clínica.</p>

<div class="row g-4">
  <div class="col-lg-6">
    <h2 class="h5">Mis solicitudes de adopción</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Mascota</th><th>Fecha</th><th>Estado</th></tr></thead><tbody>
      <?php if (!$solicitudes): ?><tr><td colspan="3" class="text-center text-muted py-3">Aún no has pedido adoptar.</td></tr><?php endif; ?>
      <?php foreach ($solicitudes as $s): ?><tr><td><?= e($s['mascota_nombre']) ?></td><td><?= e(date('d/m/Y', strtotime($s['fecha_solicitud']))) ?></td><td><span class="tag <?= e(etiqueta_estado($s['estado'])) ?>"><?= e(estado_texto($s['estado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
  </div>
  <div class="col-lg-6" id="pedidos">
    <h2 class="h5">Mis pedidos</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Artículos</th><th>Total</th><th>Estado</th></tr></thead><tbody>
      <?php if (!$pedidos): ?><tr><td colspan="4" class="text-center text-muted py-3">Todavía no has comprado nada.</td></tr><?php endif; ?>
      <?php foreach ($pedidos as $p): ?><tr><td><?= (int)$p['id'] ?></td><td><?= (int)$p['articulos'] ?></td><td><?= e(dinero($p['total'])) ?></td><td><span class="tag <?= e(etiqueta_estado($p['estado'])) ?>"><?= e(estado_texto($p['estado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div></div>
  </div>
  <div class="col-12">
    <h2 class="h5">Mis citas en la clínica</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha</th><th>Mascota</th><th>Servicio</th><th>Estado</th><th></th></tr></thead><tbody>
      <?php if (!$citas): ?><tr><td colspan="5" class="text-center text-muted py-3">No tienes citas. Pide un chequeo desde la <a href="<?= e(url('clinica.php')) ?>">clínica</a>.</td></tr><?php endif; ?>
      <?php foreach ($citas as $c): ?><tr>
        <td><?= e(date('d/m/Y', strtotime($c['fecha_cita']))) ?></td><td><?= e($c['mascota']) ?></td><td><?= e($c['servicio']) ?></td>
        <td><span class="tag <?= e(etiqueta_estado($c['estado'])) ?>"><?= e(estado_texto($c['estado'])) ?></span></td>
        <td class="text-end"><?php if (in_array($c['estado'], ['pendiente', 'confirmada'], true)): ?>
          <button type="button" class="btn btn-peligro btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="cancelar_cita" data-id="<?= (int)$c['id'] ?>"
                  data-texto="¿Cancelar la cita de <?= e($c['mascota']) ?>?" data-boton="Sí, cancelar">Cancelar</button><?php endif; ?></td>
      </tr><?php endforeach; ?>
    </tbody></table></div></div>
  </div>
</div>

<div class="modal fade" id="modalNuevaMascota" tabindex="-1" aria-labelledby="tituloNM" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" action="<?= e(url('mi_cuenta.php')) ?>" data-validar>
      <?= csrf_campo() ?><input type="hidden" name="accion" value="nueva_mascota">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloNM">Agregar mi mascota</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="nm_nombre">Nombre</label><input class="form-control mb-3" id="nm_nombre" name="nombre" required maxlength="60" placeholder="Ej: Luna">
        <label class="form-label" for="nm_cat">Tipo</label>
        <select class="form-select mb-3" id="nm_cat" name="categoria_id" required data-msg="Elige el tipo.">
          <option value="">Selecciona una opción</option><?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?>
        </select>
        <div class="row g-2"><div class="col-6"><label class="form-label" for="nm_raza">Raza</label><input class="form-control" id="nm_raza" name="raza" maxlength="60"></div>
          <div class="col-6"><label class="form-label" for="nm_edad">Edad</label><input class="form-control" id="nm_edad" name="edad" maxlength="30" placeholder="Ej: 2 años"></div></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas" type="submit">Guardar</button></div>
    </form>
  </div></div>
</div>
