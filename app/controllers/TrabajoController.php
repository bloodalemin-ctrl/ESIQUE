<?php
/**
 * Controlador de Trabajos Terminales
 */

require_once __DIR__ . '/../models/Trabajo.php';
require_once __DIR__ . '/../models/Autor.php';
require_once __DIR__ . '/../models/Director.php';
require_once __DIR__ . '/../models/Area.php';
require_once __DIR__ . '/../models/Carrera.php';

class TrabajoController {
    private $trabajoModel;
    private $autorModel;
    private $directorModel;
    private $areaModel;
    private $carreraModel;

    public function __construct() {
        $this->trabajoModel = new Trabajo();
        $this->autorModel = new Autor();
        $this->directorModel = new Director();
        $this->areaModel = new Area();
        $this->carreraModel = new Carrera();
    }

    /**
     * Listar todos los trabajos
     */
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $trabajos = $this->trabajoModel->getAll($page);
        $total = $this->trabajoModel->count();
        $totalPages = ceil($total / 12);
        
        require_once __DIR__ . '/../views/index.php';
    }

    /**
     * Ver detalle de un trabajo
     */
    public function view($id) {
        $trabajo = $this->trabajoModel->getById($id);
        
        if (!$trabajo) {
            header('Location: index.php');
            exit;
        }
        
        require_once __DIR__ . '/../views/detalle.php';
    }

    /**
     * Búsqueda avanzada
     */
    public function search() {
        $params = [
            'busqueda' => isset($_GET['q']) ? $_GET['q'] : '',
            'autor' => isset($_GET['autor']) ? $_GET['autor'] : '',
            'director' => isset($_GET['director']) ? $_GET['director'] : '',
            'area' => isset($_GET['area']) ? $_GET['area'] : '',
            'anio' => isset($_GET['anio']) ? $_GET['anio'] : ''
        ];
        
        $trabajos = $this->trabajoModel->search($params);
        $areas = $this->areaModel->getAll();
        
        require_once __DIR__ . '/../views/busqueda.php';
    }

    /**
     * Descargar PDF
     */
    public function download($id) {
        $trabajo = $this->trabajoModel->getById($id);
        
        if (!$trabajo) {
            die('Archivo no encontrado');
        }
        
        $filepath = __DIR__ . '/../../uploads/' . $trabajo['archivo_pdf'];
        
        if (file_exists($filepath)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        } else {
            die('Archivo no encontrado');
        }
    }

    /**
     * Formulario de crear trabajo
     */
    public function create() {
        $this->checkAuth();
        
        $areas = $this->areaModel->getAll();
        $carreras = $this->carreraModel->getAll();
        
        require_once __DIR__ . '/../views/admin/form.php';
    }

    /**
     * Guardar nuevo trabajo
     */
    public function store() {
        $this->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: admin.php');
            exit;
        }
        
        $this->checkPostSize('admin.php?action=create');
        
        // Validar datos
        $errors = $this->validateTrabajo($_POST);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: admin.php?action=create');
            exit;
        }
        
        // Procesar archivo PDF
        $pdfFilename = $this->uploadPDF($_FILES['archivo_pdf']);
        
        if (!$pdfFilename) {
            $_SESSION['errors'] = [$this->uploadError ?: 'El archivo PDF es obligatorio'];
            header('Location: admin.php?action=create');
            exit;
        }
        
        // Crear trabajo
        $trabajoData = [
            'titulo' => $this->toTitleCase($_POST['titulo']),
            'resumen' => $_POST['resumen'],
            'palabras_clave' => $_POST['palabras_clave'] ?? '',
            'numero_registro' => strtoupper(trim($_POST['numero_registro'] ?? '')),
            'fecha_titulacion' => $_POST['fecha_titulacion'],
            'archivo_pdf' => $pdfFilename,
            'area_id' => $this->resolveAreaId($_POST)
        ];
        
        $trabajoId = $this->trabajoModel->create($trabajoData);
        
        if ($trabajoId) {
            // Limpiar relaciones existentes por si acaso (seguridad adicional)
            $this->trabajoModel->removeAutores($trabajoId);
            $this->trabajoModel->removeDirectores($trabajoId);
            
            // Procesar autores
            $this->processAutores($trabajoId, $_POST);
            
            // Procesar directores
            $this->processDirectores($trabajoId, $_POST);
            
            $_SESSION['success'] = 'Trabajo registrado exitosamente';
        } else {
            $_SESSION['errors'] = ['Error al registrar el trabajo'];
        }
        
        header('Location: admin.php');
        exit;
    }

    /**
     * Formulario de editar trabajo
     */
    public function edit($id) {
        $this->checkAuth();
        
        $trabajo = $this->trabajoModel->getById($id);
        
        if (!$trabajo) {
            header('Location: admin.php');
            exit;
        }
        
        $areas = $this->areaModel->getAll();
        $carreras = $this->carreraModel->getAll();
        
        require_once __DIR__ . '/../views/admin/form.php';
    }

    /**
     * Actualizar trabajo
     */
    public function update($id) {
        $this->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: admin.php');
            exit;
        }
        
        $this->checkPostSize('admin.php?action=edit&id=' . $id);
        
        // Validar datos
        $errors = $this->validateTrabajo($_POST);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: admin.php?action=edit&id=' . $id);
            exit;
        }
        
        // Procesar nuevo PDF si se subió
        $pdfFilename = '';
        if (isset($_FILES['archivo_pdf']) && $_FILES['archivo_pdf']['error'] != UPLOAD_ERR_NO_FILE) {
            $pdfFilename = $this->uploadPDF($_FILES['archivo_pdf']);
            if (!$pdfFilename) {
                $_SESSION['errors'] = [$this->uploadError ?: 'No se pudo guardar el archivo PDF'];
                header('Location: admin.php?action=edit&id=' . $id);
                exit;
            }
        }
        
        // Actualizar trabajo
        $trabajoData = [
            'titulo' => $this->toTitleCase($_POST['titulo']),
            'resumen' => $_POST['resumen'],
            'palabras_clave' => $_POST['palabras_clave'] ?? '',
            'numero_registro' => strtoupper(trim($_POST['numero_registro'] ?? '')),
            'fecha_titulacion' => $_POST['fecha_titulacion'],
            'area_id' => $this->resolveAreaId($_POST)
        ];
        
        if ($pdfFilename) {
            $trabajoData['archivo_pdf'] = $pdfFilename;
        }
        
        if ($this->trabajoModel->update($id, $trabajoData)) {
            // Eliminar relaciones anteriores
            $this->trabajoModel->removeAutores($id);
            $this->trabajoModel->removeDirectores($id);
            
            // Procesar autores
            $this->processAutores($id, $_POST);
            
            // Procesar directores
            $this->processDirectores($id, $_POST);
            
            $_SESSION['success'] = 'Trabajo actualizado exitosamente';
        } else {
            $_SESSION['errors'] = ['Error al actualizar el trabajo'];
        }
        
        header('Location: admin.php');
        exit;
    }

    /**
     * Eliminar trabajo
     */
    public function delete($id) {
        $this->checkAuth();
        
        // Las relaciones se eliminan automáticamente mediante ON DELETE CASCADE.
        // No se deben renumerar los IDs: son identificadores permanentes.
        $trabajoActual = $this->trabajoModel->getById($id);
        
        if ($this->trabajoModel->delete($id)) {
            $this->deletePDF($trabajoActual['archivo_pdf'] ?? '');
            $_SESSION['success'] = 'Trabajo eliminado exitosamente';
        } else {
            $_SESSION['errors'] = ['Error al eliminar el trabajo'];
        }
        
        header('Location: admin.php');
        exit;
    }

    /**
     * Validar datos del trabajo
     */
    private function validateTrabajo($data) {
        $errors = [];
        
        if (empty($data['titulo'])) {
            $errors[] = 'El título es obligatorio';
        }
        
        if (empty($data['resumen'])) {
            $errors[] = 'El resumen es obligatorio';
        }
        
        if (empty($data['numero_registro'])) {
            $errors[] = 'El número de registro es obligatorio';
        }
        
        if (empty($data['fecha_titulacion'])) {
            $errors[] = 'La fecha de titulación es obligatoria';
        } else {
            $fecha = DateTime::createFromFormat('Y-m-d', $data['fecha_titulacion']);
            if (!$fecha || $fecha->format('Y-m-d') !== $data['fecha_titulacion']) {
                $errors[] = 'La fecha de titulación no tiene un formato válido';
            }
        }

        if (isset($data['numero_registro']) && strlen(trim($data['numero_registro'])) > 100) {
            $errors[] = 'El número de registro no debe superar 100 caracteres';
        }

        return $errors;
    }

    /**
     * Subir archivo PDF
     */
    private $uploadError = '';

    private function uploadPDF($file) {
        $this->uploadError = '';
        if (!is_array($file) || !isset($file['error'])) {
            return false;
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $this->uploadError = 'El PDF supera el tamaño máximo permitido por el servidor (upload_max_filesize = '
                . ini_get('upload_max_filesize') . '). Aumenta el límite en PHP o reduce el archivo.';
            return false;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Limitar tamaño a 20 MB.
        $maxSize = 20 * 1024 * 1024;
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name']) ||
            !isset($file['size']) || $file['size'] <= 0 || $file['size'] > $maxSize) {
            $this->uploadError = 'El PDF está vacío o supera el máximo de 20 MB.';
            return false;
        }

        // No confiar en el MIME enviado por el navegador.
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        if ($mimeType !== 'application/pdf') {
            $this->uploadError = 'El archivo debe ser un PDF válido.';
            return false;
        }

        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            error_log('No fue posible crear el directorio uploads.');
            return false;
        }
        if (!is_writable($uploadDir)) {
            error_log('El directorio uploads no tiene permisos de escritura.');
            return false;
        }

        // Nombre generado por el servidor para evitar rutas y nombres peligrosos.
        $filename = bin2hex(random_bytes(16)) . '.pdf';
        $targetPath = $uploadDir . $filename;

        return move_uploaded_file($file['tmp_name'], $targetPath) ? $filename : false;
    }

    /**
     * Procesar autores del formulario
     */
    private function processAutores($trabajoId, $data) {
        // Cache para carreras creadas en esta operación (evita duplicados)
        $carrerasCreadas = [];
        
        if (isset($data['autores_nombres']) && is_array($data['autores_nombres'])) {
            foreach ($data['autores_nombres'] as $key => $nombres) {
                if (!empty($nombres)) {
                    // Obtener apellidos
                    $apellidos = isset($data['autores_apellidos'][$key]) ? trim($data['autores_apellidos'][$key]) : '';
                    
                    // Obtener boleta
                    $boleta = isset($data['autores_boleta'][$key]) ? trim($data['autores_boleta'][$key]) : '';
                    
                    // Manejar carrera personalizada
                    $carreraId = isset($data['autores_carrera'][$key]) ? $data['autores_carrera'][$key] : null;
                    
                    if ($carreraId === 'otra' && !empty($data['autores_carrera_otra'][$key])) {
                        $nombreCarrera = trim($data['autores_carrera_otra'][$key]);
                        
                        // Verificar si ya fue creada en esta operación
                        if (isset($carrerasCreadas[$nombreCarrera])) {
                            $carreraId = $carrerasCreadas[$nombreCarrera];
                        } else {
                            // Buscar si ya existe en la BD
                            $carreraExistente = $this->carreraModel->findByNombre($nombreCarrera);
                            
                            if ($carreraExistente) {
                                $carreraId = $carreraExistente['id'];
                            } else {
                                // Crear nueva carrera
                                $nuevaCarrera = [
                                    'nombre' => $nombreCarrera,
                                    'codigo' => strtoupper(substr($nombreCarrera, 0, 3))
                                ];
                                $carreraId = $this->carreraModel->create($nuevaCarrera);
                            }
                            
                            // Guardar en cache para esta operación
                            $carrerasCreadas[$nombreCarrera] = $carreraId;
                        }
                    }
                    
                    // Preparar datos del autor
                    $autorData = [
                        'nombre' => trim($nombres),
                        'apellidos' => $apellidos,
                        'boleta' => $boleta,
                        'carrera_id' => $carreraId
                    ];
                    
                    // Buscar o crear autor y asociarlo con el trabajo
                    $autorId = $this->autorModel->findOrCreate($autorData);
                    if ($autorId) {
                        $this->trabajoModel->addAutor($trabajoId, $autorId);
                    }
                }
            }
        }
    }

    /**
     * Procesar directores del formulario
     */
    private function processDirectores($trabajoId, $data) {
        if (isset($data['directores_nombre']) && is_array($data['directores_nombre'])) {
            foreach ($data['directores_nombre'] as $key => $nombre) {
                if (!empty($nombre)) {
                    $directorData = [
                        'nombre' => $nombre,
                        'grado_academico' => '',
                        'email' => $data['directores_email'][$key] ?? ''
                    ];
                    
                    $directorId = $this->directorModel->findOrCreate($directorData);
                    $tipo = $data['directores_tipo'][$key] ?? 'director';
                    $this->trabajoModel->addDirector($trabajoId, $directorId, $tipo);
                }
            }
        }
    }

    /**
     * Convertir texto a formato oración (solo primera letra mayúscula)
     * Si el texto está completamente en mayúsculas, lo convierte con solo la primera letra en mayúscula
     */
    private function toTitleCase($text) {
        // Verificar si el texto está completamente en mayúsculas
        if ($text === mb_strtoupper($text, 'UTF-8')) {
            // Convertir todo a minúsculas
            $text = mb_strtolower($text, 'UTF-8');
            
            // Poner en mayúscula solo la primera letra
            $firstChar = mb_substr($text, 0, 1, 'UTF-8');
            $rest = mb_substr($text, 1, null, 'UTF-8');
            
            return mb_strtoupper($firstChar, 'UTF-8') . $rest;
        }
        
        // Si no está en mayúsculas, devolver sin cambios
        return $text;
    }

    /**
     * Verificar autenticación
     */
    /**
     * Obtener un area_id válido del formulario (o null)
     */
    private function resolveAreaId($data) {
        $areaId = isset($data['area_id']) ? (int)$data['area_id'] : 0;
        if ($areaId > 0 && $this->areaModel->getById($areaId)) {
            return $areaId;
        }
        return null;
    }

    /**
     * Detectar petición que excede post_max_size (PHP descarta $_POST y $_FILES)
     */
    private function checkPostSize($redirect) {
        if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $_SESSION['errors'] = ['El envío supera el tamaño máximo permitido por el servidor (post_max_size = '
                . ini_get('post_max_size') . ').'];
            header('Location: ' . $redirect);
            exit;
        }
    }

    /**
     * Eliminar un PDF de uploads/ (solo nombres simples dentro de la carpeta)
     */
    private function deletePDF($filename) {
        $filename = basename((string)$filename);
        if ($filename === '') {
            return;
        }
        $path = __DIR__ . '/../../uploads/' . $filename;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }
    }
}
?>
