<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Shared Role-to-Dashboard Mapping
 *
 * Split out from auth_check.php because login.php needs this
 * mapping too (to redirect an already-logged-in user to their
 * dashboard), but login.php must NOT use auth_check.php itself -
 * that file forces a redirect to login.php for anyone not logged
 * in, which would create a redirect loop on the login page.
 */

function dashboard_filename_for($role) {
    switch ($role) {
        case 'admin':        return "admin_dashboard.php";
        case 'doctor':       return "doctor_dashboard.php";
        case 'receptionist': return "receptionist_dashboard.php";
        case 'patient':      return "patient_dashboard.php";
        default:             return "login.php";
    }
}
?>
