<?php
$vacio = ['accion' => 'crear', 'id' => '', 'nombre' => '', 'categoria_id' => '', 'edad' => '', 'tamano' => 'mediano', 'raza' => '', 'estado' => 'disponible', 'descripcion' => ''];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div><h1 class="section-title mb-0"><?= $admin ? 'Mascotas' : 'Mis mascotas publicadas' ?></h1>
    <p class="text-muted mb-0">Las mascotas adoptadas pasan al historial y no se eliminan. Lo que elimines no se borra de la base de datos: queda en la auditoría del administrador.</p></div>
  <button class="btn btn-huellas js-editar" data-bs-toggle="modal" data-bs-target="#modalMascota"<?= data_f($vacio) ?>><i class="fa-solid fa-plus me-2"></i>Nueva mascota</button>
</div>

<div class="h-card"><div class="table-responsive"><table class="table mb-0">
  <thead><tr><th>Nombre</th><th>Categoría</th><th>Estado</th><?php if ($admin): ?><th>Publicó</th><?php endif; ?><th class="text-end">Acciones</th></tr></thead>
  <tbody>
  <?php if (!$lista): ?><tr><td colspan="5" class="text-center text-muted py-4">Todavía no hay mascotas.</td></tr><?php endif; ?>
  <?php foreach ($lista as $m): $adoptada = $m['estado'] === 'adoptada'; ?>
    <tr>
      <td><strong><?= e($m['nombre']) ?></strong><div class="small text-muted"><?= e($m['raza']) ?> · <?= e($m['edad']) ?></div></td>
      <td><?= e($m['categoria_nombre']) ?></td>
      <td><span class="tag <?= e(etiqueta_estado($m['estado'])) ?>"><?= e(estado_texto($m['estado'])) ?></span>
        <?php if ((int)$m['pendientes'] > 0): ?><span class="tag tag-warn ms-1"><?= (int)$m['pendientes'] ?> solicitud(es)</span><?php endif; ?></td>
      <?php if ($admin): ?><td><?= e($m['usuario_nombre']) ?></td><?php endif; ?>
      <td class="text-end text-nowrap">
        <?php if ($adoptada): ?><span class="small text-muted"><i class="fa-solid fa-box-archive me-1"></i>En historial</span>
        <?php else: ?>
          <button class="btn btn-soft btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalMascota"<?= data_f([
            'accion' => 'editar', 'id' => $m['id'], 'nombre' => $m['nombre'], 'categoria_id' => $m['categoria_id'], 'edad' => $m['edad'],
            'tamano' => $m['tamano'], 'raza' => $m['raza'], 'estado' => $m['estado'], 'descripcion' => $m['descripcion']]) ?>><i class="fa-solid fa-pen"></i> Editar</button>
          <button class="btn btn-mint btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalAdoptar" data-f-id="<?= (int)$m['id'] ?>" data-f-nombre_mascota="<?= e($m['nombre']) ?>"><i class="fa-solid fa-heart"></i> Adoptada</button>
          <button class="btn btn-peligro btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="eliminar" data-id="<?= (int)$m['id'] ?>"
                  data-texto="¿Eliminar a <?= e($m['nombre']) ?>? Dejará de mostrarse<?= $admin ? '; podrás restaurarla desde Auditoría y papelera.' : '. El administrador conserva el registro.' ?>" data-boton="Sí, eliminar"><i class="fa-solid fa-trash"></i></button>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div></div>

<!-- Modal crear / editar (el mismo formulario; huellas.js lo rellena) -->
<div class="modal fade" id="modalMascota" tabindex="-1" aria-labelledby="tituloMascota" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
    <form method="POST" action="" enctype="multipart/form-data" data-validar>
      <?= csrf_campo() ?><input type="hidden" name="accion" value="crear"><input type="hidden" name="id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloMascota">Mascota</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body"><div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="m_nombre">Nombre</label><input class="form-control" id="m_nombre" name="nombre" maxlength="60" required data-msg="Escribe el nombre."></div>
        <div class="col-md-6"><label class="form-label" for="m_cat">Categoría</label>
          <select class="form-select" id="m_cat" name="categoria_id" required data-msg="Elige una categoría."><option value="">Selecciona una opción</option>
            <?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><label class="form-label" for="m_edad">Edad</label><input class="form-control" id="m_edad" name="edad" maxlength="30" placeholder="Ej: 2 años"></div>
        <div class="col-md-4"><label class="form-label" for="m_tam">Tamaño</label>
          <select class="form-select" id="m_tam" name="tamano"><option value="pequeño">Pequeño</option><option value="mediano">Mediano</option><option value="grande">Grande</option></select></div>
        <div class="col-md-4"><label class="form-label" for="m_estado">Estado</label>
          <select class="form-select" id="m_estado" name="estado"><option value="disponible">Disponible</option><option value="en_proceso">En proceso</option></select></div>
        <div class="col-md-6"><label class="form-label" for="m_raza">Raza</label><input class="form-control" id="m_raza" name="raza" maxlength="60"></div>
        <div class="col-md-6"><label class="form-label" for="m_foto">Foto (JPG, PNG o WEBP, máx. 2 MB)</label><input class="form-control" type="file" id="m_foto" name="foto" accept="image/jpeg,image/png,image/webp"></div>
        <div class="col-12"><label class="form-label" for="m_desc">Descripción</label><textarea class="form-control" id="m_desc" name="descripcion" rows="3" maxlength="400"></textarea></div>
      </div></div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas" type="submit">Guardar</button></div>
    </form>
  </div></div>
</div>

<!-- Modal: registrar adopción directa -->
<div class="modal fade" id="modalAdoptar" tabindex="-1" aria-labelledby="tituloAd" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="POST" action="" data-validar>
      <?= csrf_campo() ?><input type="hidden" name="accion" value="adoptar"><input type="hidden" name="id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloAd">Registrar adopción</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <label class="form-label" for="ad_m">Mascota</label><input class="form-control mb-3" id="ad_m" name="nombre_mascota" readonly>
        <label class="form-label" for="ad_n">Nombre de quien adopta</label><input class="form-control" id="ad_n" name="adoptante" maxlength="80" required data-msg="Escribe el nombre del adoptante.">
        <p class="small text-muted mt-2 mb-0">La mascota saldrá del catálogo y quedará guardada en el historial de adoptadas.</p>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas" type="submit">Registrar</button></div>
    </form>
  </div></div>
</div>
