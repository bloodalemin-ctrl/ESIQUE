<?php
/**
 * Modelo de Director
 */

require_once __DIR__ . '/../../config/database.php';

class Director {
    private $conn;
    private $table = 'directores';

    public $id;
    public $nombre;
    public $grado_academico;
    public $email;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todos los directores
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtener director por ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Buscar director por nombre
     */
    public function search($term) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE nombre LIKE :term OR email LIKE :term
                  ORDER BY nombre";
        
        $stmt = $this->conn->prepare($query);
        $term = '%' . $term . '%';
        $stmt->bindParam(':term', $term);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Crear nuevo director
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (nombre, grado_academico, email)
                  VALUES (:nombre, :grado_academico, :email)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':grado_academico', $data['grado_academico']);
        $stmt->bindParam(':email', $data['email']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar director
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET nombre = :nombre, 
                      grado_academico = :grado_academico,
                      email = :email
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':grado_academico', $data['grado_academico']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Eliminar director
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Buscar o crear director
     */
    public function findOrCreate($data) {
        // Buscar por nombre exacto
        $query = "SELECT id FROM " . $this->table . " WHERE nombre = :nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->execute();
        
        $director = $stmt->fetch();
        
        if ($director) {
            return $director['id'];
        }
        
        return $this->create($data);
    }
}
?>
