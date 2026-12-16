<?php
/**
 * Modelo de Autor
 */

require_once __DIR__ . '/../../config/database.php';

class Autor {
    private $conn;
    private $table = 'autores';

    public $id;
    public $nombre;
    public $apellidos;
    public $boleta;
    public $carrera_id;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todos los autores
     */
    public function getAll() {
        $query = "SELECT a.*, c.nombre as carrera_nombre 
                  FROM " . $this->table . " a
                  LEFT JOIN carreras c ON a.carrera_id = c.id
                  ORDER BY a.apellidos, a.nombre";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Obtener autor por ID
     */
    public function getById($id) {
        $query = "SELECT a.*, c.nombre as carrera_nombre 
                  FROM " . $this->table . " a
                  LEFT JOIN carreras c ON a.carrera_id = c.id
                  WHERE a.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Buscar autor por nombre, apellidos o boleta
     */
    public function search($term) {
        $query = "SELECT a.*, c.nombre as carrera_nombre 
                  FROM " . $this->table . " a
                  LEFT JOIN carreras c ON a.carrera_id = c.id
                  WHERE a.nombre LIKE :term OR a.apellidos LIKE :term OR a.boleta LIKE :term
                  ORDER BY a.apellidos, a.nombre";
        
        $stmt = $this->conn->prepare($query);
        $term = '%' . $term . '%';
        $stmt->bindParam(':term', $term);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Crear nuevo autor
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (nombre, apellidos, boleta, carrera_id)
                  VALUES (:nombre, :apellidos, :boleta, :carrera_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':apellidos', $data['apellidos']);
        $stmt->bindParam(':boleta', $data['boleta']);
        $stmt->bindParam(':carrera_id', $data['carrera_id']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar autor
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET nombre = :nombre, 
                      apellidos = :apellidos,
                      boleta = :boleta,
                      carrera_id = :carrera_id
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':apellidos', $data['apellidos']);
        $stmt->bindParam(':boleta', $data['boleta']);
        $stmt->bindParam(':carrera_id', $data['carrera_id']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Eliminar autor
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Buscar o crear autor
     */
    public function findOrCreate($data) {
        $autorId = null;
        
        // Buscar por boleta solo si no está vacía
        if (!empty($data['boleta'])) {
            $query = "SELECT id FROM " . $this->table . " WHERE boleta = :boleta";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':boleta', $data['boleta']);
            $stmt->execute();
            
            $autor = $stmt->fetch();
            
            if ($autor) {
                $autorId = $autor['id'];
            }
        }
        
        // Si no se encontró por boleta o la boleta está vacía, buscar por nombre y apellidos
        if (!$autorId) {
            $query = "SELECT id FROM " . $this->table . " WHERE nombre = :nombre AND apellidos = :apellidos";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':apellidos', $data['apellidos']);
            $stmt->execute();
            
            $autor = $stmt->fetch();
            
            if ($autor) {
                $autorId = $autor['id'];
            }
        }
        
        // Si se encontró el autor, actualizar su información
        if ($autorId) {
            $this->update($autorId, $data);
            return $autorId;
        }
        
        // Si no existe, crear nuevo autor
        return $this->create($data);
    }
}
?>
