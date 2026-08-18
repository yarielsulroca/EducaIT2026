-- Base: tienda1 (ya existente)
-- Tabla de productos para el CRUD

CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NULL,
    precio DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    imagen_url VARCHAR(255) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_productos_activo (activo),
    INDEX idx_productos_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO productos (nombre, descripcion, precio, stock, imagen_url, activo)
SELECT * FROM (
    SELECT
        'Notebook Pro 14' AS nombre,
        'Notebook liviana para estudio y desarrollo.' AS descripcion,
        899999.00 AS precio,
        8 AS stock,
        'https://picsum.photos/seed/notebook/640/400' AS imagen_url,
        1 AS activo
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM productos LIMIT 1);

INSERT INTO productos (nombre, descripcion, precio, stock, imagen_url, activo)
SELECT 'Auriculares Bluetooth', 'Sonido claro y batería de larga duración.', 45999.00, 25, 'https://picsum.photos/seed/auriculares/640/400', 1
WHERE (SELECT COUNT(*) FROM productos) < 2;

INSERT INTO productos (nombre, descripcion, precio, stock, imagen_url, activo)
SELECT 'Mouse inalámbrico', 'Ergonómico y preciso para uso diario.', 18999.00, 40, 'https://picsum.photos/seed/mouse/640/400', 1
WHERE (SELECT COUNT(*) FROM productos) < 3;
