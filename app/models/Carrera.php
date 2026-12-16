<?php
/**
 * Modelo de Carrera
 */

require_once __DIR__ . '/../../config/database.php';

class Carrera {
    private $conn;
    private $table = 'carreras';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todas las carreras
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener carrera por ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Buscar carrera por nombre
     */
    public function findByNombre($nombre) {
        $query = "SELECT * FROM " . $this->table . " WHERE nombre = :nombre LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Crear nueva carrera
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (nombre, codigo) VALUES (:nombre, :codigo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':codigo', $data['codigo']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
}
?>
