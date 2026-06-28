<?php
/**
 * MediCare Clinic Management System
 * Week 3 - Task 3: PHP Syntax Practice
 *
 * This file practices the basics from the Week 3 lesson:
 * PHP tags, echo, variables, and simple output.
 * It is not part of the final system - just practice.
 */

// ---- Basic echo ----
echo "Hello World from PHP!<br><br>";

// ---- Variables ----
// Rules: must start with $, no spaces, case-sensitive, cannot start with a number.
$studentName = "Jane Mwangi";
$studentAge = 21;
$courseUnit = "BIT3208 - Advanced Web Design and Development";

echo "Name: " . $studentName . "<br>";
echo "Age: " . $studentAge . "<br>";
echo "Unit: " . $courseUnit . "<br><br>";

// ---- Combining variables directly inside a string (string interpolation) ----
echo "Welcome, $studentName! You are studying $courseUnit.<br><br>";

// ---- Simple if/else, since the Week 3 lesson example uses this pattern ----
$role = "patient";

if ($role == "admin") {
    echo "You have full access to the system.";
} elseif ($role == "doctor") {
    echo "You can view your own schedule and patients.";
} elseif ($role == "receptionist") {
    echo "You can manage patients and appointments.";
} else {
    echo "You can view and book your own appointments.";
}
?>
