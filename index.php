<?php
require_once 'config.php';
$usuarioActual = obtenerUsuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica Dental Sunrise</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <i class="fas fa-tooth"></i>
                    <span>Clínica Dental Sunrise</span>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="#inicio" class="nav-link">Inicio</a></li>
                    <li><a href="#quienes-somos" class="nav-link">Quiénes Somos</a></li>
                    <li><a href="#servicios" class="nav-link">Servicios</a></li>
                    <li><a href="#contacto" class="nav-link">Contacto</a></li>
                    <?php if (estaLogueado()): ?>
                        <li><a href="agendar_cita.php" class="nav-link">Agendar Cita</a></li>
                        <li><a href="mis_citas.php" class="nav-link">Mis Citas</a></li>
                        <li><a href="logout.php" class="nav-link">Cerrar Sesión</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn-login">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="hero-content">
            <h1>Tu Sonrisa es Nuestra Prioridad</h1>
            <p>Cuidamos de tu salud dental con tecnología de vanguardia y un equipo profesional</p>
            <?php if (estaLogueado()): ?>
                <a href="agendar_cita.php" class="btn-primary">Agendar Cita</a>
            <?php else: ?>
                <a href="login.php" class="btn-primary">Inicia Sesión para Agendar</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Quiénes Somos -->
    <section id="quienes-somos" class="section">
        <div class="container">
            <h2>Quiénes Somos</h2>
            <div class="grid-2">
                <div>
                    <h3>Nuestra Historia</h3>
                    <p>Con más de 15 años de experiencia, la Clínica Dental Sunrise se ha consolidado como un referente en odontología moderna. Nuestro compromiso es brindar tratamientos de alta calidad con tecnología de punta.</p>
                    
                    <h3>Nuestros Valores</h3>
                    <ul>
                        <li>Excelencia en el servicio</li>
                        <li>Atención personalizada</li>
                        <li>Tecnología avanzada</li>
                        <li>Compromiso con la salud bucal</li>
                    </ul>
                </div>
                <div>
                    <img src="https://st2.depositphotos.com/1499736/6786/i/450/depositphotos_67866333-stock-photo-female-patient-receiving-dental-care.jpg" alt="Consultorio" class="responsive-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios -->
    <section id="servicios" class="section bg-light">
        <div class="container">
            <h2>Servicios que Ofrecemos</h2>
            <div class="grid-3">
                <?php
                $db = conectarDB();
                $servicios = $db->query("SELECT * FROM servicios WHERE activo = true ORDER BY nombre")->fetchAll();
                foreach ($servicios as $servicio):
                ?>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tooth"></i>
                    </div>
                    <h3><?= htmlspecialchars($servicio['nombre']) ?></h3>
                    <p><?= htmlspecialchars($servicio['descripcion']) ?></p>
                    <div class="service-price">$<?= number_format($servicio['precio'], 2) ?></div>
                    <div class="service-duration"><?= $servicio['duracion_minutos'] ?> min</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="section">
        <div class="container">
            <h2>Contacto</h2>
            <div class="grid-2">
                <div>
                    <h3>Información de Contacto</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Av. Principal 123, Villavicencio</p>
                    <p><i class="fas fa-phone"></i> (+57) 321 431 1510</p>
                    <p><i class="fas fa-envelope"></i> info@clinicasonrisa.com</p>
                    <p><i class="fas fa-clock"></i> Lunes - Viernes: 8:00 - 18:00</p>
                    <p><i class="fas fa-clock"></i> Sábados: 9:00 - 14:00</p>
                </div>
                <div>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.991441551631!2d2.292292615674397!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e29641f45e9%3A0x10b2f6364c96060!2sTorre%20Eiffel!5e0!3m2!1ses!2ses!4v1635789468345!5m2!1ses!2ses" 
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Clínica Dental Sonrisa Perfecta. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>