<?php
/**
 * MediCare Clinic Management System
 * Week 4 - Task 3: Simple Authentication System
 *
 * This script:
 *   1. Checks the submitted email/password against the users table
 *   2. Starts a PHP session if they match
 *   3. Redirects to a session-based welcome page
 *
 * Full role-based dashboards (Admin/Doctor/Receptionist/Patient)
 * are built in Week 7. This week's goal is just to understand
 * login logic, password checking, and session basics.
 */

session_start();
include("includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: login.php?error=" . urlencode("Please enter both email and password."));
    exit;
}

// Look up the user by email using a prepared statement (prevents SQL injection).
$stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: login.php?error=" . urlencode("No account found with that email."));
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// password_verify() compares the typed password against the hash
// that password_hash() created in register_process.php (Week 4 Task 2).
if (!password_verify($password, $user['password'])) {
    header("Location: login.php?error=" . urlencode("Incorrect password."));
    exit;
}

// ---- Login successful: start the session ----
// This follows the Week 4 lesson's session example:
//   session_start();
//   $_SESSION['user'] = "Michael";
// We store a small array instead of just a name, so later pages
// (and Week 7's role-based dashboards) can read who is logged in.
$_SESSION['user'] = [
    'id' => $user['id'],
    'fullname' => $user['fullname'],
    'role' => $user['role']
];

header("Location: welcome_session.php");
exit;
?>
