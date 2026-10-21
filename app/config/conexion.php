<?php
/**
 * Conexión PDO a SQLite + funciones auxiliares de consulta.
 * TODAS las consultas usan sentencias preparadas (parámetros enlazados).
 */

/** Salida: PDO — conexión única (singleton) a database/huellas.db */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('sqlite:' . BASE_PATH . '/database/huellas.db');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } catch (PDOException $e) {
            error_log('Huellas DB: ' . $e->getMessage());
            http_response_code(500);
            exit('No se pudo conectar con la base de datos.');
        }
    }
    return $pdo;
}

/** Entradas: SQL con parámetros (:nombre) y arreglo de valores. Los enteros se enlazan como INT. */
function prepara(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    foreach ($params as $k => $v) {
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

/** Salida: filas afectadas (INSERT/UPDATE/DELETE) */
function ejecutar(string $sql, array $params = []): int
{
    return prepara($sql, $params)->rowCount();
}
