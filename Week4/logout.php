<?php
/**
 * MediCare Clinic Management System
 * Week 4 - Task 3: Logout
 *
 * session_unset() clears the session variables, and session_destroy()
 * removes the session entirely. Together they fully log the user out.
 */

session_start();
session_unset();
session_destroy();

header("Location: login.php");
exit;
?>
