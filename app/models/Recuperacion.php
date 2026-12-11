<?php
/**
 * Recuperación de contraseña con enlace de un solo uso.
 *  1) El usuario escribe su correo  ->  crear()  genera un token aleatorio y lo envía (o lo muestra, según config).
 *  2) Abre el enlace                ->  validar() comprueba que exista, no haya caducado y no se haya usado.
 *  3) Escribe la clave nueva        ->  usar()    cambia la contraseña y gasta el token.
 * En la base solo se guarda el HASH del token (sha256): si alguien viera la tabla, no podría usar los enlaces.
 */
class Recuperacion
{
    private static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Entrada: correo. Salida: ['ok' => bool, 'enlace' => ?string (solo en modo pantalla), 'mensaje' => texto para el usuario].
     * La respuesta es la misma exista o no el correo (salvo el enlace en modo demostración).
     */
    public static function crear(string $correo): array
    {
        $generico = 'Si ese correo está registrado, enviamos un enlace para crear una contraseña nueva. Revisa tu bandeja.';
        // Freno: máximo 5 solicitudes por IP cada 15 minutos
        if (Auditoria::eventosRecientes('recuperar', 15) >= 5) {
            return ['ok' => false, 'enlace' => null, 'mensaje' => 'Hiciste demasiados intentos. Espera unos minutos e inténtalo otra vez.'];
        }
        $u = filter_var($correo, FILTER_VALIDATE_EMAIL) ? Usuario::porEmail($correo) : null;
        if (!$u || !(int)$u['activo'] || $u['eliminado_en'] !== null) {
            Auditoria::registrar('recuperar', 'sesion', null, 'Pidió recuperar la contraseña de un correo no disponible: ' . mb_substr($correo, 0, 100));
            return ['ok' => true, 'enlace' => null, 'mensaje' => $generico];
        }

        $cfg   = config()['recuperacion'];
        $token = bin2hex(random_bytes(32));
        $min   = max(5, (int)$cfg['minutos']);
        // Un solo enlace vigente por persona: los anteriores se invalidan
        ejecutar('UPDATE password_resets SET usado_en = NOW() WHERE usuario_id = :u AND usado_en IS NULL', [':u' => (int)$u['id']]);
        ejecutar('INSERT INTO password_resets (usuario_id, token_hash, expira_en, ip) VALUES (:u, :h, DATE_ADD(NOW(), INTERVAL :m MINUTE), :ip)',
                 [':u' => (int)$u['id'], ':h' => self::hash($token), ':m' => $min, ':ip' => ip_cliente()]);
        Auditoria::registrar('recuperar', 'sesion', (int)$u['id'], 'Pidió un enlace para recuperar su contraseña', null, null, $u);

        $enlace = self::urlAbsoluta('restablecer.php?token=' . $token);
        $texto  = "Hola {$u['nombre']},\n\nPara crear una contraseña nueva en Huellas abre este enlace (vale $min minutos y solo se puede usar una vez):\n\n$enlace\n\n"
                . "Si no lo pediste tú, ignora este mensaje: tu contraseña no cambia.\n";

        switch ($cfg['modo']) {
            case 'mail':
                @mail($u['email'], 'Recupera tu contraseña de Huellas', $texto, "From: {$cfg['remitente']}\r\nContent-Type: text/plain; charset=UTF-8");
                break;
            case 'archivo':
                $dir = BASE_PATH . '/app/storage/correos';
                if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
                @file_put_contents($dir . '/' . date('Ymd-His') . '-' . (int)$u['id'] . '.txt', "Para: {$u['email']}\n\n$texto");
                break;
        }
        return ['ok' => true, 'enlace' => $cfg['modo'] === 'pantalla' ? $enlace : null, 'mensaje' => $generico];
    }

    /** Salida: fila del token (con el usuario) si todavía sirve; null si no existe, caducó o ya se usó. */
    public static function validar(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) { return null; }
        return consulta_una('SELECT r.id, r.usuario_id, u.nombre, u.email, u.rol
                             FROM password_resets r JOIN usuarios u ON u.id = r.usuario_id
                             WHERE r.token_hash = :h AND r.usado_en IS NULL AND r.expira_en > NOW()
                               AND u.activo = 1 AND u.eliminado_en IS NULL', [':h' => self::hash($token)]);
    }

    /** Cambia la contraseña con un token válido y lo gasta. Salida: null si ok o texto de error. */
    public static function usar(string $token, string $nueva): ?string
    {
        if (strlen($nueva) < 8) { return 'La contraseña debe tener al menos 8 caracteres.'; }
        $fila = self::validar($token);
        if (!$fila) { return 'Este enlace no es válido o ya caducó. Pide uno nuevo.'; }
        $db = db();
        $db->beginTransaction();
        try {
            ejecutar('UPDATE usuarios SET password_hash = :p WHERE id = :id', [':p' => password_hash($nueva, PASSWORD_BCRYPT), ':id' => (int)$fila['usuario_id']]);
            ejecutar('UPDATE password_resets SET usado_en = NOW() WHERE usuario_id = :u AND usado_en IS NULL', [':u' => (int)$fila['usuario_id']]);
            Auditoria::registrar('password', 'usuario', (int)$fila['usuario_id'], 'Creó una contraseña nueva con el enlace de recuperación', null, null,
                                 ['id' => $fila['usuario_id'], 'nombre' => $fila['nombre'], 'rol' => $fila['rol']]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        return null;
    }

    /** Arma una URL completa (http://localhost/huellas/...) a partir de la ruta relativa. */
    private static function urlAbsoluta(string $ruta): string
    {
        $esquema = !empty($_SERVER['HTTPS']) ? 'https' : 'http';
        $host    = preg_replace('/[^A-Za-z0-9.:\-]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
        return $esquema . '://' . $host . url($ruta);
    }
}
