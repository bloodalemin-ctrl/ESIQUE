<?php
/**
 * Vista detallada de un trabajo
 */

require_once __DIR__ . '/app/controllers/TrabajoController.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php');
    exit;
}

$controller = new TrabajoController();
$controller->view($id);
?>
