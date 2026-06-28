-- ============================================================
-- MediCare Clinic Management System
-- Week 6 Database Update
-- File: Week6db.sql
--
-- HOW TO USE THIS FILE:
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Select the hospitaldb database
-- 3. Click "SQL" tab, paste everything below, click "Go"
--
-- The doctors, patients, and appointments tables were already
-- created in Week5db.sql. This file does not change the schema -
-- it just adds a few sample appointments so the appointments
-- CRUD pages built this week have something to display straight
-- away, without first manually adding a patient through the UI.
-- ============================================================

USE hospitaldb;

-- Add one sample patient (if Week 5's patients table is still
-- empty) so appointments has someone to link to.
INSERT INTO users (fullname, email, password, role)
SELECT 'Mary Akinyi', 'mary.akinyi@medicare.test',
       '$2y$10$abcdefghijklmnopqrstuvABCDEFGHIJKLMNOPQRSTUV1234567', 'patient'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'mary.akinyi@medicare.test');

INSERT INTO patients (user_id, dob, gender, phone, address)
SELECT id, '1995-03-12', 'female', '0722000111', 'Nairobi'
FROM users
WHERE email = 'mary.akinyi@medicare.test'
AND NOT EXISTS (SELECT 1 FROM patients WHERE user_id = users.id);

-- Sample appointments linking that patient to the two sample
-- doctors created in Week5db.sql.
INSERT INTO appointments (patient_id, doctor_id, appointment_date, status, notes)
SELECT p.id, d.id, '2026-07-02 09:00:00', 'confirmed', 'Routine check-up'
FROM patients p, doctors d, users pu, users du
WHERE p.user_id = pu.id AND pu.email = 'mary.akinyi@medicare.test'
AND d.user_id = du.id AND du.email = 'otieno@medicare.test'
LIMIT 1;

-- Note: like Week5db.sql, the password hashes above are
-- placeholders for sample data only and will not work for real
-- login. They exist purely so appointments_list.php has visible
-- data to demonstrate CRUD on.
