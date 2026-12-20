-- General Purpose Tourist Guide Registration System
-- Database Schema (MySQL)

CREATE DATABASE IF NOT EXISTS tourist_guide_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tourist_guide_db;

CREATE TABLE IF NOT EXISTS tourist_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(25) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other', 'Prefer not to say') NOT NULL,
    city VARCHAR(100) NOT NULL,
    state_region VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL DEFAULT 'India',
    languages_spoken VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    experience_years INT NOT NULL DEFAULT 0,
    license_number VARCHAR(80) DEFAULT NULL,
    daily_rate_usd DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    availability ENUM('Full-Time', 'Part-Time', 'Weekends Only', 'Seasonal') NOT NULL DEFAULT 'Full-Time',
    bio TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample seed records for testing
INSERT INTO tourist_guides (
    registration_code, full_name, email, phone, date_of_birth, gender,
    city, state_region, country, languages_spoken, specialization,
    experience_years, license_number, daily_rate_usd, availability, bio, status
) VALUES
(
    'TG-2026-1001', 'Aarav Sharma', 'aarav.sharma@example.com', '+91-9876543210', '1992-05-14', 'Male',
    'Mysuru', 'Karnataka', 'India', 'English, Kannada, Hindi', 'Heritage & Cultural Tours',
    6, 'KSTDC-4421', 45.00, 'Full-Time',
    'Certified heritage guide specializing in Mysuru Palace, Srirangapatna, and regional temple architecture.',
    'Approved'
),
(
    'TG-2026-1002', 'Meera Nair', 'meera.nair@example.com', '+91-9845011223', '1995-11-22', 'Female',
    'Hampi', 'Karnataka', 'India', 'English, Kannada, Malayalam, French', 'Archaeological & Photography Tours',
    4, 'KSTDC-5189', 55.00, 'Full-Time',
    'Passionate historian and photographer guiding travelers through Vijayanagara ruins and sunrise viewpoints.',
    'Pending'
),
(
    'TG-2026-1003', 'Rohan Verma', 'rohan.verma@example.com', '+91-9900123456', '1989-03-08', 'Male',
    'Coorg', 'Karnataka', 'India', 'English, Hindi, Tamil', 'Eco-Tourism & Wildlife Trekking',
    8, 'KFD-9012', 60.00, 'Weekends Only',
    'Experienced naturalist leading coffee plantation walks, birdwatching trails, and Western Ghats treks.',
    'Approved'
)
ON DUPLICATE KEY UPDATE email = VALUES(email);
