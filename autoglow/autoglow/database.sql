CREATE DATABASE IF NOT EXISTS autoglow_db;
USE autoglow_db;

-- Users Table (Admins & Customers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Login: admin / admin123
INSERT INTO users (full_name, email, username, password, role) VALUES
('System Admin', 'admin@autoglow.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE username = username;

-- Wash Bays Table
CREATE TABLE IF NOT EXISTS bays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bay_name VARCHAR(50) NOT NULL,
    status ENUM('Operational', 'Maintenance') DEFAULT 'Operational',
    current_vehicle VARCHAR(100) DEFAULT 'Available',
    in_queue INT DEFAULT 0,
    avg_time INT DEFAULT 25
);

INSERT INTO bays (bay_name, status, current_vehicle, in_queue, avg_time) VALUES
('Bay 1 - Express', 'Operational', 'Toyota Corolla', 2, 20),
('Bay 2 - Interior', 'Operational', 'Available', 0, 35),
('Bay 3 - Detailing', 'Operational', 'Mercedes C300', 1, 45),
('Bay 4 - Ceramic', 'Maintenance', 'Available', 0, 60);

-- Bookings Queue Table (Supports Cash & MoMo via Paystack)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    vehicle_model VARCHAR(100) NOT NULL,
    plate_number VARCHAR(30) NOT NULL,
    package_name VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    bay_id INT NOT NULL,
    payment_method ENUM('Cash', 'MoMo') DEFAULT 'MoMo',
    payment_reference VARCHAR(100) NULL,
    payment_status ENUM('Pending', 'Paid', 'Failed') DEFAULT 'Pending',
    cash_approved_by INT NULL,
    cash_approved_at TIMESTAMP NULL,
    status ENUM('In Queue', 'Completed', 'Cancelled') DEFAULT 'In Queue',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (bay_id) REFERENCES bays(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (cash_approved_by) REFERENCES users(id) ON DELETE SET NULL
);
