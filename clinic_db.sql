-- ============================================
-- Dr. Noor ul Wahab Dental Clinic Database
-- Database Schema for Appointment Booking System
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS clinic_db;
USE clinic_db;

-- ============================================
-- Table: admin_users
-- Purpose: Store admin login credentials
-- ============================================
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
-- Username: admin
-- Password: 1234 (MD5 hashed)
INSERT INTO admin_users (username, password) 
VALUES ('admin', MD5('1234'))
ON DUPLICATE KEY UPDATE username=username;

-- ============================================
-- Table: appointments
-- Purpose: Store all appointment bookings
-- ============================================
CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  message TEXT,
  status ENUM('Pending', 'Confirmed', 'Completed') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_date (date),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Notes:
-- 1. Default admin credentials: admin / 1234
-- 2. IMPORTANT: Change the default password after first login!
-- 3. Status values: 'Pending', 'Confirmed', 'Completed'
-- 4. All timestamps are automatically set
-- ============================================

