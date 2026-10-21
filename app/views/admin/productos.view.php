<?php $vacio = ['id' => '', 'nombre' => '', 'tipo' => 'comida', 'precio' => '', 'stock' => '0', 'categoria_id' => '', 'clinica_id' => '', 'descripcion' => '']; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h1 class="section-title mb-0">Tienda y pedidos</h1><p class="text-muted mb-0">Productos de la tienda. Los asociados a la clínica muestran el sello "Avalado por clínica".</p></div>
  <button class="btn btn-huellas js-editar" data-bs-toggle="modal" data-bs-target="#modalProducto"<?= data_f($vacio) ?>><i class="fa-solid fa-plus me-2"></i>Nuevo producto</button>
</div>
<div class="h-card mb-5"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Producto</th><th>Tipo</th><th>Precio</th><th>Stock</th><th>Clínica</th><th class="text-end">Acciones</th></tr></thead><tbody>
  <?php foreach ($lista as $p): ?>
    <tr class="<?= (int)$p['activo'] ? '' : 'opacity-50' ?>">
      <td><strong><?= e($p['nombre']) ?></strong> <?php if (!(int)$p['activo']): ?><span class="tag tag-muted">Retirado</span><?php endif; ?></td>
      <td><?= e(Producto::TIPOS[$p['tipo']] ?? $p['tipo']) ?></td><td><?= e(dinero($p['precio'])) ?></td>
      <td><span class="tag <?= (int)$p['stock'] > 0 ? 'tag-ok' : 'tag-bad' ?>"><?= (int)$p['stock'] ?></span></td>
      <td><?= $p['clinica_nombre'] ? '<span class="tag tag-ok">Sí</span>' : '<span class="text-muted">—</span>' ?></td>
      <td class="text-end text-nowrap">
        <button class="btn btn-soft btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalProducto"<?= data_f([
          'id' => $p['id'], 'nombre' => $p['nombre'], 'tipo' => $p['tipo'], 'precio' => $p['precio'], 'stock' => $p['stock'],
          'categoria_id' => $p['categoria_id'], 'clinica_id' => $p['clinica_id'], 'descripcion' => $p['descripcion']]) ?>><i class="fa-solid fa-pen"></i></button>
        <?php if ((int)$p['activo']): ?>
          <button class="btn btn-peligro btn-sm js-confirmar" data-bs-toggle="modal" data-bs-target="#modalConfirmar" data-accion="eliminar" data-id="<?= (int)$p['id'] ?>"
                  data-texto="¿Retirar «<?= e($p['nombre']) ?>» de la tienda? Los pedidos anteriores se conservan." data-boton="Sí, retirar"><i class="fa-solid fa-trash"></i></button>
        <?php else: ?>
          <form method="POST" class="d-inline"><?= csrf_campo() ?><input type="hidden" name="accion" value="activar"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-mint btn-sm"><i class="fa-solid fa-rotate-left"></i></button></form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<h2 class="h4">Pedidos recientes</h2>
<div class="h-card"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>#</th><th>Cliente</th><th>Artículos</th><th>Total</th><th>Fecha</th><th>Estado</th></tr></thead><tbody>
  <?php if (!$pedidos): ?><tr><td colspan="6" class="text-center text-muted py-3">Todavía no hay pedidos.</td></tr><?php endif; ?>
  <?php foreach ($pedidos as $p): ?>
    <tr><td><?= (int)$p['id'] ?></td><td><?= e($p['cliente']) ?></td><td><?= (int)$p['articulos'] ?></td><td><?= e(dinero($p['total'])) ?></td><td><?= e(date('d/m/Y', strtotime($p['creado_en']))) ?></td>
      <td><form method="POST" class="d-flex gap-1" style="min-width:210px"><?= csrf_campo() ?><input type="hidden" name="accion" value="pedido"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <select class="form-select form-select-sm" name="estado" aria-label="Estado del pedido <?= (int)$p['id'] ?>"><?php foreach (['confirmado', 'entregado', 'cancelado'] as $est): ?><option value="<?= e($est) ?>" <?= $p['estado'] === $est ? 'selected' : '' ?>><?= e(ucfirst($est)) ?></option><?php endforeach; ?></select>
        <button class="btn btn-soft btn-sm">OK</button></form></td></tr>
  <?php endforeach; ?>
</tbody></table></div></div>

<div class="modal fade" id="modalProducto" tabindex="-1" aria-labelledby="tituloPr" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
    <form method="POST" enctype="multipart/form-data" data-validar><?= csrf_campo() ?><input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="">
      <div class="modal-header"><h2 class="modal-title h5" id="tituloPr">Producto</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body"><div class="row g-3">
        <div class="col-md-8"><label class="form-label" for="p_n">Nombre</label><input class="form-control" id="p_n" name="nombre" maxlength="80" required></div>
        <div class="col-md-4"><label class="form-label" for="p_t">Tipo</label><select class="form-select" id="p_t" name="tipo"><?php foreach (Producto::TIPOS as $k => $v): ?><option value="<?= e($k) ?>"><?= e($v) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label" for="p_pr">Precio</label><input class="form-control" type="number" step="0.01" min="0" id="p_pr" name="precio" required></div>
        <div class="col-md-3"><label class="form-label" for="p_s">Stock</label><input class="form-control" type="number" step="1" min="0" id="p_s" name="stock" required></div>
        <div class="col-md-3"><label class="form-label" for="p_c">Para</label><select class="form-select" id="p_c" name="categoria_id"><option value="">Todas</option><?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label" for="p_cl">Clínica</label><select class="form-select" id="p_cl" name="clinica_id"><option value="">Ninguna</option><?php if ($clinica): ?><option value="<?= (int)$clinica['id'] ?>"><?= e($clinica['nombre']) ?></option><?php endif; ?></select></div>
        <div class="col-12"><label class="form-label" for="p_f">Foto (opcional)</label><input class="form-control" type="file" id="p_f" name="foto" accept="image/jpeg,image/png,image/webp"></div>
        <div class="col-12"><label class="form-label" for="p_d">Descripción</label><textarea class="form-control" id="p_d" name="descripcion" rows="2" maxlength="300"></textarea></div>
      </div></div>
      <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-huellas">Guardar</button></div>
    </form>
  </div></div>
</div>
