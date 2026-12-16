<?php
/**
 * Login - Autenticación
 */

require_once __DIR__ . '/app/controllers/AuthController.php';

$controller = new AuthController();

// Si ya hay sesión, procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $controller->login();
} else {
    // Mostrar formulario de login
    $controller->showLogin();
}
?>
