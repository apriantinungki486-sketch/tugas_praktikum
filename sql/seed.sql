CREATE DATABASE IF NOT EXISTS apiphp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apiphp;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO users(name,email,password_hash,role) VALUES
('Admin','admin@example.com','$2y$10$F4C9bQ0Z1m0b2d7dH/3Gje4d0F1kQv8a0h2u0YqvGk0fQy5cYt2kS','admin');
