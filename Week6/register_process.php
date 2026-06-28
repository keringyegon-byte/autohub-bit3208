<?php
/**
 * MediCare Clinic Management System
 * Week 4 - Task 1 & 2: Server-Side Form Processing
 *
 * This script receives the POST data from register.php, checks it
 * again on the server (never trust the browser alone), then saves
 * the new patient into the "users" table in hospitaldb.
 *
 * Request-response cycle in plain terms:
 *   1. The browser sends a POST request to this file with form data.
 *   2. PHP runs on the server, reads $_POST, and talks to MySQL.
 *   3. PHP sends back a response - here, a redirect to either
 *      register_success.php or back to register.php with an error.
 */

include("includes/connection.php");

// ---- Step 1: Only continue if this was a real POST submission ----
// Protects against someone visiting this file directly in the browser.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

// ---- Step 2: Collect and clean the submitted data ----
// trim() removes accidental leading/trailing spaces.
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

// ---- Step 3: Server-side validation ----
// JavaScript already checked this in the browser, but a user could
// disable JavaScript or submit directly, so PHP must check again.
if ($fullname === '' || $email === '' || $password === '') {
    header("Location: register.php?error=" . urlencode("All fields are required."));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.php?error=" . urlencode("Please enter a valid email address."));
    exit;
}

if ($password !== $confirmPassword) {
    header("Location: register.php?error=" . urlencode("Passwords do not match."));
    exit;
}

if (strlen($password) < 8) {
    header("Location: register.php?error=" . urlencode("Password must be at least 8 characters."));
    exit;
}

// ---- Step 4: Check if the email is already registered ----
// Prepared statements (with ?) are used instead of pasting $email
// directly into the SQL string, which protects against SQL injection.
$checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    $checkStmt->close();
    header("Location: register.php?error=" . urlencode("An account with that email already exists."));
    exit;
}
$checkStmt->close();

// ---- Step 5: Hash the password before storing it ----
// We NEVER store plain-text passwords. password_hash() turns the
// password into a secure, irreversible hash. This is expanded on
// properly in Week 7 (login + sessions), but we hash from day one.
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// ---- Step 6: Insert the new patient into the users table ----
// role defaults to 'patient' because this form is patient self-registration.
$insertStmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'patient')");
$insertStmt->bind_param("sss", $fullname, $email, $hashedPassword);

if ($insertStmt->execute()) {
    $insertStmt->close();
    header("Location: register_success.php?name=" . urlencode($fullname));
    exit;
} else {
    $insertStmt->close();
    header("Location: register.php?error=" . urlencode("Something went wrong. Please try again."));
    exit;
}
?>
