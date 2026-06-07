-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sistema_universitario;
USE sistema_universitario;

-- Tabla usuarios (autenticación)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_cuenta VARCHAR(20) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    tipo ENUM('estudiante', 'admin') DEFAULT 'estudiante',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla estudiantes (datos personales)
CREATE TABLE estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    correo_institucional VARCHAR(100) NOT NULL,
    carrera_id INT,
    fecha_nacimiento DATE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabla carreras
CREATE TABLE carreras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla clases
CREATE TABLE clases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    uv INT DEFAULT 3,
    cupos INT NOT NULL,
    horario VARCHAR(100),
    docente VARCHAR(100),
    carrera_id INT,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id)
);

-- Tabla matriculas
CREATE TABLE matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    clase_id INT NOT NULL,
    periodo VARCHAR(10) NOT NULL,  -- ej: '2025-1'
    fecha_matricula DATE,
    estado ENUM('activa', 'cancelada') DEFAULT 'activa',
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id),
    FOREIGN KEY (clase_id) REFERENCES clases(id)
);

-- Tabla historial_academico
CREATE TABLE historial_academico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    clase_id INT NOT NULL,
    periodo VARCHAR(10),
    calificacion DECIMAL(4,2),
    estado ENUM('Aprobado', 'Reprobado', 'Cursando') DEFAULT 'Cursando',
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id),
    FOREIGN KEY (clase_id) REFERENCES clases(id)
);

-- Tabla calificaciones (por período)
CREATE TABLE calificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula_id INT NOT NULL,
    parcial1 DECIMAL(4,2),
    parcial2 DECIMAL(4,2),
    parcial3 DECIMAL(4,2),
    nota_final DECIMAL(4,2),
    FOREIGN KEY (matricula_id) REFERENCES matriculas(id)
);

-- Tabla solicitudes
CREATE TABLE solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    tipo_solicitud ENUM('Cambio de carrera', 'Cambio de centro', 'Certificación', 'Reposición de examen') NOT NULL,
    descripcion TEXT,
    estado ENUM('Pendiente', 'Aprobada', 'Rechazada') DEFAULT 'Pendiente',
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id)
);

-- =====================================================
-- DATOS DE EJEMPLO
-- =====================================================

-- Insertar carreras
INSERT INTO carreras (codigo, nombre) VALUES
('ING-SIS', 'Ingeniería en Sistemas'),
('ADM-EMP', 'Administración de Empresas'),
('DER', 'Derecho');

-- Insertar usuarios (contraseña: '123456' hasheada con password_hash)
-- Nota: Estos hashes corresponden a '123456' (para demostración)
INSERT INTO usuarios (numero_cuenta, password_hash, email, tipo) VALUES
('20210001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juan.perez@estudiante.edu', 'estudiante'),
('20210002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maria.gomez@estudiante.edu', 'estudiante'),
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@sistema.edu', 'admin');

-- Insertar estudiantes
INSERT INTO estudiantes (usuario_id, nombre_completo, correo_institucional, carrera_id, fecha_nacimiento) VALUES
(1, 'Juan Pérez López', 'juan.perez@universidad.edu', 1, '2000-05-15'),
(2, 'María Gómez Fernández', 'maria.gomez@universidad.edu', 2, '2001-08-22');

-- Insertar clases
INSERT INTO clases (codigo, nombre, uv, cupos, horario, docente, carrera_id) VALUES
('SIS101', 'Programación I', 4, 30, 'Lunes 8-10, Miércoles 8-10', 'Dr. Carlos Ramírez', 1),
('SIS102', 'Bases de Datos', 4, 25, 'Martes 10-12, Jueves 10-12', 'Mtra. Laura Sánchez', 1),
('ADM201', 'Contabilidad Básica', 3, 35, 'Lunes 14-16, Miércoles 14-16', 'Lic. Roberto Díaz', 2),
('DER101', 'Introducción al Derecho', 3, 40, 'Viernes 8-11', 'Dr. Ana Montes', 3);

-- Insertar matrículas (período actual 2025-1)
INSERT INTO matriculas (estudiante_id, clase_id, periodo, fecha_matricula, estado) VALUES
(1, 1, '2025-1', CURDATE(), 'activa'),
(1, 2, '2025-1', CURDATE(), 'activa'),
(2, 3, '2025-1', CURDATE(), 'activa');

-- Insertar historial académico (períodos anteriores)
INSERT INTO historial_academico (estudiante_id, clase_id, periodo, calificacion, estado) VALUES
(1, 1, '2024-2', 85.5, 'Aprobado'),
(1, 2, '2024-2', 78.0, 'Aprobado'),
(2, 3, '2024-1', 92.0, 'Aprobado');

-- Insertar calificaciones para período actual
INSERT INTO calificaciones (matricula_id, parcial1, parcial2, parcial3, nota_final) VALUES
(1, 80, 85, 90, 85.0),
(2, 70, 75, 80, 75.0),
(3, 95, 92, 94, 93.7);

-- Insertar solicitudes de ejemplo
INSERT INTO solicitudes (estudiante_id, tipo_solicitud, descripcion, estado) VALUES
(1, 'Certificación', 'Solicito certificado de notas para beca', 'Pendiente'),
(2, 'Cambio de carrera', 'Deseo cambiar a Ingeniería en Sistemas', 'Aprobada');