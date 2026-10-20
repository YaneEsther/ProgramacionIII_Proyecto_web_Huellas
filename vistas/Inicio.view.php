<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Huellas — Adopta una mascota</title>
<meta name="description" content="Huellas conecta mascotas rescatadas con familias que quieren adoptar.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">

<style>
  :root {
    --bg: #FBF3E6;
    --ink: #2E2A24;
    --primary: #F2754A;
    --primary-dark: #D9603A;
    --sage: #9DBE93;
    --accent: #F2754A;
    --card: #FFFFFF;
    --border: #E8DCC8;
  }

  body {
    background-color: var(--bg);
    color: var(--ink);
    font-family: 'Inter', sans-serif;
  }

  h1, h2, h3, .brand {
    font-family: 'Fraunces', serif;
  }

  a { color: var(--primary-dark); }

  /* Navbar */
  .site-header {
    background-color: var(--bg);
    border-bottom: 1px solid var(--border);
  }
  .brand {
    font-weight: 600;
    font-size: 1.4rem;
    color: var(--ink);
    letter-spacing: -0.01em;
  }
  .nav-link {
    color: var(--ink);
    font-weight: 500;
  }
  .nav-link:hover { color: var(--primary); }
  .btn-primary-custom {
    background-color: var(--primary);
    border-color: var(--primary);
    color: #fff;
    font-weight: 500;
    border-radius: 999px;
    padding: 0.5rem 1.3rem;
  }
  .btn-primary-custom:hover {
    background-color: var(--primary-dark);
    border-color: var(--primary-dark);
    color: #fff;
  }

  /* Hero */
  .hero {
    padding: 4rem 0;
  }
  .hero h1 {
    font-size: clamp(2.2rem, 4vw, 3.2rem);
    font-weight: 500;
    line-height: 1.15;
    max-width: 14ch;
  }
  .hero p.lead {
    max-width: 42ch;
    color: #4A5A44;
  }
  .btn-accent {
    background-color: var(--primary);
    border-color: var(--primary);
    color: #fff;
    font-weight: 600;
    padding: 0.65rem 1.4rem;
    border-radius: 999px;
  }
  .btn-accent:hover {
    background-color: var(--primary-dark);
    border-color: var(--primary-dark);
    color: #fff;
  }
  .hero-stat {
    border-left: 2px solid var(--accent);
    padding-left: 0.9rem;
  }
  .hero-stat .num {
    font-family: 'Fraunces', serif;
    font-size: 1.8rem;
    font-weight: 500;
    display: block;
    line-height: 1;
  }
  .hero-stat .label {
    font-size: 0.85rem;
    color: #5B6B55;
  }
  .hero-visual {
    background-color: var(--sage);
    border-radius: 16px;
    aspect-ratio: 4 / 3;
    display: flex;
    align-items: flex-end;
    padding: 1.5rem;
    color: #2E2A24;
    font-family: 'Fraunces', serif;
    font-style: italic;
  }

  /* Filtros */
  .filter-bar {
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    padding: 1rem 0;
  }
  .filter-btn {
    background: none;
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 0.35rem 1rem;
    font-size: 0.9rem;
    color: var(--ink);
  }
  .filter-btn.active {
    background-color: var(--ink);
    border-color: var(--ink);
    color: #fff;
  }

  /* Tarjetas de mascotas */
  .pet-card {
    background-color: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
  }
  .pet-photo {
    aspect-ratio: 4 / 3;
    background-color: #E4E0D2;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9A9484;
    font-size: 0.85rem;
  }
  .pet-card .body { padding: 1rem; }
  .pet-card h3 {
    font-size: 1.1rem;
    font-weight: 500;
    margin-bottom: 0.2rem;
  }
  .pet-meta {
    font-size: 0.85rem;
    color: #5B6B55;
    margin-bottom: 0.6rem;
  }
  .badge-estado {
    font-size: 0.72rem;
    font-weight: 500;
    padding: 0.3em 0.6em;
    border-radius: 999px;
  }
  .badge-disponible { background-color: #E4EFDF; color: #4F7548; }
  .badge-en_proceso { background-color: #FBEEDB; color: #966A24; }
  .badge-adoptada   { background-color: #F6E2E0; color: #A6534C; }

  footer {
    background-color: var(--ink);
    color: #DCD8C9;
    padding: 2.5rem 0;
    margin-top: 3rem;
  }
  footer a { color: #DCD8C9; text-decoration: none; }
  footer a:hover { color: var(--accent); }
</style>
</head>
<body>

<header class="site-header">
  <nav class="navbar navbar-expand-md container py-3">
    <a class="brand navbar-brand" href="index.php">Huellas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <ul class="navbar-nav align-items-md-center gap-md-3">
        <li class="nav-item"><a class="nav-link" href="index.php">Mascotas</a></li>
        
        <?php if (isset($_SESSION['usuario_nombre'])): ?>
          <!-- Si inició sesión, muestra su nombre y el acceso al panel -->
          <li class="nav-item"><span class="nav-link text-muted">👋 Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></span></li>
          <li class="nav-item"><a class="btn btn-primary-custom mt-2 mt-md-0" href="admin.php">Panel Administrativo</a></li>
          <li class="nav-item"><a class="nav-link text-danger small" href="logout.php">Salir</a></li>
        <?php else: ?>
          <!-- Si NO ha iniciado sesión, muestra las opciones normales -->
          <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
          <li class="nav-item"><a class="btn btn-primary-custom mt-2 mt-md-0" href="login.php">Publicar una mascota</a></li>
        <?php endif; ?>
        
      </ul>
    </div>
  </nav>
</header>



<main>
  <section class="hero container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h1>Cada huella merece un hogar</h1>
        <p class="lead">Conectamos mascotas rescatadas con familias listas para adoptar. Sin intermediarios, sin costos ocultos.</p>
        <a href="#listado" class="btn btn-accent">Ver mascotas disponibles</a>
        <div class="d-flex gap-4 mt-4 flex-wrap">
          <div class="hero-stat">
            <span class="num"><?php echo (int)($total_mascotas ?? 0); ?></span>
            <span class="label">mascotas en Huellas</span>
          </div>
          <div class="hero-stat">
            <span class="num"><?php echo (int)($total_categorias ?? 0); ?></span>
            <span class="label">categorías</span>
          </div>
          <div class="hero-stat">
            <span class="num"><?php echo (int)($total_adoptadas ?? 0); ?></span>
            <span class="label">ya adoptadas</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-visual">
          <p class="mb-0">"Rocky esperó 4 meses. Ahora tiene patio propio."</p>
        </div>
      </div>
    </div>
  </section>

  <div class="filter-bar">
    <div class="container d-flex gap-2 flex-wrap" role="group" aria-label="Filtrar por categoría">
      <button type="button" class="filter-btn active" data-categoria="todas">Todas</button>
      <button type="button" class="filter-btn" data-categoria="Perros">Perros</button>
      <button type="button" class="filter-btn" data-categoria="Gatos">Gatos</button>
      <button type="button" class="filter-btn" data-categoria="Otros">Otros</button>
    </div>
  </div>

    <section id="listado" class="container py-5">
    <h2 class="h3 mb-4">Mascotas disponibles</h2>
    <div class="row g-4">

      <!-- BUCLE DINÁMICO: Renderiza desde SQLite con protección OWASP (htmlspecialchars) -->
      <?php if (isset($mascotas) && count($mascotas) > 0): ?>
        <?php foreach ($mascotas as $mascota): ?>
        <div class="col-sm-6 col-lg-4 pet-col" data-categoria="<?php echo htmlspecialchars($mascota['categoria_nombre'] ?? ''); ?>">
          <article class="pet-card">
            <div class="pet-photo">
                <?php if(!empty($mascota['imagen'])): ?>
                    <!-- Esto busca la foto en una carpeta llamada img/ -->
                    <img src="img/<?php echo htmlspecialchars($mascota['imagen']); ?>" alt="Foto" class="img-fluid w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span>foto de <?php echo htmlspecialchars($mascota['nombre']); ?></span>
                <?php endif; ?>
            </div>
            <div class="body">
              <!-- Estado dinámico -->
              <span class="badge-estado badge-<?php echo $mascota['estado']; ?>">
                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $mascota['estado']))); ?>
              </span>
              <h3 class="mt-2"><?php echo htmlspecialchars($mascota['nombre']); ?></h3>
              <p class="pet-meta">
                <strong><?php echo htmlspecialchars($mascota['categoria_nombre'] ?? 'Mascota'); ?></strong> · 
                <?php echo htmlspecialchars($mascota['raza']); ?> · <?php echo htmlspecialchars($mascota['edad']); ?>
              </p>
              <p class="mb-2"><?php echo htmlspecialchars($mascota['descripcion']); ?></p>
              <small class="text-muted d-block">Publicado por: <?php echo htmlspecialchars($mascota['usuario_nombre']); ?></small>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="alert alert-warning text-center">No se encontraron mascotas en la base de datos o el archivo huellas.db está vacío.</p>
        </div>
      <?php endif; ?>

    </div>

    <!-- PAGINACIÓN DE 5 EN 5 (Requisito Unidad 5) -->
    <?php if (isset($total_paginas) && $total_paginas > 1): ?>
    <nav class="mt-5" aria-label="Navegación de páginas">
      <ul class="pagination justify-content-center">
        <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
          <a class="page-link" href="?pagina=<?php echo $pagina_actual - 1; ?>">Anterior</a>
        </li>
        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
          <li class="page-item <?php echo ($pagina_actual == $i) ? 'active' : ''; ?>">
            <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
          <a class="page-link" href="?pagina=<?php echo $pagina_actual + 1; ?>">Siguiente</a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>

  </section>

</main>

<footer>
  <div class="container d-flex flex-wrap justify-content-between gap-3">
    <p class="mb-0">Huellas — Proyecto Final, Lenguaje de Programación III, UASD.</p>
    <div class="d-flex gap-3">
      <a href="#como-funciona">Cómo funciona</a>
      <a href="login.php">Panel administrativo</a>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
  // Filtro de mascotas por categoría (Unidad 3: interactividad con JS)
  document.querySelectorAll('.filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.filter-btn').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      const categoriaElegida = btn.dataset.categoria;

      document.querySelectorAll('.pet-col').forEach(function (col) {
        const mostrar = categoriaElegida === 'todas' || col.dataset.categoria === categoriaElegida;
        col.style.display = mostrar ? '' : 'none';
      });
    });
  });
</script>
</body>
</html>