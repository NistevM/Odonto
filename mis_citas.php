<?php
require_once 'config.php';

if (!estaLogueado()) {
    header('Location: login.php');
    exit();
}

$usuarioActual = obtenerUsuarioActual();
$db = conectarDB();

// Obtener citas del usuario
$stmt = $db->prepare("SELECT c.*, s.nombre as servicio_nombre, s.precio 
                     FROM citas c 
                     JOIN servicios s ON c.servicio_id = s.id 
                     WHERE c.usuario_id = ? 
                     ORDER BY c.fecha DESC, c.hora DESC");
$stmt->execute([$usuarioActual['id']]);
$citas = $stmt->fetchAll();

// Cancelar cita
if (isset($_POST['cancelar'])) {
    $cita_id = $_POST['cita_id'];
    
    $stmt = $db->prepare("UPDATE citas SET estado = 'cancelada' WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$cita_id, $usuarioActual['id']]);
    
    $_SESSION['success'] = "Cita cancelada exitosamente";
    header('Location: mis_citas.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Citas - Clínica Dental</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">
                    <i class="fas fa-tooth"></i>
                    <span>Clínica Dental Sonrisa Perfecta</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="agendar_cita.php">Agendar Cita</a></li>
                    <li><a href="logout.php">Cerrar Sesión</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <h1>Mis Citas</h1>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message"><?= $_SESSION['success'] ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <div class="citas-grid">
                <?php if (empty($citas)): ?>
                    <p>No tienes citas agendadas.</p>
                    <a href="agendar_cita.php" class="btn-primary">Agendar Primera Cita</a>
                <?php else: ?>
                    <?php foreach ($citas as $cita): ?>
                        <div class="cita-card">
                            <div class="cita-header">
                                <h3><?= htmlspecialchars($cita['servicio_nombre']) ?></h3>
                                <span class="estado estado-<?= $cita['estado'] ?>"><?= ucfirst($cita['estado']) ?></span>
                            </div>
                            
                            <div class="cita-details">
                                <p><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($cita['fecha'])) ?></p>
                                <p><i class="fas fa-clock"></i> <?= $cita['hora'] ?></p>
                                <p><i class="fas fa-dollar-sign"></i> $<?= number_format($cita['precio'], 2) ?></p>
                                <?php if ($cita['notas']): ?>
                                    <p><i class="fas fa-sticky-note"></i> <?= htmlspecialchars($cita['notas']) ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($cita['estado'] == 'pendiente' && strtotime($cita['fecha']) >= strtotime(date('Y-m-d'))): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="cita_id" value="<?= $cita['id'] ?>">
                                    <button type="submit" name="cancelar" class="btn-cancel" 
                                            onclick="return confirm('¿Estás seguro de cancelar esta cita?')">
                                        Cancelar Cita
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if ($cita['estado'] === 'pendiente'): ?>
    <form action="pagar_cita.php" method="GET" style="display:inline;">
        <input type="hidden" name="id_cita" value="<?= $cita['id'] ?>">
        <input type="hidden" name="id_servicio" value="<?= $cita['servicio_id'] ?>">
        <input type="hidden" name="precio" value="<?= $cita['precio'] ?>">
        <button type="submit" class="btn-pay">
            <i class="fas fa-credit-card"></i> Pagar cita
        </button>
    </form>
<?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>