<?php
session_start();
require_once 'config/conexion.php';

// REQUISITO UNIDAD 4: Protección de página administrativa
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";
$user_rol = $_SESSION['usuario_rol'];   // 'admin' | 'editor'
$user_id  = $_SESSION['usuario_id'];

/**
 * Entrada: $id (int), $rol (string), $userId (int)
 * Salida: bool — si el usuario en sesión puede editar/borrar esa mascota
 * Propósito: reforzar en el servidor la regla de roles (el editor solo
 * gestiona lo que él mismo publicó), sin depender solo de ocultar botones.
 */
function puedeGestionar(PDO $db, int $mascotaId, string $rol, int $userId): bool
{
    if ($rol === 'admin') return true;
    $stmt = $db->prepare("SELECT usuario_id FROM mascotas WHERE id = :id");
    $stmt->execute([':id' => $mascotaId]);
    $duenoId = $stmt->fetchColumn();
    return $duenoId !== false && (int)$duenoId === $userId;
}

// ------------------------------------------------------------
// CREAR (POST) — Unidad 4
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $nombre       = trim($_POST['nombre']);
    $categoria_id = (int)$_POST['categoria_id'];
    $descripcion  = trim($_POST['descripcion']);
    $edad         = trim($_POST['edad']);
    $tamano       = $_POST['tamano'];
    $raza         = trim($_POST['raza']);
    $imagen       = trim($_POST['imagen']);

    if ($nombre !== '' && $categoria_id > 0) {
        try {
            $sql = "INSERT INTO mascotas (categoria_id, usuario_id, nombre, descripcion, edad, tamano, raza, estado, imagen)
                    VALUES (:categoria_id, :usuario_id, :nombre, :descripcion, :edad, :tamano, :raza, 'disponible', :imagen)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':categoria_id' => $categoria_id,
                ':usuario_id'   => $user_id,
                ':nombre'       => $nombre,
                ':descripcion'  => $descripcion,
                ':edad'         => $edad,
                ':tamano'       => $tamano,
                ':raza'         => $raza,
                ':imagen'       => $imagen ?: null,
            ]);
            $mensaje = "<div class='alert alert-success border-0 shadow-sm mb-4'>✨ ¡Mascota registrada con éxito en el catálogo!</div>";
        } catch (PDOException $e) {
            $mensaje = "<div class='alert alert-danger border-0 shadow-sm mb-4'>Error al guardar: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $mensaje = "<div class='alert alert-danger border-0 shadow-sm mb-4'>El nombre y la categoría son obligatorios.</div>";
    }
}

