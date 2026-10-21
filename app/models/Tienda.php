<?php
/** Modelos de la tienda: productos, carrito (en sesión) y pedidos. */
class Producto
{
    const TIPOS = ['comida' => 'Comida', 'accesorios' => 'Accesorios', 'juguetes' => 'Juguetes',
                   'higiene' => 'Higiene', 'salud' => 'Salud'];
    const ICONOS = ['comida' => 'fa-bone', 'accesorios' => 'fa-ribbon', 'juguetes' => 'fa-baseball',
                    'higiene' => 'fa-pump-soap', 'salud' => 'fa-heart-pulse'];

    /** Entradas: tipo ('' = todos), categoría de mascota (0 = todas), búsqueda. Salida: productos activos con su clínica (LEFT JOIN). */
    public static function catalogo(string $tipo, int $catId, string $q): array
    {
        $donde = 'p.activo = 1';
        $p = [];
        if (isset(self::TIPOS[$tipo])) { $donde .= ' AND p.tipo = :t'; $p[':t'] = $tipo; }
        if ($catId > 0) { $donde .= ' AND (p.categoria_id IS NULL OR p.categoria_id = :c)'; $p[':c'] = $catId; }
        if ($q !== '')  { $donde .= ' AND p.nombre LIKE :q'; $p[':q'] = "%$q%"; }
        return consulta("SELECT p.*, c.nombre AS clinica_nombre FROM productos p
                         LEFT JOIN clinicas c ON c.id = p.clinica_id
                         WHERE $donde ORDER BY p.clinica_id IS NULL, p.nombre", $p);
    }

    public static function porId(int $id): ?array
    {
        return consulta_una('SELECT * FROM productos WHERE id = :id', [':id' => $id]);
    }

    /** Todos (activos e inactivos) para el panel. */
    public static function todos(): array
    {
        return consulta('SELECT p.*, c.nombre AS clinica_nombre FROM productos p
                         LEFT JOIN clinicas c ON c.id = p.clinica_id ORDER BY p.activo DESC, p.tipo, p.nombre');
    }

    /** Productos por tipo (COUNT + GROUP BY) para el resumen del panel. */
    public static function porTipo(): array
    {
        return consulta('SELECT tipo, COUNT(*) AS total, SUM(stock) AS unidades FROM productos WHERE activo = 1 GROUP BY tipo ORDER BY tipo');
    }

    public static function guardar(int $id, array $d): ?string
    {
        if ($d['nombre'] === '' || !isset(self::TIPOS[$d['tipo']])) { return 'Revisa el nombre y el tipo.'; }
        if (!is_numeric($d['precio']) || (float)$d['precio'] < 0 || !ctype_digit((string)$d['stock'])) { return 'Precio o stock no válidos.'; }
        $p = [':n' => $d['nombre'], ':d' => $d['descripcion'], ':t' => $d['tipo'], ':pr' => (float)$d['precio'],
              ':s' => (int)$d['stock'], ':cat' => $d['categoria_id'] ?: null, ':cli' => $d['clinica_id'] ?: null, ':i' => $d['imagen'] ?: null];
        if ($id > 0) {
            $p[':id'] = $id;
            ejecutar('UPDATE productos SET nombre = :n, descripcion = :d, tipo = :t, precio = :pr, stock = :s,
                             categoria_id = :cat, clinica_id = :cli, imagen = COALESCE(:i, imagen) WHERE id = :id', $p);
        } else {
            ejecutar('INSERT INTO productos (nombre, descripcion, tipo, precio, stock, categoria_id, clinica_id, imagen)
                      VALUES (:n, :d, :t, :pr, :s, :cat, :cli, :i)', $p);
        }
        return null;
    }

    public static function cambiarActivo(int $id, bool $activo): void
    {
        ejecutar('UPDATE productos SET activo = :a WHERE id = :id', [':a' => $activo ? 1 : 0, ':id' => $id]);
    }
}

class Carrito
{
    /** El carrito vive en la sesión como [id_producto => cantidad]. */
    private static function datos(): array { return $_SESSION['carrito'] ?? []; }

    public static function agregar(int $id, int $cant = 1): ?string
    {
        $p = Producto::porId($id);
        if (!$p || !(int)$p['activo']) { return 'Producto no disponible.'; }
        $nueva = (self::datos()[$id] ?? 0) + max(1, $cant);
        if ($nueva > (int)$p['stock']) { return 'No hay más unidades en stock.'; }
        $_SESSION['carrito'][$id] = $nueva;
        return null;
    }

    public static function fijar(int $id, int $cant): void
    {
        if ($cant <= 0) { unset($_SESSION['carrito'][$id]); return; }
        $p = Producto::porId($id);
        if ($p) { $_SESSION['carrito'][$id] = min($cant, (int)$p['stock']); }
    }

    public static function vaciar(): void { unset($_SESSION['carrito']); }

    /** Salida: número total de unidades (para la insignia del menú). */
    public static function unidades(): int { return (int)array_sum(self::datos()); }

    /** Salida: ['items' => filas de producto + cantidad + subtotal, 'total' => float]. */
    public static function detalle(): array
    {
        $carro = self::datos();
        if (!$carro) { return ['items' => [], 'total' => 0.0]; }
        $ids = array_map('intval', array_keys($carro));
        $marcas = implode(',', array_fill(0, count($ids), '?'));   // solo signos "?", nunca valores
        $st = db()->prepare("SELECT * FROM productos WHERE id IN ($marcas) AND activo = 1");
        $st->execute($ids);
        $items = []; $total = 0.0;
        foreach ($st->fetchAll() as $p) {
            $p['cantidad'] = min((int)$carro[$p['id']], (int)$p['stock']);
            $p['subtotal'] = $p['cantidad'] * (float)$p['precio'];
            $total += $p['subtotal'];
            $items[] = $p;
        }
        return ['items' => $items, 'total' => $total];
    }
}

class Pedido
{
    /**
     * Convierte el carrito en un pedido (transacción: descuenta stock solo si alcanza).
     * Salida: null si ok o texto de error. El pago es simulado (proyecto académico).
     */
    public static function crearDesdeCarrito(int $usuarioId): ?string
    {
        $det = Carrito::detalle();
        if (!$det['items']) { return 'Tu carrito está vacío.'; }
        $db = db();
        $db->beginTransaction();
        try {
            ejecutar('INSERT INTO pedidos (usuario_id, total) VALUES (:u, :t)', [':u' => $usuarioId, ':t' => $det['total']]);
            $pedidoId = (int)$db->lastInsertId();
            foreach ($det['items'] as $it) {
                $filas = ejecutar('UPDATE productos SET stock = stock - :c WHERE id = :id AND activo = 1 AND stock >= :c2',
                                  [':c' => $it['cantidad'], ':id' => (int)$it['id'], ':c2' => $it['cantidad']]);
                if ($filas !== 1) { throw new RuntimeException('Sin stock suficiente de ' . $it['nombre']); }
                ejecutar('INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio_unit) VALUES (:p, :pr, :c, :u)',
                         [':p' => $pedidoId, ':pr' => (int)$it['id'], ':c' => $it['cantidad'], ':u' => (float)$it['precio']]);
            }
            $db->commit();
            Carrito::vaciar();
            return null;
        } catch (RuntimeException $e) {
            $db->rollBack();
            return $e->getMessage();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** Salida: pedidos de un usuario con su cantidad de artículos (COUNT/SUM + GROUP BY). */
    public static function deUsuario(int $usuarioId): array
    {
        return consulta('SELECT p.id, p.total, p.estado, p.creado_en, SUM(i.cantidad) AS articulos
                         FROM pedidos p JOIN pedido_items i ON i.pedido_id = p.id
                         WHERE p.usuario_id = :u GROUP BY p.id ORDER BY p.id DESC', [':u' => $usuarioId]);
    }

    /** Salida: todos los pedidos para el panel (JOIN con usuario). */
    public static function todos(): array
    {
        return consulta('SELECT p.id, p.total, p.estado, p.creado_en, u.nombre AS cliente, SUM(i.cantidad) AS articulos
                         FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id
                         JOIN pedido_items i ON i.pedido_id = p.id
                         GROUP BY p.id ORDER BY p.id DESC LIMIT 50');
    }

    public static function cambiarEstado(int $id, string $estado): void
    {
        if (in_array($estado, ['confirmado', 'entregado', 'cancelado'], true)) {
            ejecutar('UPDATE pedidos SET estado = :e WHERE id = :id', [':e' => $estado, ':id' => $id]);
        }
    }
}
