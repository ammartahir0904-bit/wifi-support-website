CREATE DATABASE IF NOT EXISTS netfix_db;
USE netfix_db;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password_hash VARCHAR(255),
    whatsapp_number VARCHAR(20),
    role ENUM('customer','technician','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day_of_week INT,
    start_time TIME,
    end_time TIME,
    max_bookings INT DEFAULT 1
);
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service VARCHAR(100),
    scheduled_time DATETIME,
    meet_link VARCHAR(255),
    status ENUM('pending','confirmed','meeting_sent','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
INSERT INTO users (name,email,password_hash,role) VALUES ('Admin','admin@netfixpro.pk','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');
-- password: admin123