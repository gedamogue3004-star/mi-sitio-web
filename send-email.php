<?php
ob_start();
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Set Content-Type to HTML for modal response
header('Content-Type: text/html; charset=UTF-8');

// ======================
// CONFIGURACIÓN BÁSICA
// ======================
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'gedamogue3004@gmail.com');
define('SMTP_PASS', 'uifb vecp hjzk ihru');
define('ADMIN_EMAIL', 'gedamogue3004@gmail.com');
define('COMPANY_NAME', 'Gestión QHSEC');

// Campos requeridos
$required = [
    'name' => 'Nombre completo',
    'phone' => 'Teléfono',
    'email' => 'Correo electrónico',
    'service_description' => 'Descripción del servicio que necesitas'
];

// Validación de campos requeridos
$errors = [];
foreach ($required as $field => $name) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        $errors[] = "El campo $name es obligatorio.";
    }
}

// Validación de email
if (isset($_POST['email']) && !empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "El correo electrónico no es válido.";
}

if (!empty($errors)) {
    $modalContent = implode('<br>', $errors);
    echo getModalHTML(false, $modalContent, isset($_POST['source_page']) ? $_POST['source_page'] : 'no_especificado');
    exit;
}

// Sanitización de datos
$data = [
    'ruc' => htmlspecialchars(isset($_POST['ruc']) ? trim($_POST['ruc']) : '', ENT_QUOTES, 'UTF-8'),
    'company' => htmlspecialchars(isset($_POST['company']) ? trim($_POST['company']) : '', ENT_QUOTES, 'UTF-8'),
    'name' => htmlspecialchars(isset($_POST['name']) ? trim($_POST['name']) : '', ENT_QUOTES, 'UTF-8'),
    'phone' => htmlspecialchars(isset($_POST['phone']) ? trim($_POST['phone']) : '', ENT_QUOTES, 'UTF-8'),
    'email' => filter_var(isset($_POST['email']) ? trim($_POST['email']) : '', FILTER_SANITIZE_EMAIL),
    'service_description' => htmlspecialchars(isset($_POST['service_description']) ? trim($_POST['service_description']) : '', ENT_QUOTES, 'UTF-8'),
    'source_page' => htmlspecialchars(isset($_POST['source_page']) ? trim($_POST['source_page']) : 'no_especificado', ENT_QUOTES, 'UTF-8')
];

// ======================
// CONFIGURACIÓN PHPMailer
// ======================
$mail = new PHPMailer(true);

try {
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
    
    // Configuración común
    $mail->setFrom(SMTP_USER, COMPANY_NAME);
    $mail->addReplyTo($data['email'], $data['name']);

    // Establecer la zona horaria a América/Lima (Perú, UTC-05:00)
    date_default_timezone_set('America/Lima');
    $currentDate = date('d/m/Y H:i:s');

    // ======================
    // EMAIL PARA ADMIN
    // ======================
    $mail->clearAddresses();
    $mail->addAddress(ADMIN_EMAIL);
    $mail->Subject = "Nuevo mensaje de contacto desde " . COMPANY_NAME;
    
    // Plantilla de email para admin
    $adminTemplate = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Mensaje - Gestión QHSEC</title>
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
        <div class="header"><h1>Nuevo Mensaje Recibido</h1></div>
        <div class="content">
            <div class="detail-item"><span class="detail-label">Fecha:</span> {$currentDate}</div>
            <div class="detail-item"><span class="detail-label">Nombre completo:</span> {$data['name']}</div>
HTML;

    if (!empty($data['ruc'])) {
        $adminTemplate .= "<div class='detail-item'><span class='detail-label'>RUC de la empresa:</span> {$data['ruc']}</div>";
    }
    if (!empty($data['company'])) {
        $adminTemplate .= "<div class='detail-item'><span class='detail-label'>Nombre de la empresa:</span> {$data['company']}</div>";
    }

    $adminTemplate .= <<<HTML
            <div class="detail-item"><span class="detail-label">Email:</span> {$data['email']}</div>
            <div class="detail-item"><span class="detail-label">Teléfono:</span> {$data['phone']}</div>
            <div class="detail-item"><span class="detail-label">Descripción del servicio:</span><br>{$data['service_description']}</div>
            <div class="detail-item"><span class='detail-label'>Página origen:</span> {$data['source_page']}</div>
        </div>
        <div class="footer">© {$currentDate} - Gestión QHSEC</div>
    </div>
</body>
</html>
HTML;

    $mail->msgHTML($adminTemplate);
    $mail->send();

    // ======================
    // EMAIL DE CONFIRMACIÓN
    // ======================
    $mail->clearAddresses();
    $mail->addAddress($data['email'], $data['name']);
    $mail->Subject = "Confirmación de contacto - " . COMPANY_NAME;

    $confirmationTemplate = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Contacto - Gestión QHSEC</title>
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
        <div class="header"><h1>¡Gracias por contactarnos!</h1></div>
        <div class="content">
            <p>Estimado/a <strong>{$data['name']}</strong>,</p>
            <p>Hemos recibido su solicitud el <strong>{$currentDate}</strong>.</p>
            <p><strong>Descripción del servicio:</strong><br>{$data['service_description']}</p>
HTML;

    if (!empty($data['ruc'])) {
        $confirmationTemplate .= "<p><strong>RUC de la empresa:</strong> {$data['ruc']}</p>";
    }
    if (!empty($data['company'])) {
        $confirmationTemplate .= "<p><strong>Nombre de la empresa:</strong> {$data['company']}</p>";
    }

    $confirmationTemplate .= <<<HTML
            <p><strong>Teléfono proporcionado:</strong> {$data['phone']}</p>
            <p>Nos pondremos en contacto contigo en un plazo máximo de 48 horas.</p>
        </div>
        <div class="footer">© {$currentDate} - Gestión QHSEC | Tu seguridad y salud en el trabajo es nuestra prioridad</div>
    </div>
</body>
</html>
HTML;

    $mail->msgHTML($confirmationTemplate);
    $mail->send();

    // Mostrar modal de éxito
    echo getModalHTML(true, 'Solicitud enviada con éxito. Hemos enviado una confirmación a tu correo.', $data['source_page']);

} catch (Exception $e) {
    error_log("Error PHPMailer: " . $e->getMessage());
    echo getModalHTML(false, 'Ocurrió un error al enviar la solicitud. Por favor, inténtalo nuevamente más tarde.', $data['source_page']);
}

