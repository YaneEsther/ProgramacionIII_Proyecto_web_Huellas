<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin']);

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    $id = (int)post('id');
    if ($accion === 'guardar') {
        $error = Clinica::guardarServicio($id, [
            'nombre' => post('nombre'), 'descripcion' => post('descripcion'), 'tipo' => post('tipo'),
            'frecuencia' => post('frecuencia'), 'precio_ref' => post('precio_ref'), 'categoria_id' => (int)post('categoria_id'),
        ]);
        $error === null ? flash('success', 'Servicio guardado.') : flash('danger', $error);
    } elseif ($accion === 'eliminar') {
        $error = Clinica::eliminarServicio($id);
        $error === null ? flash('success', 'Servicio eliminado.') : flash('warning', $error);
    } elseif ($accion === 'cita') {
        Cita::cambiarEstado($id, post('estado'));
        flash('success', 'Cita actualizada.');
    }
    redirigir('admin/clinica.php');
}

render('admin/clinica', [
    'titulo' => 'Clínica y citas', 'activo' => 'clinica',
    'servicios' => Clinica::servicios(0), 'citas' => Cita::todas(),
    'categorias' => Mascota::categorias(), 'clinica' => Clinica::principal(),
], 'admin');
