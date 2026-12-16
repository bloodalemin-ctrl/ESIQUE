<?php
/**
 * Controlador de Autenticación
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Email.php';

class AuthController {
    private $usuarioModel;
    private $emailService;

    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->emailService = new Email();
    }

    /**
     * Mostrar formulario de login
     */
    public function showLogin() {
        require_once __DIR__ . '/../views/login.php';
    }

    /**
     * Procesar login
     */
    public function login() {
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: login.php');
            exit;
        }
        
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $usuario = $this->usuarioModel->authenticate($username, $password);
        
        if ($usuario && is_array($usuario) && isset($usuario['error'])) {
            if ($usuario['error'] === 'email_not_verified') {
                $_SESSION['error'] = 'Debes verificar tu correo electrónico antes de iniciar sesión. Revisa tu bandeja de entrada.';
            }
            header('Location: login.php');
            exit;
        }
        
        if ($usuario) {
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['email'] = $usuario['email'];
            
            header('Location: admin.php');
            exit;
        } else {
            $_SESSION['error'] = 'Usuario o contraseña incorrectos';
            header('Location: login.php');
            exit;
        }
    }
    
    /**
     * Registrar nuevo administrador
     */
    public function register() {
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: admin.php');
            exit;
        }
        
        // Verificar que el usuario actual sea administrador
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'No tienes permisos para realizar esta acción';
            header('Location: login.php');
            exit;
        }
        
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        // Validaciones
        $errors = [];
        
        if (empty($username) || strlen($username) < 3) {
            $errors[] = 'El nombre de usuario debe tener al menos 3 caracteres';
        }
        
        if (empty($password) || strlen($password) < 6) {
            $errors[] = 'La contraseña debe tener al menos 6 caracteres';
        }
        
        if (empty($nombre)) {
            $errors[] = 'El nombre completo es requerido';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no es válido';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: admin.php?section=usuarios');
            exit;
        }
        
        // Crear usuario
        $result = $this->usuarioModel->create($username, $password, $nombre, $email);
        
        if (isset($result['error'])) {
            $_SESSION['error'] = $result['error'];
            header('Location: admin.php?section=usuarios');
            exit;
        }
        
        // Enviar correo de verificación
        $emailSent = $this->emailService->sendVerificationEmail(
            $email, 
            $nombre, 
            $result['verification_token']
        );
        
        if ($emailSent) {
            $_SESSION['success'] = 'Administrador creado exitosamente. Se ha enviado un correo de verificación a ' . $email;
        } else {
            error_log('No se pudo enviar el correo de verificación a ' . $email);
            $_SESSION['success'] = 'Administrador creado, pero no se pudo enviar el correo de verificación. Revisa la configuración de correo (config/email.php).';
        }
        
        header('Location: admin.php?section=usuarios');
        exit;
    }
    
    /**
     * Verificar email
     */
    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $message = 'Token de verificación no válido';
            $success = false;
        } else {
            $verified = $this->usuarioModel->verifyEmail($token);
            
            if ($verified) {
                $message = 'Tu cuenta ha sido verificada exitosamente. Ya puedes iniciar sesión.';
                $success = true;
            } else {
                $message = 'El token de verificación es inválido o ha expirado.';
                $success = false;
            }
        }
        
        require_once __DIR__ . '/../views/verify_email.php';
    }
    
    /**
     * Mostrar formulario de recuperación de contraseña
     */
    public function showForgotPassword() {
        require_once __DIR__ . '/../views/forgot_password.php';
    }
    
    /**
     * Procesar solicitud de recuperación de contraseña
     */
    public function forgotPassword() {
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: forgot_password.php');
            exit;
        }
        
        $email = trim($_POST['email'] ?? '');
        $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
        
        // Verificar reCAPTCHA
        if (!$this->emailService->verifyRecaptcha($recaptchaResponse)) {
            $_SESSION['error'] = 'Por favor, completa la verificación reCAPTCHA';
            header('Location: forgot_password.php');
            exit;
        }
        
        // Validar email
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Por favor, ingresa un correo electrónico válido';
            header('Location: forgot_password.php');
            exit;
        }
        
        // Crear token de reset
        $result = $this->usuarioModel->createResetToken($email);
        
        if ($result && isset($result['reset_token'])) {
            // Enviar correo
            $emailSent = $this->emailService->sendPasswordResetEmail(
                $email,
                $result['usuario']['nombre'],
                $result['reset_token']
            );
            
            if (!$emailSent) {
                error_log('No se pudo enviar el correo de recuperación de contraseña.');
            }
        }
        
        // Mensaje único: no revelar si el correo existe o si el envío falló
        {
            $_SESSION['success'] = 'Si el correo existe en nuestro sistema, recibirás instrucciones para restablecer tu contraseña.';
        }
        
        header('Location: forgot_password.php');
        exit;
    }
    
    /**
     * Mostrar formulario de reset de contraseña
     */
    public function showResetPassword() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            session_start();
            $_SESSION['error'] = 'Token no válido';
            header('Location: login.php');
            exit;
        }
        
        // Verificar que el token sea válido
        $usuario = $this->usuarioModel->verifyResetToken($token);
        
        if (!$usuario) {
            session_start();
            $_SESSION['error'] = 'El enlace de restablecimiento es inválido o ha expirado';
            header('Location: login.php');
            exit;
        }
        
        require_once __DIR__ . '/../views/reset_password.php';
    }
    
    /**
     * Procesar reset de contraseña
     */
    public function resetPassword() {
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: login.php');
            exit;
        }
        
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validaciones
        if (empty($password) || strlen($password) < 6) {
            $_SESSION['error'] = 'La contraseña debe tener al menos 6 caracteres';
            header('Location: reset_password.php?token=' . urlencode($token));
            exit;
        }
        
        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'Las contraseñas no coinciden';
            header('Location: reset_password.php?token=' . urlencode($token));
            exit;
        }
        
        // Restablecer contraseña
        $reset = $this->usuarioModel->resetPassword($token, $password);
        
        if ($reset) {
            $_SESSION['success'] = 'Tu contraseña ha sido restablecida exitosamente. Ya puedes iniciar sesión.';
            header('Location: login.php');
        } else {
            $_SESSION['error'] = 'El enlace de restablecimiento es inválido o ha expirado';
            header('Location: login.php');
        }
        exit;
    }
    
    /**
     * Actualizar perfil
     */
    public function updateProfile() {
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }
        
        $username = trim($_POST['username'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        
        if (empty($username) || empty($nombre)) {
            $_SESSION['error'] = 'Todos los campos son requeridos';
            header('Location: admin.php');
            exit;
        }
        
        $result = $this->usuarioModel->updateProfile($_SESSION['user_id'], $username, $nombre);
        
        if (isset($result['success'])) {
            $_SESSION['username'] = $username;
            $_SESSION['nombre'] = $nombre;
            $_SESSION['success'] = 'Perfil actualizado exitosamente';
        } else {
            $_SESSION['error'] = $result['error'] ?? 'Error al actualizar el perfil';
        }
        
        header('Location: admin.php');
        exit;
    }
    
    /**
     * Cambiar contraseña
     */
    public function changePassword() {
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = 'Todos los campos son requeridos';
            header('Location: admin.php');
            exit;
        }
        
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = 'Las contraseñas nuevas no coinciden';
            header('Location: admin.php');
            exit;
        }
        
        if (strlen($newPassword) < 6) {
            $_SESSION['error'] = 'La nueva contraseña debe tener al menos 6 caracteres';
            header('Location: admin.php');
            exit;
        }
        
        $result = $this->usuarioModel->changePassword($_SESSION['user_id'], $currentPassword, $newPassword);
        
        if (isset($result['success'])) {
            $_SESSION['success'] = 'Contraseña cambiada exitosamente';
        } else {
            $_SESSION['error'] = $result['error'] ?? 'Error al cambiar la contraseña';
        }
        
        header('Location: admin.php');
        exit;
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        session_start();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
?>
