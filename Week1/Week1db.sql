-- ============================================================
-- MediCare Clinic Management System
-- Week 1 Database Setup
-- File: Week1db.sql
--
-- HOW TO USE THIS FILE:
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Click "SQL" tab at the top
-- 3. Copy and paste everything below, then click "Go"
--    (Or: Import this file directly via the "Import" tab)
-- ============================================================

-- Create the database
CREATE DATABASE IF NOT EXISTS hospitaldb;

-- Select it for use
USE hospitaldb;

-- Week 1 only needs the database to exist so we can test the
-- connection. Tables (users, doctors, patients, appointments)
-- will be added starting Week 5 when we cover CRUD operations.
