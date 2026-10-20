<?php
require_once 'config/conexion.php';
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($nombre) && !empty($email) && !empty($password)) {
        try {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:nombre, :email, :password_hash, 'editor')";
            $stmt = $db->prepare($sql);
            $stmt->execute([':nombre' => $nombre, ':email' => $email, ':password_hash' => $password_hash]);
            $mensaje = "<div class='alert alert-success font-sm p-2 text-center'>¡Registro exitoso! Ya puedes <a href='login.php'>iniciar sesión</a>.</div>";
        } catch (PDOException $e) {
            $mensaje = "<div class='alert alert-danger font-sm p-2 text-center'>El correo electrónico ya está registrado.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellas — Registro de Cuentas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #FBF3E6;
            --ink: #2E2A24;
            --primary: #F2754A;
            --primary-dark: #D9603A;
            --border: #E8DCC8;
        }
        body {
            background: linear-gradient(160deg, #FBE2C4 0%, var(--bg) 55%);
            color: var(--ink); font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center;
        }
        .brand-icon {
            width: 44px; height: 44px; border-radius: 50%;
            background-color: var(--primary); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin: 0 auto 0.75rem;
        }
        .card-registro { max-width: 460px; width: 100%; margin: auto; border-radius: 16px; border: 1px solid var(--border); padding: 2.5rem; background: #FFF; box-shadow: 0 4px 20px rgba(43,33,24,0.03); }
        .brand-title { font-family: 'Fraunces', serif; font-weight: 600; color: var(--ink); text-align: center; font-size: 2.2rem; }
        .form-control { border-color: var(--border); padding: 0.65rem 1rem; border-radius: 10px; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 0.25rem rgba(242,117,74,0.15); }
        .btn-custom { background-color: var(--primary); border-color: var(--primary); color: white; padding: 0.65rem; border-radius: 999px; font-weight: 600; }
        .btn-custom:hover { background-color: var(--primary-dark); border-color: var(--primary-dark); color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="card card-registro">
        <div class="brand-icon">🐾</div>
        <h1 class="brand-title mb-2">Huellas</h1>
        <p class="text-center text-muted small mb-4">Crea una cuenta para publicar mascotas</p>
        
        <?php echo $mensaje; ?>
        
        <form id="formRegistro" action="registro.php" method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label font-sm fw-medium">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Tu nombre" required>
                <div class="invalid-feedback">Por favor, ingresa tu nombre completo.</div>
            </div>
            <div class="mb-3">
                <label class="form-label font-sm fw-medium">Correo Electrónico</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="correo@ejemplo.com" required>
                <div class="invalid-feedback">Por favor, introduce un correo electrónico válido.</div>
            </div>
            <div class="mb-4">
                <label class="form-label font-sm fw-medium">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
                <div class="invalid-feedback">La contraseña debe poseer al menos 6 caracteres.</div>
            </div>
            <button type="submit" class="btn btn-custom w-100 mb-3">Registrarse</button>
            <p class="text-center mb-0 small"><span class="text-muted">¿Ya eres miembro?</span> <a href="login.php" style="color: var(--primary-dark); font-weight: 500; text-decoration:none;">Inicia sesión</a></p>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('formRegistro').addEventListener('submit', function(e) {
    let valido = true;
    const nombre = document.getElementById('nombre');
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    if (nombre.value.trim() === "") { nombre.classList.add('is-invalid'); valido = false; } else { nombre.classList.remove('is-invalid'); }
    if (!email.value.includes('@') || email.value.trim() === "") { email.classList.add('is-invalid'); valido = false; } else { email.classList.remove('is-invalid'); }
    if (password.value.length < 6) { password.classList.add('is-invalid'); valido = false; } else { password.classList.remove('is-invalid'); }

    if (!valido) e.preventDefault();
});
</script>
</body>
</html>