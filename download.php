<?php
/**
 * Descargar PDF
 */

require_once __DIR__ . '/app/controllers/TrabajoController.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0) {
    die('ID inválido');
}

$controller = new TrabajoController();
$controller->download($id);
?>
