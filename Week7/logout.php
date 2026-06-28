<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Logout
 *
 * session_unset() clears every session variable (user_id, role,
 * fullname, the nested 'user' array, etc.) and session_destroy()
 * removes the session entirely. Together they fully log out any
 * role - Admin, Doctor, Receptionist, or Patient.
 */

session_start();
session_unset();
session_destroy();

header("Location: login.php");
exit;
?>
