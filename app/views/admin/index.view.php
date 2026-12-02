<div class="mb-4">
  <h1 class="section-title"><?= $admin ? 'Consola de administración' : 'Mi panel de editor' ?></h1>
  <p class="text-muted"><?= $admin ? 'Control de mascotas, usuarios, tienda y clínica.' : 'Gestiona las mascotas que tú publicaste y sus solicitudes.' ?></p>
</div>
<?php
$tarjetas = [['fa-paw', 'Disponibles', $kpi['disponibles']], ['fa-file-signature', 'Solicitudes pendientes', $kpi['pendientes']], ['fa-heart', 'Adopciones', $kpi['adopciones']]];
if ($admin) { array_push($tarjetas, ['fa-users', 'Usuarios activos', $kpi['usuarios']], ['fa-bag-shopping', 'Pedidos por entregar', $kpi['pedidos']], ['fa-calendar-check', 'Citas pendientes', $kpi['citas']], ['fa-envelope', 'Mensajes nuevos', $kpi['mensajes']]); }
?>
<div class="row g-3 mb-4">
  <?php foreach ($tarjetas as [$ico, $txt, $num]): ?>
    <div class="col-6 col-xl-4"><div class="h-card kpi d-flex justify-content-between align-items-center"><div><div class="num"><?= (int)$num ?></div><div class="small text-muted"><?= e($txt) ?></div></div><i class="fa-solid <?= e($ico) ?>"></i></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-4">
  <div class="col-lg-7">
    <h2 class="h5">Solicitudes pendientes</h2>
    <div class="h-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Mascota</th><th>Solicitante</th><th>Fecha</th></tr></thead><tbody>
      <?php if (!$pendientes): ?><tr><td colspan="3" class="text-center text-muted py-3">Nada pendiente 🎉</td></tr><?php endif; ?>
      <?php foreach ($pendientes as $s): ?><tr><td><?= e($s['mascota']) ?></td><td><?= e($s['nombre_solicitante']) ?></td><td><?= e(date('d/m/Y', strtotime($s['fecha_solicitud']))) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <div class="p-3 pt-0"><a class="btn btn-huellas btn-sm" href="<?= e(url('admin/solicitudes.php')) ?>">Ver todas</a></div></div>
  </div>
  <div class="col-lg-5">
    <h2 class="h5">Mascotas por categoría</h2>
    <div class="h-card pad mb-3">
      <?php foreach ($porCategoria as $c): ?><div class="d-flex justify-content-between py-1"><span><i class="fa-solid <?= e(icono_categoria($c['nombre'])) ?> me-2" style="color:var(--h-orange)"></i><?= e($c['nombre']) ?></span><span class="tag tag-orange"><?= (int)$c['total'] ?></span></div><?php endforeach; ?>
    </div>
    <?php if ($actividad): ?>
      <h2 class="h5">Actividad reciente</h2>
      <div class="h-card pad mb-3">
        <?php foreach ($actividad as $a): ?>
          <div class="py-1 small"><span class="tag <?= e(Auditoria::clase($a['accion'])) ?>"><?= e(Auditoria::ACCIONES[$a['accion']] ?? $a['accion']) ?></span>
            <?= e($a['descripcion']) ?><div class="text-muted"><?= e($a['usuario_nombre'] ?: 'Sistema') ?> · <?= e(date('d/m/Y H:i', strtotime($a['creado_en']))) ?></div></div>
        <?php endforeach; ?>
        <a class="btn btn-soft btn-sm mt-2" href="<?= e(url('admin/auditoria.php')) ?>">Ver toda la auditoría</a>
      </div>
    <?php endif; ?>
    <?php if ($porTipo): ?>
      <h2 class="h5">Tienda por tipo</h2>
      <div class="h-card pad">
        <?php foreach ($porTipo as $t): ?><div class="d-flex justify-content-between py-1"><span><?= e(Producto::TIPOS[$t['tipo']] ?? $t['tipo']) ?></span><span class="text-muted small"><?= (int)$t['total'] ?> productos · <?= (int)$t['unidades'] ?> uds.</span></div><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
