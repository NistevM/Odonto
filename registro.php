<?php
require_once 'config.php';

if (isset($_POST['registro'])) {
    $nombre     = $_POST['nombre'];
    $apellido   = $_POST['apellido'];
    $email      = $_POST['email'];
    $telefono   = $_POST['telefono'];
    $usuario    = $_POST['usuario'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    try {
        $db = conectarDB();
        $stmt = $db->prepare("INSERT INTO usuarios (nombre, apellido, email, telefono, usuario, contrasena)
                            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellido, $email, $telefono, $usuario, $contrasena]);

        $_SESSION['success'] = "Registro exitoso. Por favor inicia sesión.";
        header('Location: login.php');
        exit();
    } catch (PDOException $e) {
        $error = "Error al registrar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro · Clínica Dental</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --bg: #f8fafc;
        --card: #ffffff;
        --text: #1e293b;
        --muted: #64748b;
        --error: #ef4444;
        --radius: 16px;
        --shadow: 0 10px 25px -5px rgba(0,0,0,.08), 0 8px 10px -6px rgba(0,0,0,.08);
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{
        font-family:'Inter',sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;
    }
    .wrapper{width:100%;max-width:480px;position:relative}
    /* ===== BOTÓN VOLVER ===== */
    .back-home{
        position:absolute;
        top: -40px;                /* bajado 10 px */
        left: 0;
        background: #ffffff;       /* blanco sólido */
        color: var(--primary);
        padding: .65rem 1.1rem;    /* más grande */
        border-radius: 8px;
        font-size: .95rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        box-shadow: 0 6px 12px rgba(0,0,0,.12); /* sombra más visible */
        transition: background .2s, color .2s, transform .2s;
        border: 1px solid rgba(0,0,0,.06);
    }
    .back-home:hover{
        background: var(--primary-dark);
        color: #fff;
        transform: translateY(-2px);
    }
    /* ========================= */
    .card{background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden}
    .header{background:var(--primary);color:#fff;padding:2.5rem 2rem;text-align:center;position:relative}
    .header i{font-size:3rem;margin-bottom:.75rem}
    .header h1{font-size:1.75rem;font-weight:600}
    .header p{font-size:.95rem;opacity:.9;margin-top:.25rem}
    .body{padding:2.5rem 2rem 2rem}
    .error-box{background:#fee2e2;color:var(--error);border-left:4px solid var(--error);
               padding:.75rem 1rem;border-radius:6px;font-size:.9rem;margin-bottom:1.5rem;
               display:flex;align-items:center;gap:.5rem}
    .input-group{position:relative;margin-bottom:1.25rem}
    .input-group label{display:block;font-size:.9rem;font-weight:500;color:var(--text);margin-bottom:.4rem}
    .input-group input{
        width:100%;padding:.8rem 1rem;border:1px solid #d1d5db;border-radius:8px;font-size:1rem;
        transition:border .2s,box-shadow .2s
    }
    .input-group input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.15);outline:none}
    .btn{width:100%;background:var(--primary);color:#fff;border:none;padding:.85rem;font-size:1.05rem;
         font-weight:600;border-radius:8px;cursor:pointer;transition:background .25s}
    .btn:hover{background:var(--primary-dark)}
    .login-link{margin-top:1.5rem;text-align:center;font-size:.9rem;color:var(--muted)}
    .login-link a{color:var(--primary);text-decoration:none;font-weight:500}
    .login-link a:hover{text-decoration:underline}
    .particles{position:absolute;inset:0;overflow:hidden;pointer-events:none}
    .particles span{position:absolute;width:10px;height:10px;background:rgba(255,255,255,.15);
                     border-radius:50%;animation:float 8s infinite}
    .particles span:nth-child(1){top:20%;left:10%;animation-delay:0s}
    .particles span:nth-child(2){top:60%;left:80%;animation-delay:2s}
    .particles span:nth-child(3){top:40%;left:50%;animation-delay:4s}
    .particles span:nth-child(4){top:80%;left:20%;animation-delay:6s}
    @keyframes float{0%{transform:translateY(0) scale(1);opacity:.8}50%{transform:translateY(-40px) scale(1.2);opacity:.4}100%{transform:translateY(0) scale(1);opacity:.8}}
    @media (max-width:480px){.header{padding:2rem 1.5rem 1.5rem}.body{padding:2rem 1.5rem 1.5rem}}
</style>
</head>
<body>
    <div class="wrapper">
        <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Volver al inicio</a>

        <div class="card">
            <div class="header">
                <div class="particles"><span></span><span></span><span></span><span></span></div>
                <i class="fas fa-user-plus"></i>
                <h1>Crear cuenta</h1>
                <p>Forma parte de Sunrise</p>
            </div>

            <div class="body">
                <?php if (isset($error)): ?>
                    <div class="error-box"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" autocomplete="off">
                    <div class="input-group"><label>Nombre</label><input name="nombre" type="text" required placeholder="Tu nombre"></div>
                    <div class="input-group"><label>Apellido</label><input name="apellido" type="text" required placeholder="Tu apellido"></div>
                    <div class="input-group"><label>Email</label><input name="email" type="email" required placeholder="correo@mail.com"></div>
                    <div class="input-group"><label>Teléfono (opcional)</label><input name="telefono" type="tel" placeholder="5551234567"></div>
                    <div class="input-group"><label>Usuario</label><input name="usuario" type="text" required placeholder="tusuario"></div>
                    <div class="input-group"><label>Contraseña</label><input name="contrasena" type="password" required minlength="6" placeholder="Mínimo 6 caracteres"></div>

                    <button type="submit" name="registro" class="btn"><i class="fas fa-check-circle"></i> Registrarme</button>
                </form>

                <div class="login-link">
                    ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>