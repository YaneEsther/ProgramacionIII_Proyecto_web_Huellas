<div class="text-center mb-5"><h1 class="display-6">Sistema de Diseño <span style="color:var(--h-orange)">Huellas</span></h1>
  <p class="text-muted">Componentes cálidos y amigables. Usa el botón de la luna / sol para ver el modo oscuro.</p></div>

<h2 class="h4 mb-3">Paleta de colores</h2>
<div class="row g-3 mb-5">
  <?php foreach ([['Orange', '#FF8A5B', '--h-orange'], ['Coral', '#FFA07A', '--h-coral'], ['Mint', '#98E4D6', '--h-mint'], ['Sage', '#B8D4C1', '--h-sage'],
                  ['Cream', '#FFF8E7', '--h-cream'], ['Brown', '#8B5A3C', '--h-brown'], ['Gray', '#6B7280', '--h-gray'], ['Blue', '#60A5FA', '--h-blue']] as [$n, $hex, $var]): ?>
    <div class="col-6 col-md-3 col-lg-3"><div class="swatch" style="background:var(<?= e($var) ?>)"></div><div class="small mt-1"><strong><?= e($n) ?></strong> <span class="text-muted"><?= e($hex) ?></span></div></div>
  <?php endforeach; ?>
</div>

<h2 class="h4 mb-3">Botones</h2>
<div class="h-card pad mb-5 d-flex flex-wrap gap-3">
  <button class="btn btn-huellas"><i class="fa-solid fa-heart me-2"></i>Adoptar</button>
  <button class="btn btn-mint"><i class="fa-solid fa-magnifying-glass me-2"></i>Buscar mascota</button>
  <button class="btn btn-outline-huellas">Ver más</button>
  <button class="btn btn-soft">Cancelar</button>
  <button class="btn btn-peligro">Eliminar</button>
  <span class="btn btn-huellas btn-icon"><i class="fa-solid fa-heart"></i></span>
  <span class="btn btn-mint btn-icon"><i class="fa-solid fa-share"></i></span>
</div>

<h2 class="h4 mb-3">Etiquetas</h2>
<div class="h-card pad mb-5">
  <p class="mb-2 small text-muted">Estados</p>
  <div class="d-flex flex-wrap gap-2 mb-3"><span class="tag tag-ok">Disponible</span><span class="tag tag-warn">En proceso</span><span class="tag tag-muted">Adoptada</span><span class="tag tag-bad">Rechazada</span></div>
  <p class="mb-2 small text-muted">Características</p>
  <div class="d-flex flex-wrap gap-2"><span class="tag tag-ok">Amigable</span><span class="tag tag-orange">Juguetón</span><span class="tag tag-blue">Entrenado</span><span class="tag tag-warn">Tranquilo</span></div>
</div>

<h2 class="h4 mb-3">Formulario</h2>
<div class="h-card pad mb-5"><div class="row g-3">
  <div class="col-md-6"><label class="form-label" for="e1">Nombre</label><input class="form-control" id="e1" placeholder="Escribe tu nombre"></div>
  <div class="col-md-6"><label class="form-label" for="e2">Email</label><div class="input-icon"><i class="fa-solid fa-envelope lead-icon"></i><input class="form-control" id="e2" placeholder="tu@email.com"></div></div>
  <div class="col-md-6"><label class="form-label" for="e3">Tipo de mascota</label><select class="form-select" id="e3"><option>Selecciona una opción</option><option>Perro</option><option>Gato</option></select></div>
  <div class="col-md-6"><label class="form-label" for="e4">Contraseña</label><div class="input-icon"><i class="fa-solid fa-lock lead-icon"></i><input class="form-control" type="password" id="e4" value="12345678"><button type="button" class="toggle-pass" aria-label="Mostrar contraseña"><i class="fa-solid fa-eye"></i></button></div></div>
  <div class="col-12"><label class="form-label" for="e5">Mensaje</label><textarea class="form-control" id="e5" rows="3" placeholder="Cuéntanos sobre ti y por qué quieres adoptar…"></textarea></div>
</div></div>

<h2 class="h4 mb-3">Tarjeta de mascota</h2>
<div class="row g-4"><div class="col-md-4"><article class="h-card pet-card"><div class="pet-photo"><i class="fa-solid fa-dog"></i></div>
  <div class="body"><div class="d-flex justify-content-between"><h3>Max</h3><span class="tag tag-ok">Disponible</span></div><div class="pet-meta">Perros · Golden Retriever · 6 meses</div>
  <button class="btn btn-huellas btn-sm align-self-start mt-auto"><i class="fa-solid fa-heart me-1"></i>Me interesa</button></div></article></div></div>
