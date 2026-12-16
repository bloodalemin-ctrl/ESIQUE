<?php
/**
 * Página de recuperación de contraseña
 */

require_once __DIR__ . '/app/controllers/AuthController.php';

$controller = new AuthController();
$action = $_POST['action'] ?? $_GET['action'] ?? 'show';

if ($action === 'forgot_password') {
    $controller->forgotPassword();
} else {
    $controller->showForgotPassword();
}
?>
