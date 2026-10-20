<?php
session_start();
require_once 'config/conexion.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $db->prepare($sql);
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($password, $usuario['password_hash'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol'] = $usuario['rol'];
                header("Location: index.php");
                exit;
            } else {
                $error = "<div class='alert alert-danger font-sm p-2 text-center'>Correo o contraseña incorrectos.</div>";
            }
        } catch (PDOException $e) {
            $error = "<div class='alert alert-danger font-sm p-2 text-center'>Error en el sistema.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellas — Iniciar Sesión</title>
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
        .card-login { max-width: 420px; width: 100%; margin: auto; border-radius: 16px; border: 1px solid var(--border); padding: 2.5rem; background: #FFF; box-shadow: 0 4px 20px rgba(43,33,24,0.03); }
        .brand-title { font-family: 'Fraunces', serif; font-weight: 600; color: var(--ink); text-align: center; font-size: 2.2rem; }
        .form-control { border-color: var(--border); padding: 0.65rem 1rem; border-radius: 10px; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 0.25rem rgba(242,117,74,0.15); }
        .btn-custom { background-color: var(--primary); border-color: var(--primary); color: white; padding: 0.65rem; border-radius: 999px; font-weight: 600; }
        .btn-custom:hover { background-color: var(--primary-dark); border-color: var(--primary-dark); color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="card card-login">
        <div class="brand-icon">🐾</div>
        <h1 class="brand-title mb-2">Huellas</h1>
        <p class="text-center text-muted small mb-4">Ingresa tus credenciales administrativas</p>
        
        <?php echo $error; ?>
        
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label font-sm fw-medium">Correo Electrónico</label>
                <input type="email" name="email" class="form-control" placeholder="ejemplo@huellas.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label font-sm fw-medium">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-custom w-100 mb-3">Iniciar Sesión</button>
            <p class="text-center mb-0 small"><span class="text-muted">¿No tienes cuenta?</span> <a href="registro.php" style="color: var(--primary-dark); font-weight: 500; text-decoration:none;">Regístrate</a></p>
            <p class="text-center mt-2 mb-0 small"><a href="index.php" style="color: #A09890; text-decoration:none;">← Volver al inicio</a></p>
        </form>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>