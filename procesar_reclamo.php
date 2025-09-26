<?php
// Configuración básica
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'gedamogue3004@gmail.com'); // Cambiar por tu correo
define('SMTP_PASS', 'awsm hkuz uwhn edmn'); // Cambiar por tu contraseña de aplicación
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

// Recibir datos del formulario
$data = [
    'nombre' => htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8'),
    'apellidos' => htmlspecialchars($_POST['apellidos'] ?? '', ENT_QUOTES, 'UTF-8'),
    'tipoDocumento' => htmlspecialchars($_POST['tipoDocumento'] ?? '', ENT_QUOTES, 'UTF-8'),
    'numeroDocumento' => htmlspecialchars($_POST['numeroDocumento'] ?? '', ENT_QUOTES, 'UTF-8'),
    'direccion' => htmlspecialchars($_POST['direccion'] ?? '', ENT_QUOTES, 'UTF-8'),
    'telefono' => htmlspecialchars($_POST['telefono'] ?? '', ENT_QUOTES, 'UTF-8'),
    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
    'servicio' => htmlspecialchars($_POST['servicio'] ?? '', ENT_QUOTES, 'UTF-8'),
    'fechaServicio' => htmlspecialchars($_POST['fechaServicio'] ?? '', ENT_QUOTES, 'UTF-8'),
    'numeroContrato' => htmlspecialchars($_POST['numeroContrato'] ?? '', ENT_QUOTES, 'UTF-8'),
    'tipoSolicitud' => htmlspecialchars($_POST['tipoSolicitud'] ?? '', ENT_QUOTES, 'UTF-8'),
    'descripcion' => htmlspecialchars($_POST['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'),
    'pedido' => htmlspecialchars($_POST['pedido'] ?? '', ENT_QUOTES, 'UTF-8'),
    'fechaEnvio' => htmlspecialchars($_POST['fechaEnvio'] ?? '', ENT_QUOTES, 'UTF-8')
];

// Función para generar número de seguimiento mejorado
function generarNumeroSeguimiento($tipoSolicitud) {
    $ahora = new DateTime();
    $año = $ahora->format('Y');
    $mes = $ahora->format('m');
    $dia = $ahora->format('d');
    
    // Prefijo según tipo de solicitud
    $prefijo = ($tipoSolicitud === 'reclamo') ? 'REC' : 'QUE';
    
    // Obtener último número usado o inicializar
    $archivoContador = 'contador_reclamos.txt';
    $ultimoNumero = 0;
    
    if (file_exists($archivoContador)) {
        $ultimoNumero = (int) file_get_contents($archivoContador);
    }
    
    $nuevoNumero = $ultimoNumero + 1;
    file_put_contents($archivoContador, $nuevoNumero);
    
    // Formato: PREFIJO-AÑO-MES-DIA-NUMEROSECUENCIAL
    return $prefijo . '-' . $año . $mes . $dia . '-' . str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
}

try {
    // Generar número de seguimiento
    $numeroSeguimiento = generarNumeroSeguimiento($data['tipoSolicitud']);
    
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
    $mail->Subject = "Nuevo " . ucfirst($data['tipoSolicitud']) . " - Nº " . $numeroSeguimiento . " - Libro de Reclamaciones";
    
    // Plantilla de email para la empresa
    $adminTemplate = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo {$data['tipoSolicitud']} - Gestión QHSEC</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #1a1a1a; padding: 20px; }
        .container { max-width: 650px; margin: auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #454394 0%, #6a9c3f 100%); color: #fff; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .detail-item { margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-left: 4px solid #8cc053; border-radius: 6px; }
        .detail-label { font-weight: bold; color: #454394; }
        .footer { background: #e9ecef; padding: 10px; text-align: center; font-size: 12px; color: #6c757d; }
        .tracking-number { 
            background: #454394; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 6px; 
            font-weight: bold; 
            font-size: 18px; 
            text-align: center;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"><h1>Nuevo {$data['tipoSolicitud']} Recibido</h1></div>
        <div class="content">
            <div class="tracking-number">Número de Seguimiento: {$numeroSeguimiento}</div>
            <div class="detail-item"><span class="detail-label">Fecha:</span> {$currentDate}</div>
            <div class="detail-item"><span class="detail-label">Tipo de solicitud:</span> {$data['tipoSolicitud']}</div>
            <div class="detail-item"><span class="detail-label">Nombre completo:</span> {$data['nombre']} {$data['apellidos']}</div>
            <div class="detail-item"><span class="detail-label">Tipo de documento:</span> {$data['tipoDocumento']}</div>
            <div class="detail-item"><span class="detail-label">Número de documento:</span> {$data['numeroDocumento']}</div>
            <div class="detail-item"><span class="detail-label">Dirección:</span> {$data['direccion']}</div>
            <div class="detail-item"><span class="detail-label">Email:</span> {$data['email']}</div>
            <div class="detail-item"><span class="detail-label">Teléfono:</span> {$data['telefono']}</div>
            <div class="detail-item"><span class="detail-label">Servicio:</span> {$data['servicio']}</div>
            <div class="detail-item"><span class="detail-label">Fecha de servicio:</span> {$data['fechaServicio']}</div>
            <div class="detail-item"><span class="detail-label">Número de contrato:</span> {$data['numeroContrato']}</div>
            <div class="detail-item"><span class="detail-label">Descripción:</span><br>{$data['descripcion']}</div>
            <div class="detail-item"><span class="detail-label">Solución esperada:</span><br>{$data['pedido']}</div>
        </div>
        <div class="footer">© {$currentDate} - Gestión QHSEC</div>
    </div>
</body>
</html>
HTML;

    $mail->msgHTML($adminTemplate);
    $mail->send();

    // ======================
    // EMAIL DE CONFIRMACIÓN AL USUARIO
    // ======================
    $mail->clearAddresses();
    $mail->addAddress($data['email'], $data['nombre'] . ' ' . $data['apellidos']);
    $mail->Subject = "Confirmación de " . ucfirst($data['tipoSolicitud']) . " - Nº " . $numeroSeguimiento . " - " . COMPANY_NAME;

    $confirmationTemplate = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de {$data['tipoSolicitud']} - Gestión QHSEC</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #1a1a1a; padding: 20px; }
        .container { max-width: 650px; margin: auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #454394 0%, #6a9c3f 100%); color: #fff; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background: #e9ecef; padding: 10px; text-align: center; font-size: 12px; color: #6c757d; }
        .tracking-number { 
            background: #454394; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 6px; 
            font-weight: bold; 
            font-size: 18px; 
            text-align: center;
            margin: 15px 0;
        }
        .important-note {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 15px 0;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"><h1>¡Gracias por contactarnos!</h1></div>
        <div class="content">
            <div class="tracking-number">Su número de seguimiento: {$numeroSeguimiento}</div>
            
            <p>Estimado/a <strong>{$data['nombre']} {$data['apellidos']}</strong>,</p>
            <p>Hemos recibido su {$data['tipoSolicitud']} el <strong>{$currentDate}</strong>.</p>
            
            <p><strong>Tipo de solicitud:</strong> {$data['tipoSolicitud']}</p>
            <p><strong>Servicio:</strong> {$data['servicio']}</p>
            <p><strong>Descripción:</strong><br>{$data['descripcion']}</p>
            <p><strong>Solución esperada:</strong><br>{$data['pedido']}</p>
            
            <div class="important-note">
                <p><strong>Importante:</strong> Conserve este número de seguimiento para cualquier consulta sobre su caso.</p>
                <p>Nos pondremos en contacto con usted en un plazo máximo de 48 horas hábiles.</p>
            </div>
        </div>
        <div class="footer">© {$currentDate} - Gestión QHSEC | Tu seguridad y salud en el trabajo es nuestra prioridad</div>
    </div>
</body>
</html>
HTML;

    $mail->msgHTML($confirmationTemplate);
    $mail->send();

    // Respuesta de éxito (incluyendo el número de seguimiento para el frontend)
    http_response_code(200);
    echo $numeroSeguimiento;

} catch (Exception $e) {
    // Respuesta de error
    http_response_code(500);
    echo "Error al enviar el correo: " . $e->getMessage();
}
?>