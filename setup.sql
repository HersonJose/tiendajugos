-- ============================================
-- JUICE STORE - Base de Datos
-- Practica SQL Injection - Entorno Controlado
-- ============================================

CREATE DATABASE IF NOT EXISTS juice_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE juice_store;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100),
    image_url VARCHAR(300),
    stock INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de reseñas
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_email VARCHAR(150),
    comment TEXT,
    rating INT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Tabla de tarjetas (datos sensibles para demo)
CREATE TABLE IF NOT EXISTS credit_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    card_number VARCHAR(20),
    card_holder VARCHAR(100),
    expiry VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- DATOS DE EJEMPLO
-- ============================================

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@juice-store.com', 'admin123', 'admin'),
('maria_garcia', 'maria@gmail.com', 'pass1234', 'customer'),
('carlos_lopez', 'carlos@hotmail.com', 'carlos99', 'customer'),
('ana_flores', 'ana@yahoo.com', 'anaflores', 'customer'),
('pedro_rios', 'pedro@gmail.com', 'pedro2024', 'customer');

INSERT INTO products (name, description, price, category, image_url, stock) VALUES
('Apple Juice 1000ml', 'El clasico de todos los tiempos. 100% natural.', 1.99, 'juices', 'https://cdn-icons-png.flaticon.com/512/2553/2553691.png', 150),
('Apple Pomace', 'Residuo de manzana premium para recetas.', 0.89, 'organic', 'https://cdn-icons-png.flaticon.com/512/2553/2553651.png', 80),
('Banana Juice', 'Jugo de banana cremoso y nutritivo.', 1.99, 'juices', 'https://cdn-icons-png.flaticon.com/512/2553/2553615.png', 120),
('Best Juice Shop Smoothie', 'El smoothie estrella de la casa.', 2.49, 'smoothies', 'https://cdn-icons-png.flaticon.com/512/2553/2553689.png', 60),
('Carrot Juice', 'Rico en vitamina A. Fresco y natural.', 2.29, 'juices', 'https://cdn-icons-png.flaticon.com/512/2553/2553617.png', 90),
('Green Smoothie', 'Mezcla de espinaca, manzana y jengibre.', 2.99, 'smoothies', 'https://cdn-icons-png.flaticon.com/512/2553/2553679.png', 45),
('Lemon Juice', 'Limonada natural exprimida al momento.', 1.49, 'juices', 'https://cdn-icons-png.flaticon.com/512/2553/2553621.png', 200),
('Orange Juice', 'Jugo de naranja recien exprimido.', 1.79, 'juices', 'https://cdn-icons-png.flaticon.com/512/2553/2553623.png', 180);

INSERT INTO reviews (product_id, user_email, comment, rating) VALUES
(1, 'admin@juice-store.com', 'One of my favorites!', 5),
(1, 'maria@gmail.com', 'Delicioso y refrescante', 5),
(1, 'carlos@hotmail.com', 'Muy bueno, lo recomiendo', 4),
(2, 'ana@yahoo.com', 'Excelente calidad', 5),
(3, 'pedro@gmail.com', 'Me encanta el sabor', 5);

INSERT INTO credit_cards (user_id, card_number, card_holder, expiry) VALUES
(1, '4532-1234-5678-9010', 'ADMIN USER', '12/27'),
(2, '4916-5678-1234-0987', 'MARIA GARCIA', '08/26'),
(3, '5425-2334-3010-9903', 'CARLOS LOPEZ', '03/25');
