-- Create database
CREATE DATABASE IF NOT EXISTS disaster_relief;
USE disaster_relief;

-- Users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('victim', 'volunteer', 'admin') DEFAULT 'victim',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Requests table
CREATE TABLE requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    request_type ENUM('food', 'medical', 'shelter', 'clothing', 'other') NOT NULL,
    description TEXT,
    location VARCHAR(255) NOT NULL,
    urgency ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    status ENUM('pending', 'accepted', 'completed', 'cancelled') DEFAULT 'pending',
    volunteer_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (volunteer_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Insert default admin account (password: admin123)
INSERT INTO users (name, email, password, phone, role) VALUES 
('System Admin', 'admin@relief.com', '$2y$10$8K1p/a0dR1xqM8K3hQz1eOQZtYxLR7qK5N5Z5Z5Z5Z5Z5Z5Z5Z5Z5', '1234567890', 'admin');

-- Sample data for testing
INSERT INTO users (name, email, password, phone, role) VALUES 
('John Victim', 'victim@test.com', '$2y$10$8K1p/a0dR1xqM8K3hQz1eOQZtYxLR7qK5N5Z5Z5Z5Z5Z5Z5Z5Z5Z5', '9876543210', 'victim'),
('Jane Volunteer', 'volunteer@test.com', '$2y$10$8K1p/a0dR1xqM8K3hQz1eOQZtYxLR7qK5N5Z5Z5Z5Z5Z5Z5Z5Z5Z5', '5555555555', 'volunteer');
