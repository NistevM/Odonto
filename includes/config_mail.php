<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

function enviarCodigo($email, $codigo) {
    $mail = new PHPMailer(true);

    try {
        // ----------  Servidor GMAIL ----------
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';            // ← cambiado
        $mail->SMTPAuth   = true;
        $mail->Username   = 'eren.titan3@gmail.com';        // ← tu correo real
        $mail->Password   = 'btnx edel ewki cicq';  // ← la de 16 dígitos (sin espacios)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // ---------- Destinatario ----------
        $mail->setFrom('tucorreo@gmail.com', 'Clinica Dental Sunrise');
        $mail->addAddress($email);

        // ---------- Contenido ----------
        $mail->isHTML(true);
        $mail->Subject = 'Codigo de recuperacion';
        $mail->Body    = 'Tu codigo de recuperacion es: <b>' . $codigo . '</b><br>Expira en 15 minutos.';
        $mail->AltBody = 'Tu codigo de recuperación es: ' . $codigo . ' (expira en 15 minutos).';

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log(date('[Y-m-d H:i:s] ') . "Error al enviar: {$mail->ErrorInfo}\n", 3, __DIR__ . '/../mail_error.log');
        return false;
    }
}
?>