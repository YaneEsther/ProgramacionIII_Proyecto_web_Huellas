<?php
/**
 * Conexión PDO a MariaDB/MySQL (XAMPP) + funciones auxiliares de consulta.
 * TODAS las consultas usan sentencias preparadas (parámetros enlazados).
 */

/** Salida: arreglo con la configuración de app/config/config.php (se lee una sola vez). */
function config(): array
{
    static $cfg = null;
    if ($cfg === null) { $cfg = require BASE_PATH . '/app/config/config.php'; }
    return $cfg;
}

/** Salida: PDO — conexión única (singleton) a la base `huellas`. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config()['db'];
        try {
            $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['nombre']};charset={$c['charset']}";
            $pdo = new PDO($dsn, $c['usuario'], $c['clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,   // sentencias preparadas reales
            ]);
            // Misma hora en PHP y en MySQL (NOW(), CURRENT_TIMESTAMP)
            $pdo->exec("SET time_zone = '" . config()['utc_offset'] . "'");
        } catch (PDOException $e) {
            error_log('Huellas DB: ' . $e->getMessage());
            http_response_code(500);
            exit('No se pudo conectar con la base de datos. Revisa que MySQL esté encendido en XAMPP, '
               . 'que hayas importado database/huellas_mysql.sql en phpMyAdmin y que app/config/config.php tenga el usuario correcto.');
        }
    }
    return $pdo;
}

/**
 * Entradas: SQL con parámetros (:nombre) y arreglo de valores.
 * Enteros y booleanos se enlazan como INT, null como NULL y lo demás como texto.
 * Ojo: con sentencias preparadas reales un mismo :nombre no puede repetirse en la consulta.
 */
function prepara(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    foreach ($params as $k => $v) {
        if (is_bool($v)) { $v = $v ? 1 : 0; }
        $st->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : ($v === null ? PDO::PARAM_NULL : PDO::PARAM_STR));
    }
    $st->execute();
    return $st;
}

/** Salida: todas las filas (array de arrays) */
function consulta(string $sql, array $params = []): array
{
    return prepara($sql, $params)->fetchAll();
}

/** Salida: una fila o null */
function consulta_una(string $sql, array $params = []): ?array
{
    $fila = prepara($sql, $params)->fetch();
    return $fila === false ? null : $fila;
}

/** Salida: primer valor de la primera fila (ej. COUNT) */
function escalar(string $sql, array $params = [])
{
    return prepara($sql, $params)->fetchColumn();
}

/** Salida: filas afectadas (INSERT/UPDATE/DELETE). En UPDATE, MySQL cuenta solo las filas que realmente cambiaron. */
function ejecutar(string $sql, array $params = []): int
{
    return prepara($sql, $params)->rowCount();
}
