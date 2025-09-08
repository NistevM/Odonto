<?php
require_once 'config.php';
$usuarioActual = obtenerUsuarioActual();

if (!estaLogueado()) {
    header('Location: login.php');
    exit();
}

$error   = '';
$exito   = '';
$cita    = null;

$idCita = (int)($_GET['id_cita'] ?? 0);
if ($idCita <= 0) {
    header('Location: mis_citas.php');
    exit();
}

$db = conectarDB();
$stmt = $db->prepare("
    SELECT c.id, c.fecha, c.hora, c.estado, s.nombre AS servicio_nombre, s.precio, s.id AS servicio_id
    FROM citas c
    JOIN servicios s ON s.id = c.servicio_id
    WHERE c.id = ? AND c.usuario_id = ?
");
$stmt->execute([$idCita, $_SESSION['usuario_id']]);
$cita = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cita || $cita['estado'] !== 'pendiente') {
    header('Location: mis_citas.php');
    exit();
}

// ====  PROCESAMOS EL FORM  ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPaciente   = $_SESSION['usuario_id'];
    $idServicio   = $cita['servicio_id'];
    $cantidad     = 1;
    $precioUnit   = (float)$cita['precio'];

    $tarjetaNumero = preg_replace('/\s+/', '', $_POST['tarjeta_numero'] ?? '');
    $tarjetaNombre = trim($_POST['tarjeta_nombre'] ?? '');
    $tarjetaExp    = trim($_POST['tarjeta_exp'] ?? '');
    $tarjetaCvv    = trim($_POST['tarjeta_cvv'] ?? '');
    $tarjetaTipo   = trim($_POST['tarjeta_tipo'] ?? '');
    $tarjetaDebito = trim($_POST['tarjeta_debito'] ?? '');

    if (strlen($tarjetaNumero) < 13 || strlen($tarjetaCvv) < 3 || $tarjetaExp === '' || $tarjetaTipo === '' || $tarjetaDebito === '') {
        $error = "Completa todos los campos de la tarjeta con valores válidos.";
    } else {
        try {
            $stmt = $db->prepare("CALL registrar_pedido(?, ?, ?, ?)");
            $stmt->execute([$idPaciente, $idServicio, $cantidad, $precioUnit]);
            $idPedido = $db->lastInsertId();

            $stmt2 = $db->prepare("INSERT INTO pagos_ejemplo (id_pedido, tarjeta_numero, tarjeta_nombre, tarjeta_exp, tarjeta_cvv, tarjeta_tipo, tarjeta_debito) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt2->execute([$idPedido, $tarjetaNumero, $tarjetaNombre, $tarjetaExp, $tarjetaCvv, $tarjetaTipo, $tarjetaDebito]);

            $exito = "Pedido y pago registrados con éxito.";
        } catch (PDOException $e) {
            $error = "Error al registrar: " . $e->getMessage();
        }
    }

    if ($exito) {
        header('Location: mis_citas.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagar cita · Clínica Dental</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/pagar_cita.css">
</head>
<body>
    <div class="wrapper">
        <a href="mis_citas.php" class="back-home"><i class="fas fa-arrow-left"></i> Mis citas</a>

        <div class="card">
            <div class="header">
                <i class="fas fa-credit-card"></i>
                <h1>Pagar cita</h1>
                <p>Confirma el pago de tu cita agendada</p>
            </div>

            <div class="body">
                <?php if ($error): ?>
                    <div class="error-box"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($exito): ?>
                    <div class="success-box"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($exito) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="input-group">
                        <label>Servicio</label>
                        <input type="text" value="<?= htmlspecialchars($cita['servicio_nombre']) ?>" readonly>
                    </div>

                    <div class="input-group">
                        <label>Fecha</label>
                        <input type="text" value="<?= date('d/m/Y', strtotime($cita['fecha'])) ?>" readonly>
                    </div>

                    <div class="input-group">
                        <label>Hora</label>
                        <input type="text" value="<?= date('H:i', strtotime($cita['hora'])) ?>" readonly>
                    </div>

                    <div class="input-group">
                        <label>Precio unitario ($)</label>
                        <input type="text" value="$<?= number_format($cita['precio'], 2) ?>" readonly>
                    </div>

                    <hr class="separator">
                    <p class="help-text">Datos de tarjeta (ejemplo)</p>

                    <div class="input-group">
                        <label for="tarjeta_tipo">Tipo de tarjeta</label>
                        <select id="tarjeta_tipo" name="tarjeta_tipo" required>
                            <option value="">Selecciona tipo</option>
                            <option value="Visa">Visa</option>
                            <option value="MasterCard">MasterCard</option>
                            <option value="AmericanExpress">American Express</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="tarjeta_debito">¿Es débito?</label>
                        <select id="tarjeta_debito" name="tarjeta_debito" required>
                            <option value="">Selecciona</option>
                            <option value="Crédito">Crédito</option>
                            <option value="Débito">Débito</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="tarjeta_numero">Número de tarjeta</label>
                        <input id="tarjeta_numero" name="tarjeta_numero" type="text" inputmode="numeric" maxlength="19" required placeholder="Ej: 4242424242424242">
                    </div>

                    <div class="input-group">
                        <label for="tarjeta_nombre">Nombre en la tarjeta</label>
                        <input id="tarjeta_nombre" name="tarjeta_nombre" type="text" required placeholder="Ej: Juan Pérez">
                    </div>

                    <div class="input-group">
                        <label for="tarjeta_exp">Fecha de expiración (MM/AA)</label>
                        <input id="tarjeta_exp" name="tarjeta_exp" type="text" pattern="\d{2}/\d{2}" maxlength="5" required placeholder="MM/AA" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\d{2})(\d)/, '$1/$2').slice(0,5);">
                    </div>

                    <div class="input-group">
                        <label for="tarjeta_cvv">CVV</label>
                        <input id="tarjeta_cvv" name="tarjeta_cvv" type="text" inputmode="numeric" maxlength="4" required placeholder="Ej: 123">
                    </div>

                    <button type="submit" name="pagar" class="btn">
                        <i class="fas fa-check-circle"></i> Confirmar pago
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>