CREATE DATABASE IF NOT EXISTS pasteleria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pasteleria;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  descripcion TEXT,
  categoria VARCHAR(60) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  imagen VARCHAR(255) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero VARCHAR(30) NOT NULL UNIQUE,
  cliente_nombre VARCHAR(100) NOT NULL,
  cliente_telefono VARCHAR(20) NOT NULL,
  fecha_entrega DATE NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  estado ENUM('pendiente','en_preparacion','listo','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pedido_detalle (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  nombre_producto VARCHAR(120) NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  cantidad INT NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);

INSERT INTO productos (nombre, descripcion, categoria, precio) VALUES
('Pastel de chocolate', 'Bizcocho de chocolate con ganache', 'Pasteles', 350.00),
('Pastel de vainilla', 'Con crema batida y fresas', 'Pasteles', 320.00),
('Galletas de mantequilla', 'Docena, decoradas', 'Galletas', 120.00),
('Cupcakes surtidos', 'Paquete de 6 piezas', 'Cupcakes', 150.00),
('Café americano', 'Taza 12 oz', 'Bebidas', 35.00);