-- ============================================================
-- MediCare Clinic Management System
-- Week 4 Database Update
-- File: Week4db.sql
--
-- HOW TO USE THIS FILE:
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Select the hospitaldb database (created in Week 1)
-- 3. Click "SQL" tab, paste everything below, click "Go"
-- ============================================================

USE hospitaldb;

-- The users table stores login credentials for everyone who can
-- log in to MediCare: admins, doctors, receptionists, and patients.
-- The "role" column is what lets one login page (Week 7) send each
-- person to the correct dashboard.
--
-- Note: doctors/patients/appointments tables with foreign keys to
-- this table are built in Week 5-6. This week we only need enough
-- structure to practice real form-to-database submission.

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'doctor', 'receptionist', 'patient') NOT NULL DEFAULT 'patient',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
