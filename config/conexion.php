<?php
try {
    // Busca el archivo huellas.db en la raíz del proyecto
    $db = new PDO('sqlite:' . __DIR__ . '/../huellas.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    die("Error crítico de conexión a la base de datos: " . $e->getMessage());
}
