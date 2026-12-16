<?php
/**
 * Página de restablecimiento de contraseña
 */

require_once __DIR__ . '/app/controllers/AuthController.php';

$controller = new AuthController();
$action = $_POST['action'] ?? $_GET['action'] ?? 'show';

if ($action === 'reset_password') {
    $controller->resetPassword();
} else {
    $controller->showResetPassword();
}
?>
