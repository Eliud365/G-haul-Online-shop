CREATE DATABASE ghaul_db;
USE ghaul_db;

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL
);

-- Vendors table
CREATE TABLE vendors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500),
    category_id INT,
    vendor_id INT,
    condition ENUM('new', 'excellent', 'good', 'fair') NOT NULL,
    stock_quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (vendor_id) REFERENCES vendors(id)
);

-- Users table (for future cart/user system)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample data
INSERT INTO categories (name, slug) VALUES 
('Tops', 'tops'),
('Dresses', 'dresses'),
('Outerwear', 'outerwear'),
('Activewear', 'activewear'),
('Footwear', 'footwear'),
('Accessories', 'accessories'),
('Bags', 'bags'),
('Jewelry', 'jewelry'),
('Home Decor', 'home-decor'),
('Kitchenware', 'kitchenware');

INSERT INTO vendors (name, description) VALUES 
('Vintage Finch Co.', 'Curated vintage fashion finds'),
('Ecofincoach Used Goods', 'Sustainable recycled fashion'),
('Second Chance Shykes', 'Quality second-hand items'),
('Thrift Hook', 'Affordable thrift treasures'),
('Redefined Treasures', 'Rediscovering beautiful items'),
('The Ugoogle Shop', 'Unique and quirky finds');

INSERT INTO products (name, description, price, image_url, category_id, vendor_id, condition) VALUES 
('Vintage Distressed', 'Beautiful vintage distressed denim jacket', 35.00, 'https://placehold.co/300x300/A5B4FC/3730A3?text=Vintage+Distressed', 3, 1, 'good'),
('Bohemian Recycled Maxi', 'Eco-friendly bohemian style maxi dress', 28.50, 'https://placehold.co/300x300/D1D5DB/1F2937?text=Bohemian+Recycled', 2, 2, 'good'),
('Classic Leather Toto Bag', 'Genuine leather tote bag perfect for daily use', 49.99, 'https://placehold.co/300x300/E5E7EB/4B5563?text=Leather+Tote', 7, 3, 'good'),
('Retro Athletic Sneakers', 'Vintage style athletic sneakers', 22.00, 'https://placehold.co/300x300/F3F4F6/6B7280?text=Retro+Sneakers', 5, 4, 'fair'),
('Hand-Knitted Wool Throw', 'Cozy hand-knitted wool throw blanket', 40.00, 'https://placehold.co/300x300/A5B4FC/3730A3?text=Wool+Throw', 9, 5, 'new'),
('Antique Ceramic Plate', 'Vintage ceramic decorative plate', 18.75, 'https://placehold.co/300x300/D1D5DB/1F2937?text=Ceramic+Plate', 10, 6, 'good'),
('Over-sized Knit Sweater', 'Comfortable over-sized knit sweater', 29.00, 'https://placehold.co/300x300/E5E7EB/4B5563?text=Knit+Sweater', 1, 1, 'excellent'),
('Distressed Leather Jacket', 'Vintage distressed leather jacket', 38.00, 'https://placehold.co/300x300/F3F4F6/6B7280?text=Distressed+Leather', 3, 2, 'fair'),
('Vintage Brass Desk Lamp', 'Classic brass desk lamp with vintage charm', 26.50, 'https://placehold.co/300x300/A5B4FC/3730A3?text=Brass+Lamp', 9, 3, 'good'),
('Classic Plaid Flannel Shirt', 'Timeless plaid flannel shirt', 15.00, 'https://placehold.co/300x300/D1D5DB/1F2937?text=Plaid+Shirt', 1, 4, 'new'),
('Abstract Ceramic Vase', 'Modern abstract ceramic vase', 12.99, 'https://placehold.co/300x300/E5E7EB/4B5563?text=Ceramic+Vase', 9, 5, 'excellent'),
('Rustic Wooden Serving Tray', 'Handcrafted wooden serving tray', 19.50, 'https://placehold.co/300x300/F3F4F6/6B7280?text=Wooden+Tray', 10, 6, 'good');