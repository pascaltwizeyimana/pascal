CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, category, quantity, price)
VALUES 
('Basketball', 'Ball', 50, 25.00),
('Jersey', 'Clothing', 20, 40.00),
('Shoes', 'Footwear', 15, 120.00);
