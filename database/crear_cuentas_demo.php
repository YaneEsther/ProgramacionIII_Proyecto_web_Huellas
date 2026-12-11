<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Este script solo se ejecuta desde la consola.'); }

require dirname(__DIR__) . '/app/bootstrap.php';

$cuentas = [
    ['Admin Demo',  'admin.demo@huellas.test',   'Huellas-Admin26',   'admin'],
    ['Editor Demo', 'editor.demo@huellas.test',  'Huellas-Editor26',  'editor'],
    ['Lector Demo', 'usuario.demo@huellas.test', 'Huellas-Usuario26', 'usuario'],
];

foreach ($cuentas as [$nombre, $correo, $clave, $rol]) {
    $u = Usuario::porEmail($correo);
    if ($u) {
        ejecutar('UPDATE usuarios SET nombre = :n, password_hash = :p, rol = :r, activo = 1, eliminado_en = NULL, eliminado_por = NULL WHERE id = :id',
                 [':n' => $nombre, ':p' => password_hash($clave, PASSWORD_BCRYPT), ':r' => $rol, ':id' => (int)$u['id']]);
        Auditoria::registrar('password', 'usuario', (int)$u['id'], 'Cuenta de demostración restablecida desde la consola', null, null,
                             ['id' => (int)$u['id'], 'nombre' => $nombre, 'rol' => $rol]);
        echo "Actualizada: $correo  ($rol)\n";
    } else {
        $error = Usuario::crear($nombre, $correo, $clave, $rol);
        echo $error === null ? "Creada:      $correo  ($rol)\n" : "No se pudo crear $correo: $error\n";
    }
}
echo "\nListo. Contraseñas: Huellas-Admin26 / Huellas-Editor26 / Huellas-Usuario26\n";
