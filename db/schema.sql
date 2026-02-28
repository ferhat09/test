CREATE DATABASE IF NOT EXISTS furniture_transport CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE furniture_transport;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    role ENUM('Admin', 'Shop', 'Transporter') NOT NULL,
    email VARCHAR(190) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    address TEXT,
    phone VARCHAR(50),
    UNIQUE KEY unique_shop_user (user_id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE transporters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    truck_size VARCHAR(50),
    rating DECIMAL(3,2) DEFAULT 0,
    UNIQUE KEY unique_transporter_user (user_id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE directions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) UNIQUE
);

CREATE TABLE wilayas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) UNIQUE
);

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    direction ENUM('East', 'West', 'North', 'South') NOT NULL,
    transporter_id INT,
    date DATE,
    status ENUM('Draft', 'Confirmed', 'Started', 'Completed', 'Closed', 'Cancelled') DEFAULT 'Draft',
    transporter_amount DECIMAL(12,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transporter_id) REFERENCES transporters(id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    direction ENUM('East', 'West', 'North', 'South') NOT NULL,
    wilaya VARCHAR(80) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(50),
    type VARCHAR(100),
    size ENUM('Small', 'Medium', 'Large') NOT NULL,
    floor INT DEFAULT 0,
    stairs INT DEFAULT 0,
    has_elevator TINYINT(1) DEFAULT 1,
    delivery_date DATE,
    status ENUM('Pending', 'Grouped', 'Assigned', 'In Transit', 'Delivered', 'Cancelled', 'Returned', 'Damaged') DEFAULT 'Pending',
    trip_id INT NULL,
    shop_price DECIMAL(12,2) DEFAULT 0,
    transporter_price DECIMAL(12,2) DEFAULT 0,
    proof_image VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

CREATE TABLE trip_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    order_id INT NOT NULL,
    UNIQUE KEY unique_trip_order (trip_id, order_id),
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE shop_wallets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT UNIQUE NOT NULL,
    total_orders DECIMAL(12,2) DEFAULT 0,
    total_paid DECIMAL(12,2) DEFAULT 0,
    remaining DECIMAL(12,2) DEFAULT 0,
    updated_at DATETIME,
    FOREIGN KEY (shop_id) REFERENCES shops(id)
);

CREATE TABLE transporter_wallets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transporter_id INT UNIQUE NOT NULL,
    total_trips INT DEFAULT 0,
    total_due DECIMAL(12,2) DEFAULT 0,
    total_paid DECIMAL(12,2) DEFAULT 0,
    remaining DECIMAL(12,2) DEFAULT 0,
    updated_at DATETIME,
    FOREIGN KEY (transporter_id) REFERENCES transporters(id)
);

CREATE TABLE settlements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    wallet_type ENUM('shop', 'transporter') NOT NULL,
    wallet_ref_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    type ENUM('in', 'out') NOT NULL,
    date DATETIME,
    remarks VARCHAR(255)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    wallet_type ENUM('shop', 'transporter') NOT NULL,
    wallet_ref_id INT NOT NULL,
    amount DECIMAL(12,2),
    payment_method ENUM('cash', 'bank_transfer', 'electronic') DEFAULT 'cash',
    status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    date DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_wallet VARCHAR(30),
    to_wallet VARCHAR(30),
    amount DECIMAL(12,2),
    date DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE profit_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT,
    total_profit DECIMAL(12,2) DEFAULT 0,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT,
    type VARCHAR(80),
    amount DECIMAL(12,2),
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    type VARCHAR(60),
    message TEXT,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    `read` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(120),
    table_name VARCHAR(120),
    record_id INT,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pricing_key VARCHAR(120) UNIQUE,
    amount DECIMAL(12,2) DEFAULT 0,
    value TEXT
);

INSERT INTO directions (name) VALUES ('East'), ('West'), ('North'), ('South');
INSERT INTO wilayas (name) VALUES
('Alger'),('Oran'),('Constantine'),('Annaba'),('Setif'),('Tlemcen'),('Batna'),('Blida'),('Skikda'),('Bejaia');

INSERT INTO users (name, role, email, password, phone)
VALUES ('System Admin', 'Admin', 'admin@example.com', '$2y$10$kzVhjUX0eD6rBwmj2QJcxe2tKDmNSE7cpj.iR8EEfVb2Mtl5XT7eW', '0555000000');

INSERT INTO settings (pricing_key, amount) VALUES
('stairs_fee', 300),
('shop_North_Small', 3500), ('shop_North_Medium', 5000), ('shop_North_Large', 7500),
('shop_East_Small', 4500), ('shop_East_Medium', 6000), ('shop_East_Large', 8500),
('shop_West_Small', 4500), ('shop_West_Medium', 6000), ('shop_West_Large', 8500),
('shop_South_Small', 6500), ('shop_South_Medium', 8500), ('shop_South_Large', 12000),
('transporter_North_Small', 2500), ('transporter_North_Medium', 3500), ('transporter_North_Large', 5000),
('transporter_East_Small', 3200), ('transporter_East_Medium', 4300), ('transporter_East_Large', 6200),
('transporter_West_Small', 3200), ('transporter_West_Medium', 4300), ('transporter_West_Large', 6200),
('transporter_South_Small', 5000), ('transporter_South_Medium', 6800), ('transporter_South_Large', 9000);
