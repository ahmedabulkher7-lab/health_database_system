-- database/schema.sql
-- National Health Database System Schema

-- Create the database (optional if already created by the user)
-- CREATE DATABASE IF NOT EXISTS health_system;
-- USE health_system;

-- 1. Users Table
-- Stores all system users including Admins, Doctors, and Patients
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Hashed passwords
    role ENUM('admin', 'doctor', 'patient') NOT NULL,
    phone VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Medical Records Table
-- Stores patient diagnoses and notes, linked to a specific patient and doctor
CREATE TABLE IF NOT EXISTS medical_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    diagnosis TEXT NOT NULL,
    notes TEXT,
    visit_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Foreign Key Constraints: Ensuring referential integrity
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Prescriptions Table
-- Stores medication details tied to a specific medical record
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_id INT NOT NULL,
    medication_name VARCHAR(255) NOT NULL,
    dosage VARCHAR(100) NOT NULL,
    instructions TEXT,
    prescribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Foreign Key Constraint: Deleting a record deletes its prescriptions
    FOREIGN KEY (record_id) REFERENCES medical_records(id) ON DELETE CASCADE
);

-- Insert default admin user (Password is 'admin123')
-- Hashed using BCRYPT (PHP's password_hash default)
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('System Admin', 'admin@healthsystem.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
