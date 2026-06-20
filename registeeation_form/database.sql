-- Qur'anic Memorization Registration and Certification Portal
-- Database Schema

-- Create Database
CREATE DATABASE IF NOT EXISTS quranic_memorization;
USE quranic_memorization;

-- ============================================================
-- Students Table
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    age INT NOT NULL CHECK (age >= 18),
    school VARCHAR(100) NOT NULL,
    ruwayat VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    memorization_level VARCHAR(50) NOT NULL,
    duration VARCHAR(100),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    payment_status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Admins Table
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Insert Default Admin User
-- ============================================================
-- Username: admin
-- Password: admin123
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$FQyNrK8xC2qV7y2L9xR5/.8Qs3PZ9m2K6L3V5Z9Z9Z9Z9Z9Z9Z9Z9Z', 'admin@quranicportal.com');

-- ============================================================
-- Sample Data (Optional - for testing)
-- ============================================================
INSERT INTO students (full_name, age, school, ruwayat, phone, memorization_level, status, payment_status) VALUES
('Ahmed Hassan', 22, 'Al-Qur\'an Academy', 'Ruwayat 1', '+1-555-123-4567', 'Beginner', 'pending', 'unpaid'),
('Fatima Ali', 20, 'Islamic Institute', 'Ruwayat 2', '+1-555-234-5678', 'Intermediate', 'approved', 'paid'),
('Muhammad Umar', 25, 'Darul Qur\'an', 'Ruwayat 3', '+1-555-345-6789', 'Advanced', 'approved', 'unpaid'),
('Aisha Mohamed', 19, 'Memorization Center', 'Ruwayat 1', '+1-555-456-7890', 'Beginner', 'pending', 'unpaid'),
('Hassan Ibrahim', 23, 'Islamic University', 'Ruwayat 4', '+1-555-567-8901', 'Expert', 'rejected', 'unpaid');
