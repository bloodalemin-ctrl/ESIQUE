-- Base de datos para el Catálogo de Trabajos Terminales ESIQIE
CREATE DATABASE IF NOT EXISTS esiqie_catalogo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE esiqie_catalogo;

-- Tabla de usuarios administradores
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    email_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(64),
    reset_token VARCHAR(64),
    reset_token_expiry DATETIME,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de carreras
CREATE TABLE IF NOT EXISTS carreras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    codigo VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de áreas de conocimiento
CREATE TABLE IF NOT EXISTS areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla principal de trabajos terminales
CREATE TABLE IF NOT EXISTS trabajos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(500) NOT NULL,
    resumen TEXT NOT NULL,
    palabras_clave TEXT,
    numero_registro VARCHAR(100) NOT NULL,
    fecha_titulacion DATE NOT NULL,
    archivo_pdf VARCHAR(255) NOT NULL,
    area_id INT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de autores
CREATE TABLE IF NOT EXISTS autores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    boleta VARCHAR(20),
    carrera_id INT,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla intermedia trabajo-autor (muchos a muchos)
CREATE TABLE IF NOT EXISTS trabajo_autor (
    trabajo_id INT NOT NULL,
    autor_id INT NOT NULL,
    PRIMARY KEY (trabajo_id, autor_id),
    FOREIGN KEY (trabajo_id) REFERENCES trabajos(id) ON DELETE CASCADE,
    FOREIGN KEY (autor_id) REFERENCES autores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de directores
CREATE TABLE IF NOT EXISTS directores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    grado_academico VARCHAR(50),
    email VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla intermedia trabajo-director (muchos a muchos)
CREATE TABLE IF NOT EXISTS trabajo_director (
    trabajo_id INT NOT NULL,
    director_id INT NOT NULL,
    tipo ENUM('director', 'codirector') DEFAULT 'director',
    PRIMARY KEY (trabajo_id, director_id),
    FOREIGN KEY (trabajo_id) REFERENCES trabajos(id) ON DELETE CASCADE,
    FOREIGN KEY (director_id) REFERENCES directores(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos iniciales

-- Usuario administrador por defecto (email verificado). Contraseña inicial: admin123 (cambiarla al primer acceso)
INSERT INTO usuarios (username, password, nombre, email, email_verified) VALUES
('admin', '$2y$10$NMZ8r22koB6Uk1uPSrkLvuKvU6FYZnaoWSMzK7TVudRsOPxGPIFVW', 'Administrador', 'admin@esiqie.ipn.mx', TRUE);

-- Carreras de ESIQIE
INSERT INTO carreras (nombre, codigo) VALUES
('Ingeniería Química Industrial', 'IQI'),
('Ingeniería Química Petrolera', 'IQP'),
('Ingeniería en Metalurgia y Materiales', 'IMM');

-- Áreas de conocimiento
INSERT INTO areas (nombre, descripcion) VALUES
('Procesos Químicos', 'Investigación en procesos de la industria química'),
('Petroquímica', 'Estudios relacionados con la industria petrolera'),
('Metalurgia', 'Investigación en materiales metálicos'),
('Polímeros', 'Investigación en materiales poliméricos'),
('Biotecnología', 'Aplicaciones biotecnológicas'),
('Ambiental', 'Ingeniería ambiental y sustentabilidad'),
('Energía', 'Energías renovables y eficiencia energética'),
('Simulación y Control', 'Modelado y control de procesos');

-- Crear índices para mejorar el rendimiento de búsquedas
CREATE INDEX idx_trabajos_titulo ON trabajos(titulo);
CREATE INDEX idx_trabajos_fecha ON trabajos(fecha_titulacion);
CREATE INDEX idx_autores_nombre ON autores(nombre);
CREATE INDEX idx_autores_boleta ON autores(boleta);
CREATE INDEX idx_directores_nombre ON directores(nombre);