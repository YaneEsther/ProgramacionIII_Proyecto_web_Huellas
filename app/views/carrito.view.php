<h1 class="section-title mb-3"><i class="fa-solid fa-cart-shopping me-2" style="color:var(--h-orange)"></i>Tu carrito</h1>
<?php if (!$det['items']): ?>
  <div class="h-card pad text-center"><p class="text-muted">Tu carrito está vacío.</p><a class="btn btn-huellas" href="<?= e(url('tienda.php')) ?>">Ir a la tienda</a></div>
<?php else: ?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="h-card"><div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Producto</th><th>Precio</th><th style="width:130px">Cantidad</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($det['items'] as $it): ?>
        <tr>
          <td><strong><?= e($it['nombre']) ?></strong></td>
          <td><?= e(dinero($it['precio'])) ?></td>
          <td>
            <form method="POST" class="d-flex gap-1"><?= csrf_campo() ?>
              <input type="hidden" name="accion" value="cantidad"><input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <input class="form-control form-control-sm" type="number" name="cantidad" min="1" max="<?= (int)$it['stock'] ?>" value="<?= (int)$it['cantidad'] ?>" aria-label="Cantidad de <?= e($it['nombre']) ?>">
              <button class="btn btn-soft btn-sm btn-icon" aria-label="Actualizar"><i class="fa-solid fa-rotate"></i></button>
            </form>
          </td>
          <td><?= e(dinero($it['subtotal'])) ?></td>
          <td class="text-end"><form method="POST"><?= csrf_campo() ?><input type="hidden" name="accion" value="quitar"><input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
            <button class="btn btn-peligro btn-sm btn-icon" aria-label="Quitar <?= e($it['nombre']) ?>"><i class="fa-solid fa-xmark"></i></button></form></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div></div>
  </div>
  <div class="col-lg-4">
    <div class="h-card pad">
      <h2 class="h5">Resumen</h2>
      <div class="d-flex justify-content-between my-3"><span>Total</span><span class="price"><?= e(dinero($det['total'])) ?></span></div>
      <?php if ($yo): ?>
        <form method="POST"><?= csrf_campo() ?><input type="hidden" name="accion" value="comprar">
          <button class="btn btn-huellas w-100"><i class="fa-solid fa-lock me-2"></i>Confirmar compra</button></form>
        <p class="small text-muted mt-2 mb-0">Pago simulado: es un proyecto académico, no se cobra dinero.</p>
      <?php else: ?>
        <a class="btn btn-huellas w-100" href="<?= e(url('login.php')) ?>">Inicia sesión para comprar</a>
      <?php endif; ?>
      <form method="POST" class="mt-2"><?= csrf_campo() ?><input type="hidden" name="accion" value="vaciar"><button class="btn btn-soft btn-sm w-100">Vaciar carrito</button></form>
    </div>
  </div>
</div>
<?php endif; ?>
