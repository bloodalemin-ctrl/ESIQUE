<?php
/**
 * Modelo de Usuario
 */

require_once __DIR__ . '/../../config/database.php';

class Usuario {
    private $conn;
    private $table = 'usuarios';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Autenticar usuario
     */
    public function authenticate($username, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Verificar si el email está verificado
            if (!$usuario['email_verified']) {
                return ['error' => 'email_not_verified'];
            }
            return $usuario;
        }
        
        return false;
    }

    /**
     * Obtener usuario por ID
     */
    public function getById($id) {
        $query = "SELECT id, username, nombre, email, email_verified FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Obtener usuario por email
     */
    public function getByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Obtener usuario por username
     */
    public function getByUsername($username) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Crear nuevo usuario
     */
    public function create($username, $password, $nombre, $email) {
        // Verificar si el email o username ya existe
        if ($this->getByEmail($email)) {
            return ['error' => 'El email ya está registrado'];
        }
        
        if ($this->getByUsername($username)) {
            return ['error' => 'El nombre de usuario ya está en uso'];
        }
        
        // Generar token de verificación
        $verificationToken = bin2hex(random_bytes(32));
        
        $query = "INSERT INTO " . $this->table . " 
                  (username, password, nombre, email, verification_token) 
                  VALUES (:username, :password, :nombre, :email, :verification_token)";
        
        $stmt = $this->conn->prepare($query);
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':verification_token', $verificationToken);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'user_id' => $this->conn->lastInsertId(),
                'verification_token' => $verificationToken
            ];
        }
        
        return ['error' => 'Error al crear el usuario'];
    }
    
    /**
     * Verificar email con token
     */
    public function verifyEmail($token) {
        $query = "UPDATE " . $this->table . " 
                  SET email_verified = 1, verification_token = NULL 
                  WHERE verification_token = :token";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        
        return $stmt->execute() && $stmt->rowCount() > 0;
    }
    
    /**
     * Crear token de recuperación de contraseña
     */
    public function createResetToken($email) {
        $usuario = $this->getByEmail($email);
        
        if (!$usuario) {
            return false;
        }
        
        // Generar token de reset
        $resetToken = bin2hex(random_bytes(32));
        
        // Token válido por 1 hora
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $query = "UPDATE " . $this->table . " 
                  SET reset_token = :reset_token, reset_token_expiry = :expiry 
                  WHERE email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':reset_token', $resetToken);
        $stmt->bindParam(':expiry', $expiry);
        $stmt->bindParam(':email', $email);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'reset_token' => $resetToken,
                'usuario' => $usuario
            ];
        }
        
        return false;
    }
    
    /**
     * Verificar token de reset
     */
    public function verifyResetToken($token) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE reset_token = :token 
                  AND reset_token_expiry > NOW()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Restablecer contraseña
     */
    public function resetPassword($token, $newPassword) {
        $usuario = $this->verifyResetToken($token);
        
        if (!$usuario) {
            return false;
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE " . $this->table . " 
                  SET password = :password, reset_token = NULL, reset_token_expiry = NULL 
                  WHERE reset_token = :token";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':token', $token);
        
        return $stmt->execute();
    }
    
    /**
     * Actualizar perfil de usuario
     */
    public function updateProfile($id, $username, $nombre) {
        // Verificar que el username no esté en uso por otro usuario
        $query = "SELECT id FROM " . $this->table . " WHERE username = :username AND id != :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->fetch()) {
            return ['error' => 'El nombre de usuario ya está en uso'];
        }
        
        $query = "UPDATE " . $this->table . " 
                  SET username = :username, nombre = :nombre 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            return ['success' => true];
        }
        
        return ['error' => 'Error al actualizar el perfil'];
    }
    
    /**
     * Cambiar contraseña
     */
    public function changePassword($id, $currentPassword, $newPassword) {
        // Obtener usuario actual
        $query = "SELECT password FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $usuario = $stmt->fetch();
        
        if (!$usuario || !password_verify($currentPassword, $usuario['password'])) {
            return ['error' => 'La contraseña actual es incorrecta'];
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE " . $this->table . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            return ['success' => true];
        }
        
        return ['error' => 'Error al cambiar la contraseña'];
    }
    
    /**
     * Obtener todos los usuarios
     */
    public function getAll() {
        $query = "SELECT id, username, nombre, email, email_verified, fecha_creacion FROM " . $this->table . " ORDER BY fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Eliminar usuario
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
