<?php
/**
 * Página de verificación de email
 */

require_once __DIR__ . '/app/controllers/AuthController.php';

$controller = new AuthController();
$controller->verifyEmail();
?>
