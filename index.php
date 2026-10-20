<?php
// index.php
session_start(); // Habilita leer los datos de sesión en la página de inicio
require_once 'config/conexion.php';

// Paginación de 5 en 5 (Unidad 5)
$por_pagina = 5;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;
$offset = ($pagina_actual - 1) * $por_pagina;

try {
    // Estadísticas con COUNT (Unidad 5)
    $total_mascotas = $db->query("SELECT COUNT(*) FROM mascotas")->fetchColumn();
    $total_categorias = $db->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
    $total_adoptadas = $db->query("SELECT COUNT(*) FROM mascotas WHERE estado = 'adoptada'")->fetchColumn();

    // Consulta con JOIN (Unidad 5) usando Sentencias Preparadas (Unidad 4)
    $sql = "SELECT m.*, c.nombre AS categoria_nombre, u.nombre AS usuario_nombre 
            FROM mascotas m
            JOIN categorias c ON m.categoria_id = c.id
            JOIN usuarios u ON m.usuario_id = u.id
            LIMIT :limit OFFSET :offset";
            
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':limit', $por_pagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $mascotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $total_paginas = ceil($total_mascotas / $por_pagina);
} catch (PDOException $e) {
    die("Error al consultar datos: " . $e->getMessage());
}

// Carga la interfaz visual (Vista del MVC)
include 'vistas/inicio.view.php';