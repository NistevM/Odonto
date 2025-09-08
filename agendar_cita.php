<?php
require_once 'config.php';

if (!estaLogueado()) {
    header('Location: login.php');
    exit();
}

$usuarioActual = obtenerUsuarioActual();
$db = conectarDB();

// Obtener servicios
$servicios = $db->query("SELECT * FROM servicios WHERE activo = true ORDER BY nombre")->fetchAll();

// Procesar formulario
if (isset($_POST['agendar'])) {
    $servicio_id = $_POST['servicio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $notas = $_POST['notas'];
    
    // Validar fecha futura
    $fecha_datetime = new DateTime($fecha . ' ' . $hora);
    $ahora = new DateTime();
    
    if ($fecha_datetime <= $ahora) {
        $error = "La fecha debe ser futura";
    } else {
        // Verificar disponibilidad
        $stmt = $db->prepare("SELECT COUNT(*) FROM citas WHERE fecha = ? AND hora = ?");
        $stmt->execute([$fecha, $hora]);
        if ($stmt->fetchColumn() > 0) {
            $error = "El horario seleccionado no está disponible";
        } else {
            // Obtener duración del servicio
            $stmt = $db->prepare("SELECT duracion_minutos FROM servicios WHERE id = ?");
            $stmt->execute([$servicio_id]);
            $duracion = $stmt->fetchColumn();
            
            // Insertar cita
            $stmt = $db->prepare("INSERT INTO citas (usuario_id, servicio_id, fecha, hora, duracion_minutos, notas) 
                                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$usuarioActual['id'], $servicio_id, $fecha, $hora, $duracion, $notas]);
            
            $_SESSION['success'] = "Cita agendada exitosamente";
            header('Location: mis_citas.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita - Clínica Dental</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">
                    <i class="fas fa-tooth"></i>
                    <span>Clínica Dental Sunrise</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="mis_citas.php">Mis Citas</a></li>
                    <li><a href="logout.php">Cerrar Sesión</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <h1>Agendar Nueva Cita</h1>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" class="cita-form">
                <div class="form-group">
                    <label>Servicio</label>
                    <select name="servicio" required>
                        <option value="">Selecciona un servicio</option>
                        <?php foreach ($servicios as $servicio): ?>
                            <option value="<?= $servicio['id'] ?>">
                                <?= htmlspecialchars($servicio['nombre']) ?> - $<?= number_format($servicio['precio'], 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" name="fecha" required min="<?= date('Y-m-d') ?>">
                </div>
                
                <div class="form-group">
                    <label>Hora</label>
                    <select name="hora" required>
                        <option value="">Selecciona una hora</option>
                        <?php
                        $horas = ['08:00', '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
                        foreach ($horas as $hora):
                        ?>
                            <option value="<?= $hora ?>"><?= $hora ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Notas adicionales (opcional)</label>
                    <textarea name="notas" rows="4" placeholder="¿Algo que debamos saber?"></textarea>
                </div>
                
                <button type="submit" name="agendar" class="btn-primary">Agendar Cita</button>
            </form>
        </div>
    </main>
</body>
</html>