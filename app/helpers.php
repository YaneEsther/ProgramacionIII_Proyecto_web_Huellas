<?php
/** Funciones reutilizables: escape, URLs, mensajes, CSRF, autenticación, imágenes y vistas. */

/** Entrada: texto o null. Salida: texto escapado para HTML (protección XSS). */
function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Entrada: ruta relativa (ej. 'admin/index.php'). Salida: URL dentro del sitio. */
function url(string $ruta = ''): string
{
    return BASE_URL . ltrim($ruta, '/');
}

/** Redirige y termina la ejecución. */
function redirigir(string $ruta)
{
    header('Location: ' . url($ruta));
    exit;
}

/** Entrada: número. Salida: "$1,234.50" */
function dinero($n): string
{
    return '$' . number_format((float)$n, 2);
}

function es_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/** Lee un campo POST como texto recortado. */
function post(string $campo, string $defecto = ''): string
{
    return isset($_POST[$campo]) && is_string($_POST[$campo]) ? trim($_POST[$campo]) : $defecto;
}

// ---------- Mensajes flash (se muestran una sola vez) ----------
/** Entradas: tipo ('success','danger','warning','info') y mensaje. */
function flash(string $tipo, string $msg): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $msg];
}

function flash_tomar(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Salida: <input hidden> para incluir en todo formulario POST. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Verifica el token (campo POST o cabecera X-CSRF-Token en fetch). Si falla, responde 419. */
function csrf_validar(): void
{
    $t = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(419);
        exit('La sesión expiró o la petición no es válida. Recarga la página e inténtalo de nuevo.');
    }
}

// ---------- Autenticación y roles ----------
/**
 * Salida: usuario en sesión (id, nombre, email, rol) o null.
 * Se revalida contra la BD en cada petición: si el admin desactiva o elimina una cuenta, la sesión muere.
 */
function usuario_actual(): ?array
{
    static $cargado = false, $u = null;
    if ($cargado) { return $u; }
    $cargado = true;
    if (empty($_SESSION['usuario_id'])) { return null; }
    $fila = consulta_una('SELECT id, nombre, email, rol, activo, eliminado_en FROM usuarios WHERE id = :id',
                         [':id' => (int)$_SESSION['usuario_id']]);
    if (!$fila || !(int)$fila['activo'] || $fila['eliminado_en'] !== null) {   // desactivada o eliminada: la sesión muere
        unset($_SESSION['usuario_id']);
        return null;
    }
    return $u = $fila;
}

function es_admin(): bool { $u = usuario_actual(); return $u && $u['rol'] === 'admin'; }
function es_staff(): bool { $u = usuario_actual(); return $u && in_array($u['rol'], ['admin', 'editor'], true); }

/** Exige sesión activa; si no, manda al login. Salida: el usuario. */
function requiere_login(): array
{
    $u = usuario_actual();
    if (!$u) {
        flash('info', 'Inicia sesión para continuar.');
        redirigir('login.php');
    }
    return $u;
}

/** Entrada: roles permitidos. Responde 403 si el rol no alcanza. */
function requiere_rol(array $roles): array
{
    $u = requiere_login();
    if (!in_array($u['rol'], $roles, true)) {
        http_response_code(403);
        render('403', ['titulo' => 'Acceso denegado']);
        exit;
    }
    return $u;
}

// ---------- Imágenes ----------
/** Entrada: nombre de archivo guardado. Salida: URL pública si el archivo existe, o null (se muestra un ícono). */
function img_url(?string $archivo): ?string
{
    if (!$archivo) { return null; }
    $archivo = basename($archivo);
    foreach (['uploads', 'img'] as $carpeta) {
        if (is_file(BASE_PATH . "/$carpeta/$archivo")) {
            return url($carpeta . '/' . rawurlencode($archivo));
        }
    }
    return null;
}

/**
 * Entrada: nombre del <input type=file>. Salida: nombre del archivo guardado o null.
 * Si hay un problema deja el texto en $error. Valida tamaño (2 MB) y que realmente sea JPG/PNG/WEBP.
 */
