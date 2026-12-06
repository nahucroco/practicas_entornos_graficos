-- Bases de datos para las prácticas 6 y 7.
-- Se puede ejecutar completo desde phpMyAdmin (pestaña SQL) o con:
--   mysql -u root < bases_de_datos.sql

-- ===================== Práctica 6 - Ejercicio 2 =====================
DROP DATABASE IF EXISTS Capitales;
CREATE DATABASE Capitales CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE Capitales;

CREATE TABLE ciudades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ciudad VARCHAR(60) NOT NULL,
  pais VARCHAR(60) NOT NULL,
  habitantes INT NOT NULL,
  superficie DECIMAL(10,2) NOT NULL,
  tieneMetro TINYINT(1) NOT NULL DEFAULT 0
);

INSERT INTO ciudades (id, ciudad, pais, habitantes, superficie, tieneMetro) VALUES
(1, 'México D.F.', 'México', 555666, 23434.34, 1),
(2, 'Barcelona', 'España', 444333, 1111.11, 0),
(3, 'Buenos Aires', 'Argentina', 888111, 333.33, 1),
(4, 'Medellín', 'Colombia', 999222, 888.88, 0),
(5, 'Lima', 'Perú', 999111, 222.22, 0),
(6, 'Caracas', 'Venezuela', 111222, 111.11, 1),
(7, 'Santiago', 'Chile', 777666, 222.22, 1),
(8, 'Antigua', 'Guatemala', 444222, 877.33, 0),
(9, 'Quito', 'Ecuador', 333111, 999.11, 1),
(10, 'La Habana', 'Cuba', 111222, 333.11, 0);

-- ===================== Práctica 7 - Ejercicio 6 =====================
DROP DATABASE IF EXISTS base2;
CREATE DATABASE base2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE base2;

CREATE TABLE alumnos (
  codigo INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  codigocurso INT NOT NULL,
  mail VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO alumnos (nombre, codigocurso, mail) VALUES
('Juan Pérez', 1, 'juan@ejemplo.com'),
('María Gómez', 1, 'maria@ejemplo.com'),
('Lucas Fernández', 2, 'lucas@ejemplo.com'),
('Sofía Martínez', 3, 'sofia@ejemplo.com');

-- ===================== Práctica 7 - Ejercicio 7 =====================
DROP DATABASE IF EXISTS Compras;
CREATE DATABASE Compras CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE Compras;

CREATE TABLE catalogo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto VARCHAR(100) NOT NULL,
  precio DECIMAL(9,2) NOT NULL
);

INSERT INTO catalogo (producto, precio) VALUES
('Cuaderno universitario', 3500.00),
('Lapicera azul', 900.00),
('Mouse óptico', 12000.00),
('Teclado USB', 18500.00),
('Pendrive 64 GB', 9800.00),
('Auriculares', 15250.50);

-- ===================== Práctica 7 - Ejercicio 8 =====================
DROP DATABASE IF EXISTS prueba;
CREATE DATABASE prueba CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE prueba;

CREATE TABLE buscador (
  id INT AUTO_INCREMENT PRIMARY KEY,
  canciones VARCHAR(150) NOT NULL
);

INSERT INTO buscador (canciones) VALUES
('De música ligera - Soda Stereo'),
('Persiana americana - Soda Stereo'),
('Muchacha ojos de papel - Almendra'),
('La balsa - Los Gatos'),
('Rasguña las piedras - Sui Generis'),
('Canción para mi muerte - Sui Generis'),
('Ji ji ji - Patricio Rey y sus Redonditos de Ricota'),
('Mil horas - Los Abuelos de la Nada'),
('Crimen - Gustavo Cerati'),
('Bohemian Rhapsody - Queen'),
('Imagine - John Lennon'),
('Yesterday - The Beatles');
