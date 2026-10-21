<?php
require __DIR__ . '/app/bootstrap.php';

if (es_post()) {
    csrf_validar();
    $accion = post('accion');
    if ($accion === 'cantidad') {
        Carrito::fijar((int)post('id'), (int)post('cantidad'));
    } elseif ($accion === 'quitar') {
        Carrito::fijar((int)post('id'), 0);
    } elseif ($accion === 'vaciar') {
        Carrito::vaciar();
    } elseif ($accion === 'comprar') {
        $u = requiere_login();                       // comprar exige cuenta
        $error = Pedido::crearDesdeCarrito((int)$u['id']);
        if ($error === null) { flash('success', '¡Compra confirmada! Puedes ver tu pedido en "Mi cuenta".'); redirigir('mi_cuenta.php#pedidos'); }
        flash('warning', $error);
    }
    redirigir('carrito.php');
}
render('carrito', ['titulo' => 'Carrito', 'activo' => 'tienda', 'det' => Carrito::detalle(), 'yo' => usuario_actual()]);
