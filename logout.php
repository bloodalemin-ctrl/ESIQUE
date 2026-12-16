<?php
/**
 * Logout - Cerrar sesión
 */

require_once __DIR__ . '/app/controllers/AuthController.php';

$controller = new AuthController();
$controller->logout();
?>
