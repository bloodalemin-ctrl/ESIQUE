<?php
/**
 * Configuración de Email
 */

// Configuración SMTP (para Gmail u otro)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'tu_correo@gmail.com'); // Cambiar por tu correo
define('SMTP_PASSWORD', 'tu_contraseña_app'); // Usar contraseña de aplicación
define('SMTP_FROM_EMAIL', 'tu_correo@gmail.com');
define('SMTP_FROM_NAME', 'ESIQIE - Catálogo de Trabajos');

// URL base del sitio
define('SITE_URL', 'http://localhost/Proyecto_Repositorio');

// Configuración de reCAPTCHA
define('RECAPTCHA_SITE_KEY', 'tu_site_key_aqui'); // Obtener de https://www.google.com/recaptcha/admin
define('RECAPTCHA_SECRET_KEY', 'tu_secret_key_aqui');
?>
