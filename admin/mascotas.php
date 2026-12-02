<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin', 'editor']);

/**
 * Entrada: referencia a $error. Salida: arreglo con los datos del formulario ya limpios.
 * Valida en el servidor (la validación JS es solo comodidad) y sube la foto si viene.
 */
function datos_mascota(?string &$error): array
{
    $cats = array_map('intval', array_column(Mascota::categorias(), 'id'));
    $d = ['categoria_id' => (int)post('categoria_id'), 'nombre' => post('nombre'), 'descripcion' => post('descripcion'),
          'edad' => post('edad'), 'tamano' => post('tamano'), 'raza' => post('raza'), 'estado' => post('estado', 'disponible'), 'imagen' => null];
    if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 60) { $error = 'El nombre es obligatorio (máximo 60 caracteres).'; }
    elseif (!in_array($d['categoria_id'], $cats, true))       { $error = 'Elige una categoría válida.'; }
    elseif (!in_array($d['tamano'], ['pequeño', 'mediano', 'grande'], true)) { $error = 'Elige un tamaño válido.'; }
    elseif (mb_strlen($d['raza']) > 100 || mb_strlen($d['edad']) > 50 || mb_strlen($d['descripcion']) > 400) { $error = 'La raza (máx. 100), la edad (máx. 50) o la descripción (máx. 400) son demasiado largas.'; }
    else { $d['imagen'] = guardar_imagen('foto', $error); }
    return $d;
}

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    $id = (int)post('id');

    if ($accion === 'crear') {
        $error = null; $d = datos_mascota($error);
        if ($error) { flash('danger', $error); }
        else { Mascota::crear($d, (int)$u['id']); flash('success', '¡Mascota publicada!'); }
    } elseif (in_array($accion, ['editar', 'eliminar', 'adoptar'], true)) {
        if (!Mascota::puedeGestionar($id, $u)) {
            flash('danger', 'No tienes permiso sobre esa mascota.');
        } elseif ($accion === 'editar') {
            $error = null; $d = datos_mascota($error);
            if ($error) { flash('danger', $error); }
            else { Mascota::actualizar($id, $d); flash('success', 'Mascota actualizada.'); }
        } elseif ($accion === 'eliminar') {
            $error = Mascota::eliminar($id);
            $error === null ? flash('success', 'Mascota eliminada.') : flash('warning', $error);
        } else { // adopción directa (sin solicitud): se guarda en el historial
            $m = Mascota::porId($id);
            $adoptante = post('adoptante');
            if (!$m || $m['estado'] === 'adoptada') { flash('warning', 'Esa mascota ya figura como adoptada.'); }
            elseif ($adoptante === '') { flash('warning', 'Escribe el nombre de quien adopta.'); }
            else { Mascota::registrarAdopcion($id, null, mb_substr($adoptante, 0, 80)); flash('success', 'Adopción registrada. ' . $m['nombre'] . ' pasó al historial de adoptadas.'); }
        }
    }
    redirigir('admin/mascotas.php');
}

render('admin/mascotas', [
    'titulo' => 'Mascotas', 'activo' => 'mascotas', 'admin' => $u['rol'] === 'admin',
    'lista' => Mascota::gestion($u), 'categorias' => Mascota::categorias(),
], 'admin');
