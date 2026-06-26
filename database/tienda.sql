-- ============================================
-- BASE DE DATOS PARA TIENDA DE BUÑUELOS
-- MANAGUA, NICARAGUA
-- ============================================

-- Eliminar base de datos si existe (opcional)
-- DROP DATABASE IF EXISTS tienda_bunuelos;

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS tienda_bunuelos;
USE tienda_bunuelos;

-- ============================================
-- TABLA: productos
-- ============================================
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL COMMENT 'Precio en Córdobas (NIO)',
    imagen VARCHAR(255) DEFAULT 'default-bunuelo.jpg',
    stock INT DEFAULT 10,
    destacado BOOLEAN DEFAULT FALSE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLA: pedidos
-- ============================================
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT NOT NULL,
    municipio VARCHAR(50) DEFAULT 'Managua',
    barrio VARCHAR(100),
    total DECIMAL(10,2) NOT NULL COMMENT 'Total en Córdobas',
    estado ENUM('pendiente', 'confirmado', 'en_preparacion', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLA: detalle_pedido
-- ============================================
CREATE TABLE IF NOT EXISTS detalle_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL COMMENT 'Precio en Córdobas',
    subtotal DECIMAL(10,2) GENERATED ALWAYS AS (cantidad * precio_unitario) STORED,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- ============================================
-- TABLA: zonas_envio (para Managua)
-- ============================================
CREATE TABLE IF NOT EXISTS zonas_envio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zona VARCHAR(100) NOT NULL,
    costo_envio DECIMAL(10,2) DEFAULT 0 COMMENT 'Costo en Córdobas',
    tiempo_entrega VARCHAR(50)
);

-- Insertar zonas de Managua
INSERT INTO zonas_envio (zona, costo_envio, tiempo_entrega) VALUES
('Centro de Managua', 0, '30-45 minutos'),
('Carretera Masaya', 30, '45-60 minutos'),
('Carretera Norte', 35, '45-60 minutos'),
('Ciudad Sandino', 40, '60-75 minutos'),
('Distrito V', 25, '30-45 minutos'),
('Distrito VI', 30, '45-60 minutos'),
('Villa Fontana', 20, '30-45 minutos'),
('Las Colinas', 20, '30-45 minutos'),
('Bello Horizonte', 25, '30-45 minutos'),
('Altamira', 20, '30-45 minutos');

-- ============================================
-- DATOS DE EJEMPLO (Precios en Córdobas)
-- ============================================

INSERT INTO productos (nombre, descripcion, precio, stock, destacado) VALUES
('Buñuelo Clásico', 'Buñuelo tradicional nicaragüense, crujiente por fuera, suave por dentro, hecho con queso fresco y masa de maíz', 18, 50, 1),
('Buñuelo de Queso', 'Extra queso campesino, más cremoso y delicioso, perfecto para los amantes del queso', 22, 40, 1),
('Buñuelo Relleno de Cajeta', 'Buñuelo esponjoso relleno de cajeta artesanal (dulce de leche nicaragüense)', 28, 30, 1),
('Buñuelo Miniatura (x6)', 'Paquete de 6 buñuelos pequeños, ideales para compartir o para niños', 55, 25, 0),
('Buñuelo Gigante', 'Buñuelo tamaño familiar (15cm diámetro), crujiente por fuera y suave por dentro', 90, 15, 1),
('Buñuelo de Cajeta y Queso', 'Relleno de cajeta y queso, el sabor dulce y salado tradicional', 25, 35, 1),
('Buñuelo Integral', 'Versión saludable con harina integral y queso bajo en grasa', 20, 20, 0),
('Buñuelo con Ajonjolí', 'Cubierto con ajonjolí tostado, un toque crujiente especial', 20, 25, 1);

-- ============================================
-- ÍNDICES PARA MEJOR RENDIMIENTO
-- ============================================
CREATE INDEX idx_productos_destacado ON productos(destacado);
CREATE INDEX idx_pedidos_fecha ON pedidos(fecha);
CREATE INDEX idx_pedidos_estado ON pedidos(estado);

-- ============================================
-- ACTUALIZACIÓN: Añadir tabla de usuarios
-- ============================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    barrio VARCHAR(100),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Agregar usuario_id a la tabla pedidos
ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS usuario_id INT;
ALTER TABLE pedidos ADD FOREIGN KEY (usuario_id) REFERENCES usuarios(id);

-- Insertar usuario de prueba (contraseña: 123456)
INSERT INTO usuarios (nombre, email, password, telefono) VALUES 
('Cliente Prueba', 'cliente@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '8888-1234');