CREATE DATABASE IF NOT EXISTS multimedia_2;
USE multimedia_2;

CREATE TABLE IF NOT EXISTS assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT NOT NULL, -- dalam bytes
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);