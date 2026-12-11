<?php
/**
 * Parte "dinámica" del catálogo de inicio: contador, filtros por categoría, tarjetas y paginación.
 * La usan dos archivos: la vista de inicio (primera carga) y api/catalogo.php (JavaScript, sin recargar la página).
 * Variables que necesita: $cat, $q, $res, $categorias, $yo
 */
$urlPagina = function (array $extra) use ($cat, $q): string {
    return url('index.php') . '?' . http_build_query(array_filter(array_merge(['cat' => $cat, 'q' => $q], $extra)));
};
?>
<p class="text-muted small mb-3"><?= (int)$res['total'] ?> resultado<?= $res['total'] === 1 ? '' : 's' ?></p>

<div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filtrar por categoría">
  <a class="filter-pill <?= $cat === 0 ? 'active' : '' ?>" href="<?= e(url('index.php') . ($q ? '?q=' . urlencode($q) : '')) ?>">Todas</a>
  <?php foreach ($categorias as $c): ?>
    <a class="filter-pill <?= $cat === (int)$c['id'] ? 'active' : '' ?>" href="<?= e(url('index.php') . '?' . http_build_query(array_filter(['cat' => $c['id'], 'q' => $q]))) ?>">
      <i class="fa-solid <?= e(icono_categoria($c['nombre'])) ?> me-1"></i><?= e($c['nombre']) ?> <span class="opacity-75">(<?= (int)$c['total'] ?>)</span></a>
  <?php endforeach; ?>
</div>

<?php if (!$res['items']): ?>
  <div class="h-card pad text-center text-muted"><i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i><p class="mb-0">No encontramos mascotas con ese filtro.</p></div>
<?php endif; ?>

<div class="row g-4">
  <?php foreach ($res['items'] as $m): $foto = img_url($m['imagen']); ?>
  <div class="col-sm-6 col-lg-4">
    <article class="h-card pet-card">
      <div class="pet-photo">
        <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="Foto de <?= e($m['nombre']) ?>" loading="lazy">
        <?php else: ?><i class="fa-solid <?= e(icono_categoria($m['categoria_nombre'])) ?>" aria-hidden="true"></i><?php endif; ?>
      </div>
      <div class="body">
        <div class="d-flex justify-content-between align-items-start gap-2">
          <h3><?= e($m['nombre']) ?></h3>
          <span class="tag <?= e(etiqueta_estado($m['estado'])) ?>"><?= e(estado_texto($m['estado'])) ?></span>
        </div>
        <div class="pet-meta"><?= e($m['categoria_nombre']) ?> · <?= e($m['raza']) ?> · <?= e($m['edad']) ?> · <?= e(ucfirst((string)$m['tamano'])) ?></div>
        <p class="mb-2 small"><?= e($m['descripcion']) ?></p>
        <div class="mt-auto d-flex flex-wrap gap-2 align-items-center">
          <?php if ($yo): ?>
            <button type="button" class="btn btn-huellas btn-sm js-editar" data-bs-toggle="modal" data-bs-target="#modalAdoptar"
                    data-f-mascota_id="<?= (int)$m['id'] ?>" data-f-nombre_mascota="<?= e($m['nombre']) ?>"><i class="fa-solid fa-heart me-1"></i>Me interesa</button>
          <?php else: ?>
            <a class="btn btn-huellas btn-sm" href="<?= e(url('login.php')) ?>"><i class="fa-solid fa-heart me-1"></i>Me interesa</a>
          <?php endif; ?>
          <?php if ($yo && (es_admin() || ($yo['rol'] === 'editor' && (int)$yo['id'] === (int)$m['usuario_id']))): ?>
            <a class="btn btn-soft btn-sm" href="<?= e(url('admin/mascotas.php')) ?>"><i class="fa-solid fa-pen me-1"></i>Gestionar</a>
          <?php endif; ?>
        </div>
      </div>
    </article>
  </div>
  <?php endforeach; ?>
</div>

<?php if ($res['paginas'] > 1): ?>
<nav class="mt-5" aria-label="Páginas">
  <ul class="pagination justify-content-center flex-wrap">
    <li class="page-item <?= $res['pagina'] <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($urlPagina(['pagina' => $res['pagina'] - 1])) ?>">Anterior</a></li>
    <?php for ($i = 1; $i <= $res['paginas']; $i++): ?>
      <li class="page-item <?= $i === $res['pagina'] ? 'active' : '' ?>"><a class="page-link" href="<?= e($urlPagina(['pagina' => $i])) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
    <li class="page-item <?= $res['pagina'] >= $res['paginas'] ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($urlPagina(['pagina' => $res['pagina'] + 1])) ?>">Siguiente</a></li>
  </ul>
</nav>
<?php endif; ?>