// Función para generar el HTML del modal
function getModalHTML($success, $message, $sourcePage) {
    $title = $success ? '¡Éxito!' : 'Error';
    $progressClass = $success ? 'progress-fill-success' : 'progress-fill-error';
    $headerClass = $success ? 'modal-header-success' : 'modal-header-error';
    $iconClass = $success ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle';
    $modalIconClass = $success ? 'modal-icon-success' : 'modal-icon-error';
    
    // Filtrar y validar la URL de destino
    $safeSourcePage = validateAndSanitizeSourcePage($sourcePage);

    return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respuesta - Gestión QHSEC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #454394;
            --primary-light: #5f5da6;
            --primary-dark: #343276;
            --secondary: #8cc053;
            --secondary-light: #a5d36e;
            --secondary-dark: #6a9c3f;
            --success: #8cc053;
            --error: #e74c3c;
            --light: #f8f9fa;
            --white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: rgba(69, 67, 148, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            margin: 0;
        }
        
        .modal-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 99999;
            padding: 20px;
        }
        
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: -1;
        }
        
        .custom-modal {
            width: 100%;
            max-width: 500px;
            z-index: 100000;
            animation: modalAppear 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        @keyframes modalAppear {
            0% { 
                transform: scale(0.8) translateY(50px);
                opacity: 0;
            }
            100% { 
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }
        
        .modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            background: var(--white);
        }
        
        .progress-bar {
            height: 6px;
            width: 100%;
            background: rgba(69, 67, 148, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            width: 100%;
            animation: progressShrink 5s linear forwards;
        }
        
        .progress-fill-success {
            background: linear-gradient(90deg, var(--secondary), var(--secondary-dark));
        }
        
        .progress-fill-error {
            background: linear-gradient(90deg, #e74c3c, #c0392b);
        }
        
        @keyframes progressShrink {
            0% { width: 100%; }
            100% { width: 0%; }
        }
        
        .modal-header {
            padding: 2rem;
            border-bottom: none;
            position: relative;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            text-align: center;
        }
        
        .modal-header-success {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
        }
        
        .modal-header-error {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }
        
        .modal-title {
            font-weight: 800;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 0;
        }
        
        .modal-title i {
            font-size: 2.2rem;
        }
        
        .btn-close-custom {
            position: absolute;
            top: 20px;
            right: 20px;
            filter: invert(1);
            opacity: 0.8;
            transition: all 0.3s ease;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: white;
            cursor: pointer;
        }
        
        .btn-close-custom:hover {
            opacity: 1;
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 3rem 2rem;
            text-align: center;
            background: var(--light);
        }
        
        .modal-icon {
            font-size: 5rem;
            margin-bottom: 2rem;
            animation: iconPulse 2s infinite ease-in-out;
        }
        
        .modal-icon-success {
            color: var(--success);
            text-shadow: 0 10px 20px rgba(140, 192, 83, 0.3);
        }
        
        .modal-icon-error {
            color: var(--error);
            text-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
        }
        
        @keyframes iconPulse {
            0%, 100% { 
                transform: scale(1) rotate(0deg);
            }
            25% {
                transform: scale(1.1) rotate(5deg);
            }
            50% {
                transform: scale(1.15) rotate(0deg);
            }
            75% {
                transform: scale(1.1) rotate(-5deg);
            }
        }
        
        .modal-message {
            color: var(--primary);
            font-size: 1.3rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            font-weight: 500;
        }
        
        .countdown {
            display: block;
            margin-top: 1.5rem;
            font-size: 1rem;
            color: #6c757d;
            background: rgba(69, 67, 148, 0.1);
            padding: 10px 15px;
            border-radius: 50px;
            display: inline-block;
        }
        
        .modal-footer {
            border-top: none;
            padding: 2rem;
            justify-content: center;
            background: var(--white);
            color: #ffffff;
        }
        
        .modal-btn {
            background: #8cc053;
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            min-width: 160px;
            color: white;
            box-shadow: 0 10px 25px rgba(69, 67, 148, 0.3);
        }
        
        .modal-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(69, 67, 148, 0.4);
        }
        
        .modal-btn:active {
            transform: translateY(0);
        }
        
        /* Responsive Design */
        @media (max-width: 576px) {
            .modal-container {
                padding: 10px;
            }
            
            .modal-header {
                padding: 1.5rem;
            }
            
            .modal-title {
                font-size: 1.5rem;
                flex-direction: column;
                gap: 8px;
            }
            
            .modal-title i {
                font-size: 2rem;
            }
            
            .modal-body {
                padding: 2rem 1.5rem;
            }
            
            .modal-icon {
                font-size: 4rem;
                margin-bottom: 1.5rem;
            }
            
            .modal-message {
                font-size: 1.1rem;
            }
            
            .modal-footer {
                padding: 1.5rem;
            }
            
            .modal-btn {
                padding: 0.875rem 2rem;
                font-size: 1rem;
            }
            
            .countdown {
                font-size: 0.9rem;
                padding: 8px 12px;
            }
        }
        
        @media (max-width: 400px) {
            .modal-title {
                font-size: 1.3rem;
            }
            
            .modal-message {
                font-size: 1rem;
            }
            
            .modal-btn {
                width: 100%;
                max-width: 200px;
            }
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Contador regresivo
            let timeLeft = 5;
            const countdownElement = document.getElementById('countdown');
            
            const updateCountdown = () => {
                countdownElement.textContent = "Redirigiendo en " + timeLeft + " segundos...";
                timeLeft--;
                
                if (timeLeft < 0) {
                    clearInterval(countdownInterval);
                    redirectToSourcePage();
                }
            };
            
            const countdownInterval = setInterval(updateCountdown, 1000);
            updateCountdown();
            
            // Cerrar modal y redirigir
            document.getElementById('closeModal').addEventListener('click', () => {
                clearInterval(countdownInterval);
                redirectToSourcePage();
            });
            
            // Configurar el botón de acción
            document.getElementById('actionButton').addEventListener('click', function() {
                clearInterval(countdownInterval);
                redirectToSourcePage();
            });
            
            function redirectToSourcePage() {
                window.location.href = '$safeSourcePage';
            }
        });
    </script>
</head>
<body>
    <div class="modal-container">
        <div class="modal-backdrop"></div>
        <div class="custom-modal">
            <div class="modal-content">
                <div class="progress-bar">
                    <div id="progressFill" class="progress-fill $progressClass"></div>
                </div>
                
                <div class="modal-header $headerClass">
                    <h5 class="modal-title">
                        <i class="$iconClass"></i>
                        $title
                    </h5>
                    <button id="closeModal" class="btn-close-custom">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="modal-body">
                    <div class="modal-icon $modalIconClass">
                        <i class="$iconClass"></i>
                    </div>
                    <p class="modal-message">$message</p>
                    <span id="countdown" class="countdown">Redirigiendo en 5 segundos...</span>
                </div>
                
                <div class="modal-footer">
                    <button id="actionButton" class="btn modal-btn">
                        <i class="fas fa-arrow-left me-2"></i>Volver al sitio
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
HTML;
}

// Función para validar y sanitizar la URL de destino
function validateAndSanitizeSourcePage($sourcePage) {
    $allowedPages = [
        'index.php','nosotros.html', 'servicios.html', 'certificacion.html',
        'capacitacion.html', 'evaluacion-pre-itse.html', 'gestion-itse.html', 'seguridad.html',
        'vigilancia-ocupacional.html', 'medio-ambiente.html', 'medidas-seguridad.html',
        'monitoreos-ocupacionales.html'
    ];
    // Si es un identificador de sección (como #contacto-mapa), redirigir a la página principal
    if (strpos($sourcePage, '#') === 0 || preg_match('/^[a-zA-Z-]+$/', $sourcePage)) {
        return 'index.php';
    }
    
    // Extraer solo el nombre del archivo de la URL
    $parsedUrl = parse_url($sourcePage);
    $path = $parsedUrl['path'] ?? '';
    $fileName = basename($path);
    
    // Verificar si el archivo está en la lista de permitidos
    if (in_array($fileName, $allowedPages)) {
        return $fileName;
    }
    
    // Si no está en la lista permitida, redirigir a la página principal
    return 'index.php';
}
?>