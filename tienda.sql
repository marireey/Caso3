CREATE DATABASE tienda;
USE tienda;

CREATE TABLE productos (
	id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nombre VARCHAR(30) NOT NULL,
    precio FLOAT NOT NULL,
    descripcion VARCHAR(200)
);

INSERT INTO productos (nombre, precio, descripcion) VALUES
('Laptop Lenovo IdeaPad', 12999.99, 'Laptop con procesador AMD Ryzen 5, 8GB RAM, 512GB SSD'),
('Mouse Logitech M185', 299.00, 'Mouse inalámbrico compacto y ergonómico'),
('Monitor Samsung 24"', 3499.50, 'Monitor LED Full HD de 24 pulgadas'),
('Teclado mecánico Redragon', 899.90, 'Teclado mecánico retroiluminado con switches rojos'),
('Audífonos Sony WH-CH520', 1199.00, 'Audífonos inalámbricos con Bluetooth y micrófono'),
('Impresora HP DeskJet 2775', 1899.00, 'Multifuncional con Wi-Fi, impresión, escaneo y copiado'),
('Disco duro externo 1TB', 1299.00, 'Disco duro portátil USB 3.0 de 1TB'),
('Smartphone Xiaomi Redmi 12', 3999.00, 'Teléfono con pantalla de 6.79", 128GB ROM, 4GB RAM'),
('Cargador portátil 10000mAh', 499.00, 'Power bank con doble salida USB y carga rápida'),
('Cámara web Logitech C920', 1599.00, 'Cámara HD 1080p con micrófono integrado para videollamadas');


CREATE TABLE empleados (
	usuario VARCHAR(30) PRIMARY KEY NOT NULL,
    contra VARCHAR(30) NOT NULL
);

SELECT * FROM empleados;

INSERT INTO empleados VALUES ('ABC', 'abc');