// ------------------------------------------------------------
// EDITAR (POST) — Unidad 4, con control de acceso por rol
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'editar') {
    $id = (int)$_POST['id'];

    if (!puedeGestionar($db, $id, $user_rol, $user_id)) {
        $mensaje = "<div class='alert alert-danger border-0 shadow-sm mb-4'>No tienes permiso para editar esta mascota.</div>";
    } else {
        try {
            $sql = "UPDATE mascotas
                    SET categoria_id = :categoria_id, nombre = :nombre, descripcion = :descripcion,
                        edad = :edad, tamano = :tamano, raza = :raza, estado = :estado, imagen = :imagen
                    WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':categoria_id' => (int)$_POST['categoria_id'],
                ':nombre'       => trim($_POST['nombre']),
                ':descripcion'  => trim($_POST['descripcion']),
                ':edad'         => trim($_POST['edad']),
                ':tamano'       => $_POST['tamano'],
                ':raza'         => trim($_POST['raza']),
                ':estado'       => $_POST['estado'],
                ':imagen'       => trim($_POST['imagen']) ?: null,
                ':id'           => $id,
            ]);
            $mensaje = "<div class='alert alert-success border-0 shadow-sm mb-4'>✏️ Mascota actualizada correctamente.</div>";
        } catch (PDOException $e) {
            $mensaje = "<div class='alert alert-danger border-0 shadow-sm mb-4'>Error al actualizar: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}

// ------------------------------------------------------------
// ELIMINAR (POST, no GET) — con confirmación JS + control de rol
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $id = (int)$_POST['id'];

    if (!puedeGestionar($db, $id, $user_rol, $user_id)) {
        $mensaje = "<div class='alert alert-danger border-0 shadow-sm mb-4'>No tienes permiso para eliminar esta mascota.</div>";
    } else {
        try {
            $stmt = $db->prepare("DELETE FROM mascotas WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $mensaje = "<div class='alert alert-success border-0 shadow-sm mb-4'>🗑️ Registro eliminado correctamente.</div>";
        } catch (PDOException $e) {
            $mensaje = "<div class='alert alert-danger border-0 shadow-sm mb-4'>No se pudo eliminar: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}

// ------------------------------------------------------------
// Datos para la vista
// ------------------------------------------------------------
$categorias = $db->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

// JOIN (Unidad 5). Si es ADMIN ve todo el catálogo; si es EDITOR, solo lo suyo.
if ($user_rol === 'admin') {
    $sql_tabla = "SELECT m.*, c.nombre AS categoria_nombre, u.nombre AS usuario_nombre
                  FROM mascotas m
                  JOIN categorias c ON m.categoria_id = c.id
                  JOIN usuarios u ON m.usuario_id = u.id
                  ORDER BY m.id DESC";
    $mis_mascotas = $db->query($sql_tabla)->fetchAll(PDO::FETCH_ASSOC);
} else {
    $sql_tabla = "SELECT m.*, c.nombre AS categoria_nombre
                  FROM mascotas m
                  JOIN categorias c ON m.categoria_id = c.id
                  WHERE m.usuario_id = :user_id
                  ORDER BY m.id DESC";
    $stmt_tabla = $db->prepare($sql_tabla);
    $stmt_tabla->execute([':user_id' => $user_id]);
    $mis_mascotas = $stmt_tabla->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellas Panel — Gestión de Adopciones</title>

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
            --border: #E8DCC8;
            --card: #FFFFFF;
            --sidebar-bg: #2E2A24;
            --accent: #F2C879;
        }
        body { background-color: var(--bg); color: var(--ink); font-family: 'Inter', sans-serif; overflow-x: hidden; }
        h1, h2, h3, h4, .brand-panel { font-family: 'Fraunces', serif; }

        .sidebar { background-color: var(--sidebar-bg); min-height: 100vh; color: #FFF; padding: 2rem 1.5rem; position: fixed; width: 260px; z-index: 10; }
        .main-content { margin-left: 260px; padding: 3rem; width: calc(100% - 260px); }
        @media (max-width: 900px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main-content { margin-left: 0; width: 100%; padding: 1.5rem; }
        }

        .brand-panel { font-size: 1.6rem; font-weight: 600; color: var(--accent); margin-bottom: 2rem; display: block; text-decoration: none; }
        .nav-panel-link { color: #DCD8C9; display: flex; align-items: center; padding: 0.7rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 500; margin-bottom: 0.4rem; }
        .nav-panel-link:hover, .nav-panel-link.active { background-color: rgba(255,255,255,0.08); color: #FFF; }

        .admin-card { background-color: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 2rem; }
        .form-control, .form-select { border-color: var(--border); padding: 0.6rem 0.8rem; border-radius: 8px; font-size: 0.95rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 0.25rem rgba(242,117,74,0.12); }

        .btn-custom { background-color: var(--primary); border-color: var(--primary); color: #fff; padding: 0.65rem 1.2rem; border-radius: 999px; font-weight: 600; font-size: 0.95rem; }
        .btn-custom:hover { background-color: var(--primary-dark); border-color: var(--primary-dark); color: #fff; }
        .btn-outline-custom { border: 1px solid var(--border); color: var(--ink); border-radius: 999px; padding: 0.35rem 0.9rem; font-size: 0.85rem; background: #fff; }
        .btn-outline-custom:hover { background-color: #F5F0E6; }
        .btn-eliminar { border: 1px solid #E6BDB8; color: #A6534C; border-radius: 999px; padding: 0.35rem 0.9rem; font-size: 0.85rem; background: #fff; }
        .btn-eliminar:hover { background-color: #F6E2E0; }

        .table-custom { border-radius: 12px; overflow: hidden; border: 1px solid var(--border); }
        .table-custom thead th { background-color: #FBF3E6; color: var(--ink); font-weight: 600; text-transform: uppercase; font-size: 0.72rem; letter-spacing: 0.05em; padding: 0.9rem; border-bottom: 2px solid var(--border); }
        .table-custom tbody td { padding: 0.9rem; border-bottom: 1px solid var(--border); vertical-align: middle; font-size: 0.9rem; }

        .badge-estado { font-size: 0.7rem; font-weight: 600; padding: 0.35em 0.75em; border-radius: 999px; }
        .badge-disponible { background-color: #E4EFDF; color: #4F7548; }
        .badge-en_proceso { background-color: #FBEEDB; color: #966A24; }
        .badge-adoptada   { background-color: #F6E2E0; color: #A6534C; }

        .badge-rol { font-size: 0.68rem; background-color: var(--accent); color: var(--ink); padding: 0.2rem 0.55rem; border-radius: 6px; font-weight: 700; margin-left: 0.5rem; text-transform: uppercase; }
        .is-invalid { border-color: #C0433B !important; }
        .invalid-feedback { display: none; font-size: 0.8rem; }
        .is-invalid ~ .invalid-feedback, .form-control.is-invalid + .invalid-feedback { display: block; }
    </style>
</head>
<body>

<!-- Unidad 2: menú lateral con adaptación por rol -->
<div class="sidebar">
    <a href="index.php" class="brand-panel">Huellas.</a>

    <div class="mb-4 px-1">
        <small class="text-uppercase text-muted d-block" style="font-size:0.7rem; font-weight:600;">Usuario activo</small>
        <div class="d-flex align-items-center flex-wrap">
            <span class="fw-medium text-white"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
            <span class="badge-rol"><?php echo htmlspecialchars($user_rol); ?></span>
        </div>
    </div>

    <nav class="nav flex-column">
        <a class="nav-panel-link active" href="admin.php">🐾 Gestión de catálogo</a>
        <?php if ($user_rol === 'admin'): ?>
            <a class="nav-panel-link" href="#solicitudes">📄 Solicitudes de adopción</a>
        <?php endif; ?>
        <hr style="border-color: rgba(255,255,255,0.15); margin: 1.25rem 0;">
        <a class="nav-panel-link" href="index.php">👁️ Ver sitio público</a>
        <a class="nav-panel-link text-danger" href="logout.php">🚪 Cerrar sesión</a>
    </nav>
</div>

<div class="main-content">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1"><?php echo $user_rol === 'admin' ? 'Consola de administración' : 'Mis mascotas publicadas'; ?></h1>
        <p class="text-muted mb-0">
            <?php echo $user_rol === 'admin'
                ? 'Control de todas las mascotas y editores del CMS.'
                : 'Gestiona las mascotas que tú mismo has publicado.'; ?>
        </p>
    </div>

    <?php echo $mensaje; ?>

    <div class="row g-4">
        <!-- Formulario de creación -->
        <div class="col-xl-4">
            <div class="admin-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--primary-dark);">Registrar nueva mascota</h2>
                <form id="formMascota" action="admin.php" method="POST" novalidate>
                    <input type="hidden" name="accion" value="crear">

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                        <div class="invalid-feedback">Ingresa el nombre de la mascota.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Categoría</label>
                        <select name="categoria_id" id="categoria_id" class="form-select" required>
                            <option value="">Selecciona una opción</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona una categoría.</div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-medium">Edad</label>
                            <input type="text" name="edad" class="form-control" placeholder="Ej. 2 años">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-medium">Tamaño</label>
                            <select name="tamano" class="form-select">
                                <option value="pequeño">Pequeño</option>
                                <option value="mediano" selected>Mediano</option>
                                <option value="grande">Grande</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Raza</label>
                        <input type="text" name="raza" class="form-control" placeholder="Ej. Mestizo">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Imagen (nombre de archivo en /img)</label>
                        <input type="text" name="imagen" class="form-control" placeholder="rocky.jpg">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-medium">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-custom w-100">Publicar mascota</button>
                </form>
            </div>
        </div>

        <!-- Tabla de listado -->
        <div class="col-xl-8">
            <div class="admin-card p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <?php if ($user_rol === 'admin'): ?><th>Publicado por</th><?php endif; ?>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($mis_mascotas) === 0): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Todavía no hay mascotas registradas.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($mis_mascotas as $m): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($m['nombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($m['categoria_nombre']); ?></td>
                                <td><span class="badge-estado badge-<?php echo htmlspecialchars($m['estado']); ?>"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $m['estado']))); ?></span></td>
                                <?php if ($user_rol === 'admin'): ?><td><?php echo htmlspecialchars($m['usuario_nombre']); ?></td><?php endif; ?>
                                <td class="text-end">
                                    <button type="button" class="btn-outline-custom btn-editar"
                                        data-id="<?php echo $m['id']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($m['nombre']); ?>"
                                        data-categoria_id="<?php echo $m['categoria_id']; ?>"
                                        data-descripcion="<?php echo htmlspecialchars($m['descripcion']); ?>"
                                        data-edad="<?php echo htmlspecialchars($m['edad']); ?>"
                                        data-tamano="<?php echo htmlspecialchars($m['tamano']); ?>"
                                        data-raza="<?php echo htmlspecialchars($m['raza']); ?>"
                                        data-estado="<?php echo htmlspecialchars($m['estado']); ?>"
                                        data-imagen="<?php echo htmlspecialchars($m['imagen']); ?>">Editar</button>
                                    <button type="button" class="btn-eliminar btn-eliminar-trigger"
                                        data-id="<?php echo $m['id']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($m['nombre']); ?>">Eliminar</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de edición -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 14px;">
            <form action="admin.php" method="POST">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title" style="font-family:'Fraunces',serif;">Editar mascota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nombre</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Categoría</label>
                        <select name="categoria_id" id="edit_categoria_id" class="form-select" required>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-medium">Edad</label>
                            <input type="text" name="edad" id="edit_edad" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-medium">Tamaño</label>
                            <select name="tamano" id="edit_tamano" class="form-select">
                                <option value="pequeño">Pequeño</option>
                                <option value="mediano">Mediano</option>
                                <option value="grande">Grande</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Raza</label>
                        <input type="text" name="raza" id="edit_raza" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Estado</label>
                        <select name="estado" id="edit_estado" class="form-select">
                            <option value="disponible">Disponible</option>
                            <option value="en_proceso">En proceso</option>
                            <option value="adoptada">Adoptada</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Imagen (nombre de archivo)</label>
                        <input type="text" name="imagen" id="edit_imagen" class="form-control">
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-medium">Descripción</label>
                        <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-custom" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-custom">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmación de borrado (Unidad 2 y 3) -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 14px;">
            <form action="admin.php" method="POST">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" id="eliminar_id">
                <div class="modal-header">
                    <h5 class="modal-title" style="font-family:'Fraunces',serif;">Confirmar eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">¿Seguro que quieres eliminar a <strong id="eliminar_nombre"></strong>? Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-custom" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-eliminar" style="padding:0.6rem 1.2rem;">Sí, eliminar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
    // Validación en cliente (Unidad 3) para el formulario de creación
    document.getElementById('formMascota').addEventListener('submit', function (e) {
        let valido = true;
        const nombre = document.getElementById('nombre');
        const categoria = document.getElementById('categoria_id');

        if (nombre.value.trim() === '') { nombre.classList.add('is-invalid'); valido = false; }
        else { nombre.classList.remove('is-invalid'); }

        if (categoria.value === '') { categoria.classList.add('is-invalid'); valido = false; }
        else { categoria.classList.remove('is-invalid'); }

        if (!valido) e.preventDefault();
    });

    // Abrir modal de edición ya lleno con los datos de la fila (sin recargar la página)
    document.querySelectorAll('.btn-editar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('edit_id').value = btn.dataset.id;
            document.getElementById('edit_nombre').value = btn.dataset.nombre;
            document.getElementById('edit_categoria_id').value = btn.dataset.categoria_id;
            document.getElementById('edit_edad').value = btn.dataset.edad;
            document.getElementById('edit_tamano').value = btn.dataset.tamano;
            document.getElementById('edit_raza').value = btn.dataset.raza;
            document.getElementById('edit_estado').value = btn.dataset.estado;
            document.getElementById('edit_imagen').value = btn.dataset.imagen;
            document.getElementById('edit_descripcion').value = btn.dataset.descripcion;
            new bootstrap.Modal(document.getElementById('modalEditar')).show();
        });
    });

    // Confirmación por JavaScript antes de borrar (Unidad 3)
    document.querySelectorAll('.btn-eliminar-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('eliminar_id').value = btn.dataset.id;
            document.getElementById('eliminar_nombre').textContent = btn.dataset.nombre;
            new bootstrap.Modal(document.getElementById('modalEliminar')).show();
        });
    });
</script>
</body>
</html>