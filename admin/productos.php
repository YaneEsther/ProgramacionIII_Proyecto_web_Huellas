<?php
require dirname(__DIR__) . '/app/bootstrap.php';
$u = requiere_rol(['admin']);

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    $id = (int)post('id');
    if ($accion === 'guardar') {
        $error = null;
        $imagen = guardar_imagen('foto', $error);
        if ($error) { flash('danger', $error); }
        else {
            $error = Producto::guardar($id, [
                'nombre' => post('nombre'), 'descripcion' => post('descripcion'), 'tipo' => post('tipo'),
                'precio' => post('precio'), 'stock' => post('stock', '0'),
                'categoria_id' => (int)post('categoria_id'), 'clinica_id' => (int)post('clinica_id'), 'imagen' => $imagen,
            ]);
            $error === null ? flash('success', 'Producto guardado.') : flash('danger', $error);
        }
    } elseif ($accion === 'activar' || $accion === 'eliminar') {
        // "Eliminar" un producto = retirarlo de la tienda (se conserva por los pedidos antiguos)
        Producto::cambiarActivo($id, $accion === 'activar');
        flash('success', $accion === 'activar' ? 'Producto visible otra vez.' : 'Producto retirado de la tienda.');
    } elseif ($accion === 'pedido') {
        Pedido::cambiarEstado($id, post('estado'));
        flash('success', 'Pedido actualizado.');
    }
    redirigir('admin/productos.php');
}

render('admin/productos', [
    'titulo' => 'Tienda y pedidos', 'activo' => 'productos',
    'lista' => Producto::todos(), 'pedidos' => Pedido::todos(),
    'categorias' => Mascota::categorias(), 'clinica' => Clinica::principal(),
], 'admin');
