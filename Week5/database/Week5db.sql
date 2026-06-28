-- ============================================================
-- MediCare Clinic Management System
-- Week 5 Database Update
-- File: Week5db.sql
--
-- HOW TO USE THIS FILE:
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Select the hospitaldb database
-- 3. Click "SQL" tab, paste everything below, click "Go"
--
-- This builds on Week4db.sql, which already created the "users"
-- table. This week adds the three tables planned back in the
-- Week 2 Project Proposal: doctors, patients, and appointments.
-- ============================================================

USE hospitaldb;

-- ------------------------------------------------------------
-- doctors table
-- Linked to "users" via user_id, because a doctor first needs
-- a login account (in users) before they can have a doctor
-- profile (specialization, phone) attached to it.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- patients table
-- Linked to "users" via user_id, same idea as doctors above.
-- Patients who self-register (Week 4's register.php) get a row
-- in "users" only for now; this week we extend that with a
-- matching "patients" row holding their clinical details.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dob DATE,
    gender ENUM('male', 'female', 'other'),
    phone VARCHAR(20),
    address VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- appointments table
-- Links a patient to a doctor on a specific date/time.
-- "status" tracks the booking through its lifecycle.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATETIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    notes VARCHAR(255),
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Sample data for testing CRUD operations this week.
-- (Optional - delete this section if you only want empty tables.)
-- ------------------------------------------------------------

-- Two sample doctor user accounts + doctor profiles
INSERT INTO users (fullname, email, password, role) VALUES
('Dr. Otieno', 'otieno@medicare.test', '$2y$10$abcdefghijklmnopqrstuvABCDEFGHIJKLMNOPQRSTUV1234567', 'doctor'),
('Dr. Wanjiru', 'wanjiru@medicare.test', '$2y$10$abcdefghijklmnopqrstuvABCDEFGHIJKLMNOPQRSTUV1234567', 'doctor');

INSERT INTO doctors (user_id, specialization, phone)
SELECT id, 'Pediatrics', '0712000001' FROM users WHERE email = 'otieno@medicare.test';

INSERT INTO doctors (user_id, specialization, phone)
SELECT id, 'Cardiology', '0712000002' FROM users WHERE email = 'wanjiru@medicare.test';

-- Note: the password hashes above are placeholders for sample
-- data only - they will NOT work for real login. Real patient
-- accounts created through register.php get a proper hash from
-- PHP's password_hash() function, as shown in Week 4.
