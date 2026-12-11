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
    // Recuperación de contraseña ("¿Olvidaste tu contraseña?")
    //   'pantalla' = MODO DEMOSTRACIÓN: el enlace se muestra en la propia página (útil en clase, sin servidor de correo).
    //                 No usar en un sitio real: cualquiera podría restablecer la clave de otra persona.
    //   'archivo'  = guarda el "correo" como texto en app/storage/correos/ (se abre a mano, sirve para probar sin mostrarlo en pantalla)
    //   'mail'     = envía un correo real con mail() de PHP (en XAMPP hay que configurar sendmail/SMTP en php.ini)
    'recuperacion' => [
        'modo'      => 'pantalla',
        'minutos'   => 60,                           // cuánto dura el enlace
        'remitente' => 'no-responder@huellas.test',
    ],
    'zona_horaria' => 'America/Santo_Domingo',   // para date() de PHP
    'utc_offset'   => '-04:00',                  // para NOW() de MySQL (Rep. Dominicana no usa horario de verano)
];
