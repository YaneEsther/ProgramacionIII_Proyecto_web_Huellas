<?php
/**
 * Configuración de la base de datos para XAMPP (MariaDB / MySQL).
 * Con XAMPP recién instalado normalmente NO hace falta cambiar nada:
 * el usuario es "root" y la contraseña está vacía.
 * (Esta carpeta está protegida por app/.htaccess: no se puede abrir desde el navegador.)
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'nombre'  => 'huellas',
        'usuario' => 'root',
        'clave'   => '',
        'charset' => 'utf8mb4',
    ],
    'zona_horaria' => 'America/Santo_Domingo',   // para date() de PHP
    'utc_offset'   => '-04:00',                  // para NOW() de MySQL (Rep. Dominicana no usa horario de verano)
];
