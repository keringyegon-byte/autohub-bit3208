<?php
/**
 * MediCare Clinic Management System
 * Database Connection File
 *
 * This file connects PHP to the MySQL database called "hospitaldb".
 * Every other page that needs database access will "include" this file
 * instead of repeating the connection code over and over.
 */

// ---- Database settings ----
// These match the default XAMPP MySQL setup.
// If you set a MySQL password yourself, update $db_pass below.
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "hospitaldb";

// ---- Create the connection ----
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// ---- Check connection ----
if (!$conn) {
    // die() stops the script immediately and shows the error.
    // This is fine for development; in a real production system
    // you would log this instead of showing it to the user.
    die("Connection Failed: " . mysqli_connect_error());
}
?>
