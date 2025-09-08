<?php
require_once 'config.php';

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $db = conectarDB();
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE (usuario = ? OR email = ?) AND activo = true");
    $stmt->execute([$usuario, $usuario]);
    $user = $stmt->fetch();

    if ($user && password_verify($contrasena, $user['contrasena'])) {
        $_SESSION['usuario_id'] = $user['id'];
        header('Location: index.php');
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión · Clínica Dental Sunrise</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #f59e0b;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --error: #ef4444;
            --radius: 16px;
            --shadow: 0 10px 25px -5px rgba(0,0,0,.08), 0 8px 10px -6px rgba(0,0,0,.08);
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            position: relative;
        }
        /* BOTÓN VOLVER */
        .back-home {
            position: absolute;
            top: -50px;
            left: 0;
            background: rgba(255,255,255,.9);
            color: var(--primary);
            padding: .55rem 1rem;
            border-radius: 8px;
            font-size: .9rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            box-shadow: 0 4px 6px rgba(0,0,0,.06);
            transition: background .2s, color .2s;
        }
        .back-home:hover {
            background: #fff;
            color: var(--primary-dark);
        }
        .login-card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .login-header {
            background: var(--primary);
            color: #fff;
            padding: 3rem 2rem 2rem;
            text-align: center;
            position: relative;
        }
        .login-header i {
            font-size: 3.5rem;
            margin-bottom: .75rem;
        }
        .login-header h1 {
            font-size: 1.75rem;
            font-weight: 600;
        }
        .login-header p {
            font-size: .95rem;
            opacity: .9;
            margin-top: .25rem;
        }
        .form-wrapper {
            padding: 2.5rem 2rem 2rem;
        }
        .error-box {
            background: #fee2e2;
            color: var(--error);
            border-left: 4px solid var(--error);
            padding: .75rem 1rem;
            border-radius: 6px;
            font-size: .9rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .input-group label {
            display: block;
            font-size: .9rem;
            font-weight: 500;
            color: var(--text);
            margin-bottom: .5rem;
        }
        .input-group input {
            width: 100%;
            padding: .85rem 2.8rem .85rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            transition: border .2s, box-shadow .2s;
        }
        .input-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
            outline: none;
        }
        .input-group i {
            position: absolute;
            right: 1rem;
            top: 2.6rem;
            color: var(--muted);
            font-size: 1.1rem;
        }
        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: .9rem;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background .25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
        }
        .btn-submit:hover {
            background: var(--primary-dark);
        }
        .extras {
            margin-top: 1.5rem;
            text-align: center;
            font-size: .9rem;
        }
        .extras a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        .extras a:hover {
            text-decoration: underline;
        }
        .registro {
            margin-top: 1rem;
            color: var(--muted);
        }
        .particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .particles span {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255,255,255,.15);
            border-radius: 50%;
            animation: float 8s infinite;
        }
        .particles span:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .particles span:nth-child(2) { top: 60%; left: 80%; animation-delay: 2s; }
        .particles span:nth-child(3) { top: 40%; left: 50%; animation-delay: 4s; }
        .particles span:nth-child(4) { top: 80%; left: 20%; animation-delay: 6s; }
        @keyframes float {
            0%   { transform: translateY(0) scale(1); opacity: .8; }
            50%  { transform: translateY(-40px) scale(1.2); opacity: .4; }
            100% { transform: translateY(0) scale(1); opacity: .8; }
        }
        @media (max-width: 480px) {
            .back-home { font-size: .8rem; padding: .45rem .8rem; }
            .login-header { padding: 2rem 1.5rem 1.5rem; }
            .form-wrapper { padding: 2rem 1.5rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <a href="index.php" class="back-home">
            <i class="fas fa-arrow-left"></i> Volver al inicio
        </a>

        <div class="login-card">
            <div class="login-header">
                <div class="particles">
                    <span></span><span></span><span></span><span></span>
                </div>
                <i class="fas fa-tooth"></i>
                <h1>Bienvenido de nuevo</h1>
                <p>Clínica Dental Sunrise</p>
            </div>

            <div class="form-wrapper">
                <?php if (isset($error)): ?>
                    <div class="error-box">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" autocomplete="off">
                    <div class="input-group">
                        <label for="usuario">Usuario o email</label>
                        <input id="usuario" name="usuario" type="text" required autofocus
                               placeholder="tusuario / tucorreo@mail.com">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="input-group">
                        <label for="contrasena">Contraseña</label>
                        <input id="contrasena" name="contrasena" type="password" required
                               placeholder="Escribe tu contraseña">
                        <i class="fas fa-lock"></i>
                    </div>

                    <button type="submit" name="login" class="btn-submit">
                        <i class="fas fa-sign-in-alt"></i>
                        Entrar
                    </button>
                </form>

                <div class="extras">
                    <a href="recuperar_contrasena.php">¿Olvidaste tu contraseña?</a>
                    <div class="registro">
                        ¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>