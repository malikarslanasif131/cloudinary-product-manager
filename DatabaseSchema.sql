CREATE DATABASE cloudinary_products;

USE cloudinary_products;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500),
    video_url VARCHAR(500),
    cloudinary_public_id VARCHAR(255),
    cloudinary_video_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO products (name, description, price) VALUES 
('Sample Product', 'This is a sample product description', 99.99);