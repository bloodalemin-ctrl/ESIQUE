<?php
/**
 * Punto de entrada principal - Página de inicio
 */

require_once __DIR__ . '/app/controllers/TrabajoController.php';

$controller = new TrabajoController();
$controller->index();
?>
