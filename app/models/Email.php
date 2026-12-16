<?php
/**
 * Clase para envío de correos electrónicos
 * 
 * Soporta dos métodos:
 * 1. PHPMailer (recomendado para producción) - Se activa automáticamente si está instalado
 * 2. mail() de PHP (solo desarrollo local) - Usado como fallback
 * 
 * Para instalar PHPMailer: composer require phpmailer/phpmailer
 */

require_once __DIR__ . '/../../config/email.php';

class Email {
    private $usePHPMailer = false;
    
    public function __construct() {
        // Intentar cargar PHPMailer si está disponible
        $vendorPath = __DIR__ . '/../../vendor/autoload.php';
        if (file_exists($vendorPath)) {
            require_once $vendorPath;
            $this->usePHPMailer = class_exists('PHPMailer\PHPMailer\PHPMailer');
        }
    }
    
    /**
     * Enviar email usando PHPMailer o mail()
     */
    private function sendEmail($to, $subject, $htmlMessage, $name) {
        if ($this->usePHPMailer) {
            return $this->sendWithPHPMailer($to, $subject, $htmlMessage, $name);
        } else {
            return $this->sendWithMailFunction($to, $subject, $htmlMessage);
        }
    }
    
    /**
     * Enviar con PHPMailer (Producción - Más confiable)
     */
    private function sendWithPHPMailer($to, $subject, $htmlMessage, $name) {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;
            $mail->CharSet = 'UTF-8';
            
            // Remitente y destinatario
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($to, $name);
            
            // Contenido
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlMessage;
            $mail->AltBody = strip_tags($htmlMessage);
            
            $mail->send();
            return true;
        } catch (\Exception $e) {
            error_log("Error enviando email con PHPMailer: " . (isset($mail) ? $mail->ErrorInfo : $e->getMessage()));
            return false;
        }
    }
    
    /**
     * Enviar con mail() de PHP (Solo desarrollo - Requiere configuración del servidor)
     */
    private function sendWithMailFunction($to, $subject, $htmlMessage) {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">" . "\r\n";
        
        return mail($to, $subject, $htmlMessage, $headers);
    }
    
    /**
     * Enviar correo de verificación
     */
    public function sendVerificationEmail($email, $nombre, $token) {
        $verificationLink = SITE_URL . "/verify_email.php?token=" . urlencode($token);
        
        $subject = "Confirma tu cuenta - ESIQIE Catálogo";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #6e2c00; color: white; padding: 20px; text-align: center; }
                .content { background: #f9f9f9; padding: 30px; }
                .button { display: inline-block; padding: 12px 30px; background: #6e2c00; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>ESIQIE - Catálogo de Trabajos</h1>
                </div>
                <div class='content'>
                    <h2>¡Hola, " . htmlspecialchars($nombre) . "!</h2>
                    <p>Gracias por registrarte en el sistema administrativo del Catálogo de Trabajos Terminales de ESIQIE.</p>
                    <p>Por favor, confirma tu cuenta haciendo clic en el siguiente botón:</p>
                    <a href='" . $verificationLink . "' class='button'>Confirmar mi cuenta</a>
                    <p>O copia y pega este enlace en tu navegador:</p>
                    <p style='word-break: break-all;'>" . $verificationLink . "</p>
                    <p><strong>Este enlace es de un solo uso.</strong></p>
                    <p>Si no solicitaste este registro, puedes ignorar este correo.</p>
                </div>
                <div class='footer'>
                    <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
                    <p>&copy; " . date('Y') . " ESIQIE - IPN</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->sendEmail($email, $subject, $message, $nombre);
    }
    
    /**
     * Enviar correo de recuperación de contraseña
     */
    public function sendPasswordResetEmail($email, $nombre, $token) {
        $resetLink = SITE_URL . "/reset_password.php?token=" . urlencode($token);
        
        $subject = "Recuperar contraseña - ESIQIE Catálogo";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #6e2c00; color: white; padding: 20px; text-align: center; }
                .content { background: #f9f9f9; padding: 30px; }
                .button { display: inline-block; padding: 12px 30px; background: #6e2c00; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                .warning { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>ESIQIE - Catálogo de Trabajos</h1>
                </div>
                <div class='content'>
                    <h2>Hola, " . htmlspecialchars($nombre) . "</h2>
                    <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta.</p>
                    <p>Haz clic en el siguiente botón para crear una nueva contraseña:</p>
                    <a href='" . $resetLink . "' class='button'>Restablecer contraseña</a>
                    <p>O copia y pega este enlace en tu navegador:</p>
                    <p style='word-break: break-all;'>" . $resetLink . "</p>
                    <div class='warning'>
                        <strong>⚠️ Importante:</strong> Este enlace es válido solo por 1 hora.
                    </div>
                    <p>Si no solicitaste restablecer tu contraseña, puedes ignorar este correo. Tu contraseña permanecerá sin cambios.</p>
                </div>
                <div class='footer'>
                    <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
                    <p>&copy; " . date('Y') . " ESIQIE - IPN</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->sendEmail($email, $subject, $message, $nombre);
    }
    
    /**
     * Verificar reCAPTCHA
     */
    public function verifyRecaptcha($recaptchaResponse) {
        if (empty($recaptchaResponse)) {
            return false;
        }
        
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => RECAPTCHA_SECRET_KEY,
            'response' => $recaptchaResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        
        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];
        
        $options['http']['timeout'] = 5;
        $context = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            error_log('reCAPTCHA: no fue posible contactar el servicio de verificación.');
            return false;
        }
        $resultJson = json_decode($result);
        
        return is_object($resultJson) && !empty($resultJson->success);
    }
}
?>
