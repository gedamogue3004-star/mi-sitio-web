<?php
// Configuración básica
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'gedamogue3004@gmail.com'); // Cambiar por tu correo
define('SMTP_PASS', 'huic aole pvhl ckcf'); // Cambiar por tu contraseña de aplicación
define('ADMIN_EMAIL', 'gedamogue3004@gmail.com'); // Cambiar por el correo de la empresa
define('COMPANY_NAME', 'Gestión QHSEC');

// Incluir PHPMailer
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configurar zona horaria
date_default_timezone_set('America/Lima');
$currentDate = date('d/m/Y H:i:s');

// Directorio para archivos subidos
$uploadDir = __DIR__ . '/uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Procesar archivos subidos
$cvPath = '';
$cartaPath = '';

if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
    $cvName = basename($_FILES['cv']['name']);
    $cvPath = $uploadDir . uniqid() . '_' . $cvName;
    move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);
}

if (isset($_FILES['carta']) && $_FILES['carta']['error'] === UPLOAD_ERR_OK) {
    $cartaName = basename($_FILES['carta']['name']);
    $cartaPath = $uploadDir . uniqid() . '_' . $cartaName;
    move_uploaded_file($_FILES['carta']['tmp_name'], $cartaPath);
}

// Recibir datos del formulario
$data = [
    'nombre' => htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8'),
    'apellidos' => htmlspecialchars($_POST['apellidos'] ?? '', ENT_QUOTES, 'UTF-8'),
    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
    'telefono' => htmlspecialchars($_POST['telefono'] ?? '', ENT_QUOTES, 'UTF-8'),
    'puesto' => htmlspecialchars($_POST['puesto'] ?? '', ENT_QUOTES, 'UTF-8'),
    'experiencia' => htmlspecialchars($_POST['experiencia'] ?? '', ENT_QUOTES, 'UTF-8'),
    'educacion' => htmlspecialchars($_POST['educacion'] ?? '', ENT_QUOTES, 'UTF-8'),
    'mensaje' => htmlspecialchars($_POST['mensaje'] ?? '', ENT_QUOTES, 'UTF-8')
];

try {
    // Configurar PHPMailer
    $mail = new PHPMailer(true);
    
    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';
    
    // ======================
    // EMAIL PARA LA EMPRESA
    // ======================
    $mail->setFrom(SMTP_USER, COMPANY_NAME);
    $mail->addAddress(ADMIN_EMAIL);
    $mail->Subject = "Nueva Postulación - " . COMPANY_NAME;
    
    // Adjuntar archivos
    if (!empty($cvPath)) {
        $mail->addAttachment($cvPath, 'CV_' . $data['nombre'] . '_' . $data['apellidos'] . '.pdf');
    }
    
    if (!empty($cartaPath)) {
        $mail->addAttachment($cartaPath, 'Carta_Presentacion_' . $data['nombre'] . '_' . $data['apellidos'] . '.pdf');
    }
    
    // Plantilla de email para la empresa
    $adminTemplate = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Postulación - Gestión QHSEC</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #1a1a1a; padding: 20px; }
        .container { max-width: 650px; margin: auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #454394 0%, #6a9c3f 100%); color: #fff; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .detail-item { margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-left: 4px solid #8cc053; border-radius: 6px; }
        .detail-label { font-weight: bold; color: #454394; }
        .footer { background: #e9ecef; padding: 10px; text-align: center; font-size: 12px; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"><h1>Nueva Postulación Recibida</h1></div>
        <div class="content">
            <div class="detail-item"><span class="detail-label">Fecha:</span> {$currentDate}</div>
            <div class="detail-item"><span class="detail-label">Nombre completo:</span> {$data['nombre']} {$data['apellidos']}</div>
            <div class="detail-item"><span class="detail-label">Email:</span> {$data['email']}</div>
            <div class="detail-item"><span class="detail-label">Teléfono:</span> {$data['telefono']}</div>
            <div class="detail-item"><span class="detail-label">Puesto de interés:</span> {$data['puesto']}</div>
            <div class="detail-item"><span class="detail-label">Años de experiencia:</span> {$data['experiencia']}</div>
            <div class="detail-item"><span class="detail-label">Nivel educativo:</span> {$data['educacion']}</div>
            <div class="detail-item"><span class="detail-label">Mensaje:</span><br>{$data['mensaje']}</div>
        </div>
        <div class="footer">© {$currentDate} - Gestión QHSEC</div>
    </div>
</body>
</html>
HTML;

    $mail->msgHTML($adminTemplate);
    $mail->send();

    // Limpiar adjuntos para el siguiente correo
    $mail->clearAttachments();
    
    // ======================
    // EMAIL DE CONFIRMACIÓN AL POSTULANTE
    // ======================
    $mail->clearAddresses();
    $mail->addAddress($data['email'], $data['nombre'] . ' ' . $data['apellidos']);
    $mail->Subject = "Confirmación de Postulación - " . COMPANY_NAME;

    $confirmationTemplate = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Postulación - Gestión QHSEC</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #1a1a1a; padding: 20px; }
        .container { max-width: 650px; margin: auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #454394 0%, #6a9c3f 100%); color: #fff; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background: #e9ecef; padding: 10px; text-align: center; font-size: 12px; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"><h1>¡Gracias por postularte!</h1></div>
        <div class="content">
            <p>Estimado/a <strong>{$data['nombre']} {$data['apellidos']}</strong>,</p>
            <p>Hemos recibido tu postulación el <strong>{$currentDate}</strong>.</p>
            <p><strong>Puesto de interés:</strong> {$data['puesto']}</p>
            <p>Revisaremos tu perfil cuidadosamente y nos contactaremos contigo si hay coincidencia con nuestras necesidades actuales.</p>
            <p>El proceso de selección puede tomar hasta 1 semana. Agradecemos tu paciencia.</p>
        </div>
        <div class="footer">© {$currentDate} - Gestión QHSEC | Tu seguridad y salud en el trabajo es nuestra prioridad</div>
    </div>
</body>
</html>
HTML;

    $mail->msgHTML($confirmationTemplate);
    $mail->send();

    // Limpiar archivos temporales
    if (!empty($cvPath) && file_exists($cvPath)) {
        unlink($cvPath);
    }
    
    if (!empty($cartaPath) && file_exists($cartaPath)) {
        unlink($cartaPath);
    }

    // Respuesta de éxito
    http_response_code(200);
    echo "OK";

} catch (Exception $e) {
    // Limpiar archivos temporales en caso de error
    if (!empty($cvPath) && file_exists($cvPath)) {
        unlink($cvPath);
    }
    
    if (!empty($cartaPath) && file_exists($cartaPath)) {
        unlink($cartaPath);
    }
    
    // Respuesta de error
    http_response_code(500);
    echo "Error al enviar el correo: " . $e->getMessage();
}
?>