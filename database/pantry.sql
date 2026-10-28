CREATE DATABASE IF NOT EXISTS pantry
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE pantry;

-- ============================================================
-- USUARIOS
-- ============================================================

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- PRODUCTOS
-- ============================================================

CREATE TABLE productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,

    nombre VARCHAR(150) NOT NULL,
    categoria ENUM('alimentos', 'limpieza', 'higiene') NOT NULL,

    -- Productos normales: cantidad en unidades.
    -- Productos con sensor: cantidad queda NULL.
    cantidad INT UNSIGNED DEFAULT NULL,

    fecha_adquisicion DATE NOT NULL,
    fecha_vencimiento DATE DEFAULT NULL,
    notas TEXT DEFAULT NULL,

    -- Indica si el producto utiliza un sensor.
    es_sensor BOOLEAN NOT NULL DEFAULT FALSE,

    -- Datos utilizados únicamente por productos con sensor.
    sensor_id INT UNSIGNED DEFAULT NULL,
    peso_actual DECIMAL(10,2) DEFAULT NULL,
    peso_minimo DECIMAL(10,2) DEFAULT NULL,

    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_productos_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ============================================================
-- SENSORES
-- ============================================================

CREATE TABLE sensores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,

    identificador VARCHAR(100) NOT NULL,
    nombre VARCHAR(100) NOT NULL,

    estado ENUM('conectado', 'desconectado') NOT NULL
        DEFAULT 'desconectado',

    ultima_medicion DECIMAL(10,2) DEFAULT NULL,
    fecha_ultima_medicion DATETIME DEFAULT NULL,

    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_sensor_usuario_identificador
        UNIQUE (usuario_id, identificador),

    CONSTRAINT fk_sensores_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ============================================================
-- HISTORIAL
-- ============================================================

CREATE TABLE historial (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,

    -- Conservamos únicamente la información necesaria
    -- para identificar qué producto se agotó.
    nombre_producto VARCHAR(150) NOT NULL,

    categoria ENUM('alimentos', 'limpieza', 'higiene') NOT NULL,

    motivo ENUM('agotado') NOT NULL DEFAULT 'agotado',

    fecha_agotado DATE NOT NULL,

    CONSTRAINT fk_historial_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ============================================================
-- NOTAS
-- ============================================================

CREATE TABLE notas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,

    titulo VARCHAR(150) NOT NULL,
    contenido TEXT NOT NULL,

    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_notas_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ============================================================
-- RELACIÓN PRODUCTOS - SENSORES
-- ============================================================

ALTER TABLE productos
ADD CONSTRAINT fk_productos_sensor
    FOREIGN KEY (sensor_id)
    REFERENCES sensores(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE;