function guardar_imagen(string $campo, ?string &$error = null): ?string
{
    if (empty($_FILES[$campo]) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) { return null; }
    $f = $_FILES[$campo];
    if ($f['error'] !== UPLOAD_ERR_OK) { $error = 'No se pudo subir la imagen.'; return null; }
    if ($f['size'] > 2 * 1024 * 1024) { $error = 'La imagen no puede pasar de 2 MB.'; return null; }
    $info = @getimagesize($f['tmp_name']);
    $tipos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($tipos[$info[2]])) { $error = 'La imagen debe ser JPG, PNG o WEBP.'; return null; }
    $dir = BASE_PATH . '/uploads';
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
    $nombre = bin2hex(random_bytes(8)) . '.' . $tipos[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], "$dir/$nombre")) { $error = 'No se pudo guardar la imagen.'; return null; }
    return $nombre;
}

// ---------- Vistas (MVC) ----------
/**
 * Entradas: nombre de la vista (app/views/<nombre>.view.php), datos y layout ('publico' | 'admin').
 * La vista se captura y se inserta dentro del layout (cabecera, menú, tema claro/oscuro).
 */
function render(string $__vista, array $__datos = [], string $__layout = 'publico'): void
{
    // Los parámetros llevan "__" para que no choquen con variables que los controladores pasan a la vista
    // (antes, un dato llamado "vista" era ignorado en silencio por extract()).
    extract($__datos, EXTR_SKIP);
    ob_start();
    require BASE_PATH . "/app/views/$__vista.view.php";
    $contenido = ob_get_clean();
    $titulo = $titulo ?? 'Huellas';
    require BASE_PATH . "/app/views/layout/$__layout.layout.php";
}

/** Ícono Font Awesome según la categoría de mascota/producto. */
function icono_categoria(?string $nombre): string
{
    $n = mb_strtolower((string)$nombre);
    if (strpos($n, 'perr') !== false) { return 'fa-dog'; }
    if (strpos($n, 'gat') !== false)  { return 'fa-cat'; }
    return 'fa-paw';
}

/** Clase de etiqueta (pill) según estado. */
function etiqueta_estado(string $estado): string
{
    $mapa = ['disponible' => 'tag-ok', 'en_proceso' => 'tag-warn', 'adoptada' => 'tag-muted',
             'pendiente' => 'tag-warn', 'aprobada' => 'tag-ok', 'rechazada' => 'tag-bad',
             'confirmado' => 'tag-ok', 'entregado' => 'tag-ok', 'cancelado' => 'tag-bad',
             'confirmada' => 'tag-ok', 'completada' => 'tag-muted', 'cancelada' => 'tag-bad',
             'nuevo' => 'tag-warn', 'leido' => 'tag-blue', 'resuelto' => 'tag-ok'];
    return $mapa[$estado] ?? 'tag-muted';
}

function estado_texto(string $estado): string
{
    return ucfirst(str_replace('_', ' ', $estado));
}

/**
 * Entrada: ['campo' => valor]. Salida: atributos data-f-campo="valor" (escapados).
 * Los usa huellas.js para rellenar el modal de crear/editar con los datos de la fila.
 */
function data_f(array $valores): string
{
    $s = '';
    foreach ($valores as $k => $v) {
        $s .= ' data-f-' . e($k) . '="' . e((string)$v) . '"';
    }
    return $s;
}

/** Lee un campo POST SIN recortar (para contraseñas). Si no es texto, devuelve ''. */
function post_raw(string $campo): string
{
    return isset($_POST[$campo]) && is_string($_POST[$campo]) ? $_POST[$campo] : '';
}

/** Salida: IP de quien hace la petición (para la auditoría). No se confía en cabeceras X-Forwarded-For. */
function ip_cliente(): ?string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    return is_string($ip) ? mb_substr($ip, 0, 45) : null;
}

/**
 * Entrada: texto JSON de la auditoría (o null). Salida: lista de [campo, valor] lista para mostrar.
 * Los valores se devuelven como texto; quien los imprime debe escaparlos con e().
 */
function auditoria_pares(?string $json): array
{
    if ($json === null || $json === '') { return []; }
    $d = json_decode($json, true);
    if (!is_array($d)) { return [['valor', (string)$json]]; }
    $pares = [];
    foreach ($d as $campo => $valor) {
        if (is_array($valor)) { $valor = json_encode($valor, JSON_UNESCAPED_UNICODE); }
        $pares[] = [(string)$campo, $valor === null ? '—' : (string)$valor];
    }
    return $pares;
}
