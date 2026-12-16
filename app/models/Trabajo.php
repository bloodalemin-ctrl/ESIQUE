<?php
/**
 * Modelo de Trabajo Terminal
 */

require_once __DIR__ . '/../../config/database.php';

class Trabajo {
    private $conn;
    private $table = 'trabajos';

    public $id;
    public $titulo;
    public $resumen;
    public $palabras_clave;
    public $fecha_titulacion;
    public $archivo_pdf;
    public $area_id;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todos los trabajos con paginación
     */
    public function getAll($page = 1, $limit = 12) {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT t.*, a.nombre as area_nombre 
                  FROM " . $this->table . " t
                  LEFT JOIN areas a ON t.area_id = a.id
                  ORDER BY t.fecha_titulacion DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Contar total de trabajos
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    /**
     * Obtener trabajo por ID con autores y directores
     */
    public function getById($id) {
        $query = "SELECT t.*, a.nombre as area_nombre 
                  FROM " . $this->table . " t
                  LEFT JOIN areas a ON t.area_id = a.id
                  WHERE t.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $trabajo = $stmt->fetch();
        
        if ($trabajo) {
            // Obtener autores
            $trabajo['autores'] = $this->getAutores($id);
            // Obtener directores
            $trabajo['directores'] = $this->getDirectores($id);
        }
        
        return $trabajo;
    }

    /**
     * Búsqueda avanzada y flexible
     */
    public function search($params) {
        $query = "SELECT DISTINCT t.*, a.nombre as area_nombre 
                  FROM " . $this->table . " t
                  LEFT JOIN areas a ON t.area_id = a.id
                  LEFT JOIN trabajo_autor ta ON t.id = ta.trabajo_id
                  LEFT JOIN autores au ON ta.autor_id = au.id
                  LEFT JOIN trabajo_director td ON t.id = td.trabajo_id
                  LEFT JOIN directores d ON td.director_id = d.id
                  WHERE 1=1";
        
        $bindParams = [];
        
        // Búsqueda general - busca en múltiples campos simultáneamente
        if (!empty($params['busqueda'])) {
            $searchTerm = trim($params['busqueda']);
            // Dividir la búsqueda en palabras para búsquedas más flexibles
            $palabras = explode(' ', $searchTerm);
            $palabras = array_filter($palabras, function($p) { return strlen(trim($p)) > 0; });
            
            if (!empty($palabras)) {
                $searchConditions = [];
                foreach ($palabras as $index => $palabra) {
                    $palabraLike = '%' . $palabra . '%';
                    
                    // Crear parámetros únicos para cada campo
                    $pTitulo = "busqueda_titulo_$index";
                    $pResumen = "busqueda_resumen_$index";
                    $pPalabras = "busqueda_palabras_$index";
                    $pAutorNombre = "busqueda_autor_nombre_$index";
                    $pAutorApellidos = "busqueda_autor_apellidos_$index";
                    $pDirector = "busqueda_director_$index";
                    $pArea = "busqueda_area_$index";
                    
                    $searchConditions[] = "(t.titulo LIKE :$pTitulo 
                                          OR t.resumen LIKE :$pResumen 
                                          OR t.palabras_clave LIKE :$pPalabras
                                          OR au.nombre LIKE :$pAutorNombre
                                          OR au.apellidos LIKE :$pAutorApellidos
                                          OR d.nombre LIKE :$pDirector
                                          OR a.nombre LIKE :$pArea)";
                    
                    $bindParams[$pTitulo] = $palabraLike;
                    $bindParams[$pResumen] = $palabraLike;
                    $bindParams[$pPalabras] = $palabraLike;
                    $bindParams[$pAutorNombre] = $palabraLike;
                    $bindParams[$pAutorApellidos] = $palabraLike;
                    $bindParams[$pDirector] = $palabraLike;
                    $bindParams[$pArea] = $palabraLike;
                }
                
                // Unir todas las condiciones con OR para búsqueda flexible
                $query .= " AND (" . implode(' OR ', $searchConditions) . ")";
            }
        }
        
        // Búsqueda específica por autor - busca en nombre y apellidos
        if (!empty($params['autor'])) {
            $autorTerm = trim($params['autor']);
            $palabrasAutor = explode(' ', $autorTerm);
            $palabrasAutor = array_filter($palabrasAutor, function($p) { return strlen(trim($p)) > 0; });
            
            if (!empty($palabrasAutor)) {
                $autorConditions = [];
                foreach ($palabrasAutor as $index => $palabra) {
                    $palabraLike = '%' . $palabra . '%';
                    
                    $pAutorNombre = "autor_nombre_$index";
                    $pAutorApellidos = "autor_apellidos_$index";
                    
                    $autorConditions[] = "(au.nombre LIKE :$pAutorNombre OR au.apellidos LIKE :$pAutorApellidos)";
                    
                    $bindParams[$pAutorNombre] = $palabraLike;
                    $bindParams[$pAutorApellidos] = $palabraLike;
                }
                $query .= " AND (" . implode(' OR ', $autorConditions) . ")";
            }
        }
        
        // Búsqueda específica por director
        if (!empty($params['director'])) {
            $directorTerm = trim($params['director']);
            $palabrasDirector = explode(' ', $directorTerm);
            $palabrasDirector = array_filter($palabrasDirector, function($p) { return strlen(trim($p)) > 0; });
            
            if (!empty($palabrasDirector)) {
                $directorConditions = [];
                foreach ($palabrasDirector as $index => $palabra) {
                    $paramName = "director_$index";
                    $palabraLike = '%' . $palabra . '%';
                    $directorConditions[] = "d.nombre LIKE :$paramName";
                    $bindParams[$paramName] = $palabraLike;
                }
                $query .= " AND (" . implode(' OR ', $directorConditions) . ")";
            }
        }
        
        // Filtro por área
        if (!empty($params['area'])) {
            $query .= " AND t.area_id = :area";
            $bindParams['area'] = $params['area'];
        }
        
        // Filtro por año
        if (!empty($params['anio'])) {
            $query .= " AND YEAR(t.fecha_titulacion) = :anio";
            $bindParams['anio'] = $params['anio'];
        }
        
        $query .= " ORDER BY t.fecha_titulacion DESC";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($bindParams as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Crear nuevo trabajo
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
                  VALUES (:titulo, :resumen, :palabras_clave, :numero_registro, :fecha_titulacion, :archivo_pdf, :area_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':titulo', $data['titulo']);
        $stmt->bindParam(':resumen', $data['resumen']);
        $stmt->bindParam(':palabras_clave', $data['palabras_clave']);
        $stmt->bindParam(':numero_registro', $data['numero_registro']);
        $stmt->bindParam(':fecha_titulacion', $data['fecha_titulacion']);
        $stmt->bindParam(':archivo_pdf', $data['archivo_pdf']);
        $stmt->bindParam(':area_id', $data['area_id']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar trabajo
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET titulo = :titulo, 
                      resumen = :resumen, 
                      palabras_clave = :palabras_clave,
                      numero_registro = :numero_registro,
                      fecha_titulacion = :fecha_titulacion,
                      area_id = :area_id";
        
        if (!empty($data['archivo_pdf'])) {
            $query .= ", archivo_pdf = :archivo_pdf";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':titulo', $data['titulo']);
        $stmt->bindParam(':resumen', $data['resumen']);
        $stmt->bindParam(':palabras_clave', $data['palabras_clave']);
        $stmt->bindParam(':numero_registro', $data['numero_registro']);
        $stmt->bindParam(':fecha_titulacion', $data['fecha_titulacion']);
        $stmt->bindParam(':area_id', $data['area_id']);
        $stmt->bindParam(':id', $id);
        
        if (!empty($data['archivo_pdf'])) {
            $stmt->bindParam(':archivo_pdf', $data['archivo_pdf']);
        }
        
        return $stmt->execute();
    }

    /**
     * Eliminar trabajo
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Reorganizar IDs de trabajos para que sean consecutivos
     */
    public function reorganizeIds() {
        try {
            // Llamar al procedimiento almacenado
            $query = "CALL reorganize_trabajo_ids()";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute();
        } catch (PDOException $e) {
            // Si el procedimiento no existe, reorganizar manualmente
            return $this->reorganizeIdsManual();
        }
    }

    /**
     * Método alternativo para reorganizar IDs sin procedimiento almacenado
     */
    private function reorganizeIdsManual() {
        try {
            // Desactivar verificación de claves foráneas
            $this->conn->exec("SET FOREIGN_KEY_CHECKS = 0");
            
            // Obtener todos los trabajos ordenados por ID
            $query = "SELECT id FROM " . $this->table . " ORDER BY id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $trabajos = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Reorganizar IDs
            $newId = 1;
            foreach ($trabajos as $oldId) {
                if ($oldId != $newId) {
                    // Actualizar trabajo con ID temporal para evitar conflictos
                    $tempId = $oldId + 100000;
                    
                    // Actualizar trabajo
                    $this->conn->exec("UPDATE trabajos SET id = $tempId WHERE id = $oldId");
                    
                    // Actualizar relaciones
                    $this->conn->exec("UPDATE trabajo_autor SET trabajo_id = $tempId WHERE trabajo_id = $oldId");
                    $this->conn->exec("UPDATE trabajo_director SET trabajo_id = $tempId WHERE trabajo_id = $oldId");
                    
                    // Actualizar a ID final
                    $this->conn->exec("UPDATE trabajos SET id = $newId WHERE id = $tempId");
                    $this->conn->exec("UPDATE trabajo_autor SET trabajo_id = $newId WHERE trabajo_id = $tempId");
                    $this->conn->exec("UPDATE trabajo_director SET trabajo_id = $newId WHERE trabajo_id = $tempId");
                }
                $newId++;
            }
            
            // Resetear auto_increment
            $this->conn->exec("ALTER TABLE trabajos AUTO_INCREMENT = $newId");
            
            // Reactivar verificación de claves foráneas
            $this->conn->exec("SET FOREIGN_KEY_CHECKS = 1");
            
            return true;
        } catch (PDOException $e) {
            $this->conn->exec("SET FOREIGN_KEY_CHECKS = 1");
            return false;
        }
    }

    /**
     * Obtener autores de un trabajo
     */
    public function getAutores($trabajo_id) {
        $query = "SELECT a.*, c.nombre as carrera_nombre 
                  FROM autores a
                  INNER JOIN trabajo_autor ta ON a.id = ta.autor_id
                  LEFT JOIN carreras c ON a.carrera_id = c.id
                  WHERE ta.trabajo_id = :trabajo_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trabajo_id', $trabajo_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Obtener directores de un trabajo
     */
    public function getDirectores($trabajo_id) {
        $query = "SELECT d.*, td.tipo 
                  FROM directores d
                  INNER JOIN trabajo_director td ON d.id = td.director_id
                  WHERE td.trabajo_id = :trabajo_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trabajo_id', $trabajo_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Asociar autor con trabajo
     */
    public function addAutor($trabajo_id, $autor_id) {
        $query = "INSERT IGNORE INTO trabajo_autor (trabajo_id, autor_id) VALUES (:trabajo_id, :autor_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trabajo_id', $trabajo_id);
        $stmt->bindParam(':autor_id', $autor_id);
        return $stmt->execute();
    }

    /**
     * Asociar director con trabajo
     */
    public function addDirector($trabajo_id, $director_id, $tipo = 'director') {
        $query = "INSERT IGNORE INTO trabajo_director (trabajo_id, director_id, tipo) VALUES (:trabajo_id, :director_id, :tipo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trabajo_id', $trabajo_id);
        $stmt->bindParam(':director_id', $director_id);
        $stmt->bindParam(':tipo', $tipo);
        return $stmt->execute();
    }

    /**
     * Eliminar autores de un trabajo
     */
    public function removeAutores($trabajo_id) {
        $query = "DELETE FROM trabajo_autor WHERE trabajo_id = :trabajo_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trabajo_id', $trabajo_id);
        return $stmt->execute();
    }

    /**
     * Eliminar directores de un trabajo
     */
    public function removeDirectores($trabajo_id) {
        $query = "DELETE FROM trabajo_director WHERE trabajo_id = :trabajo_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trabajo_id', $trabajo_id);
        return $stmt->execute();
    }
}
?>
