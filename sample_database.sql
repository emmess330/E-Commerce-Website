-- Sample database for E-Commerce Website
CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;

-- Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO categories (name) VALUES
('Smartphones'),
('Laptops'),
('Tablets'),
('Smart Home Devices'),
('Headphones and Earbuds'),
('Cameras'),
('Gaming Consoles');

-- Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    featured TINYINT(1) DEFAULT 0,
    description TEXT,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO products (name, category_id, price, image, featured, description) VALUES
('iPhone 15 Pro', 1, 999.99, 'iphone15pro.jpg', 1, 'Latest Apple smartphone with advanced features.'),
('Samsung Galaxy S23', 1, 899.99, 'galaxys23.jpg', 1, 'Flagship Samsung smartphone.'),
('Dell XPS 13', 2, 1199.99, 'dellxps13.jpg', 1, 'Premium ultrabook laptop.'),
('Sony WH-1000XM5', 5, 349.99, 'sonywh1000xm5.jpg', 1, 'Industry-leading noise cancelling headphones.'); 