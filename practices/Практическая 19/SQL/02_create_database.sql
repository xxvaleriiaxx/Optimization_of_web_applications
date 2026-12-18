-- Fresh dedicated schema only; no DROP.
CREATE DATABASE pr19_shop CHARACTER SET utf8mb4;
USE pr19_shop;
CREATE TABLE categories (category_id INT PRIMARY KEY, category_name VARCHAR(80) NOT NULL) ENGINE=InnoDB;
CREATE TABLE suppliers (supplier_id INT PRIMARY KEY, supplier_name VARCHAR(80) NOT NULL, city VARCHAR(40) NOT NULL) ENGINE=InnoDB;
CREATE TABLE customers (customer_id INT PRIMARY KEY, full_name VARCHAR(80) NOT NULL, email VARCHAR(100) NOT NULL, city VARCHAR(40) NOT NULL, registered_at DATE NOT NULL) ENGINE=InnoDB;
CREATE TABLE products (product_id INT PRIMARY KEY, category_id INT NOT NULL, supplier_id INT NOT NULL, product_name VARCHAR(100) NOT NULL, price DECIMAL(10,2) NOT NULL, stock INT NOT NULL, FOREIGN KEY(category_id) REFERENCES categories(category_id), FOREIGN KEY(supplier_id) REFERENCES suppliers(supplier_id)) ENGINE=InnoDB;
CREATE TABLE orders (order_id INT PRIMARY KEY, customer_id INT NOT NULL, order_date DATETIME NOT NULL, status VARCHAR(16) NOT NULL, total_amount DECIMAL(12,2) NOT NULL, FOREIGN KEY(customer_id) REFERENCES customers(customer_id)) ENGINE=InnoDB;
CREATE TABLE order_items (item_id INT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL, price DECIMAL(10,2) NOT NULL, FOREIGN KEY(order_id) REFERENCES orders(order_id), FOREIGN KEY(product_id) REFERENCES products(product_id)) ENGINE=InnoDB;
CREATE TABLE payments (payment_id INT PRIMARY KEY, order_id INT NOT NULL, payment_date DATETIME NOT NULL, amount DECIMAL(12,2) NOT NULL, FOREIGN KEY(order_id) REFERENCES orders(order_id)) ENGINE=InnoDB;
CREATE TABLE shipments (shipment_id INT PRIMARY KEY, order_id INT NOT NULL, shipped_at DATETIME NOT NULL, delivery_date DATE NOT NULL, status VARCHAR(16) NOT NULL, FOREIGN KEY(order_id) REFERENCES orders(order_id)) ENGINE=InnoDB;