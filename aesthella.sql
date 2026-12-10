CREATE DATABASE IF NOT EXISTS aesthella CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE aesthella;
CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 phone VARCHAR(20) NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('admin','user') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dresses(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, type ENUM('Dress','Gown') NOT NULL,
 occasion VARCHAR(40) NOT NULL, size VARCHAR(10) NOT NULL, color VARCHAR(40) NOT NULL,
 price_per_day DECIMAL(10,2) NOT NULL, deposit DECIMAL(10,2) NOT NULL DEFAULT 0, description TEXT,
 photo VARCHAR(80) NOT NULL, worn_photo VARCHAR(80) NULL, status ENUM('available','hidden') NOT NULL DEFAULT 'available',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS rentals(
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, dress_id INT NOT NULL,
 start_date DATE NOT NULL, end_date DATE NOT NULL, days INT NOT NULL, total DECIMAL(10,2) NOT NULL, deposit DECIMAL(10,2) NOT NULL,
 payment_method VARCHAR(20) NOT NULL, payment_status ENUM('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
 status ENUM('pending','approved','picked_up','returned','rejected','cancelled') NOT NULL DEFAULT 'pending',
 notes VARCHAR(255) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(dress_id) REFERENCES dresses(id)) ENGINE=InnoDB;
