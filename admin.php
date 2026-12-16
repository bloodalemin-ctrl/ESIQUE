<?php
/**
 * Panel administrativo
 */

session_start();

// Verificar autenticación
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/app/controllers/TrabajoController.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/models/Usuario.php';

$section = $_GET['section'] ?? 'trabajos';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Manejar acciones de autenticación y perfil
if (isset($_POST['action'])) {
    $authController = new AuthController();
    
    switch ($_POST['action']) {
        case 'register':
            $authController->register();
            break;
        
        case 'update_profile':
            $authController->updateProfile();
            break;
        
        case 'change_password':
            $authController->changePassword();
            break;
    }
}

// Manejar acciones de trabajos
if ($section === 'trabajos') {
    $controller = new TrabajoController();
    
    switch ($action) {
        case 'create':
            $controller->create();
            break;
        
        case 'store':
            $controller->store();
            break;
        
        case 'edit':
            if ($id > 0) {
                $controller->edit($id);
            } else {
                header('Location: admin.php');
            }
            break;
        
        case 'update':
            if ($id > 0) {
                $controller->update($id);
            } else {
                header('Location: admin.php');
            }
            break;
        
        case 'delete':
            if ($id > 0) {
                $controller->delete($id);
            } else {
                header('Location: admin.php');
            }
            break;
        
        default:
            // Listar trabajos
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            
            require_once __DIR__ . '/app/models/Trabajo.php';
            $trabajoModel = new Trabajo();
            $trabajos = $trabajoModel->getAll($page);
            $total = $trabajoModel->count();
            $totalPages = ceil($total / 12);
            
            require_once __DIR__ . '/app/views/admin/dashboard.php';
            break;
    }
} elseif ($section === 'usuarios') {
    // Sección de gestión de usuarios
    $usuarioModel = new Usuario();
    
    if ($action === 'delete' && $id > 0) {
        // No permitir eliminar el propio usuario
        if ($id != $_SESSION['user_id']) {
            $usuarioModel->delete($id);
            $_SESSION['success'] = 'Usuario eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'No puedes eliminar tu propia cuenta';
        }
        header('Location: admin.php?section=usuarios');
        exit;
    }
    
    $usuarios = $usuarioModel->getAll();
    require_once __DIR__ . '/app/views/admin/usuarios.php';
}
?>
