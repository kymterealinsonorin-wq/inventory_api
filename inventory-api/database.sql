CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

CREATE TABLE IF NOT EXISTS products (
    id         INT(11)        NOT NULL AUTO_INCREMENT,
    name       VARCHAR(100)   NOT NULL,
    category   VARCHAR(50)    NOT NULL,
    price      DECIMAL(10,2)  NOT NULL,
    stock      INT(11)        NOT NULL DEFAULT 0,
    status     VARCHAR(20)    NOT NULL DEFAULT 'In Stock',
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO products (name, category, price, stock, status) VALUES
('Laptop ASUS VivoBook',   'Electronics',  32000.00, 15,  'In Stock'),
('Mechanical Keyboard',    'Electronics',   2500.00, 30,  'In Stock'),
('Office Chair',           'Furniture',     8500.00,  5,  'Low Stock'),
('Whiteboard Marker Set',  'Supplies',       350.00, 100, 'In Stock'),
('Printer HP LaserJet',    'Electronics',  12000.00,  2,  'Low Stock'),
('Ballpen Box (100pcs)',   'Supplies',       450.00, 200, 'In Stock'),
('Filing Cabinet',         'Furniture',     6500.00,  0,  'Out of Stock'),
('USB Flash Drive 32GB',   'Electronics',    450.00, 50,  'In Stock');
