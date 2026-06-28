<?php
/**
 * MediCare Clinic Management System
 * Week 4/7 - Server-Side Form Processing
 *
 * Week 7 update: this script now ALSO creates a matching row in
 * the "patients" table, not just "users". Without this, a
 * self-registered patient would have no patients.id, and
 * patient_dashboard.php (which looks up patients.id from their
 * user_id) would have nothing to find for them.
 *
 * Request-response cycle in plain terms:
 *   1. The browser sends a POST request to this file with form data.
 *   2. PHP runs on the server, reads $_POST, and talks to MySQL.
 *   3. PHP sends back a response - here, a redirect to either
 *      register_success.php or back to register.php with an error.
 */

include("includes/connection.php");

// ---- Step 1: Only continue if this was a real POST submission ----
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

// ---- Step 2: Collect and clean the submitted data ----
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

// ---- Step 3: Server-side validation ----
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
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// ---- Step 6: Insert the new patient into the users table ----
$insertStmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'patient')");
$insertStmt->bind_param("sss", $fullname, $email, $hashedPassword);

if ($insertStmt->execute()) {
    $newUserId = $conn->insert_id;
    $insertStmt->close();

    // ---- Step 7 (new in Week 7): create the matching patients row ----
    // dob/gender/phone/address aren't collected on this simple form,
    // so they start blank/null. The patient can be edited later by
    // an Admin or Receptionist through edit_patient.php to fill them in.
    $patientStmt = $conn->prepare(
        "INSERT INTO patients (user_id, dob, gender, phone, address) VALUES (?, NULL, 'other', '', '')"
    );
    $patientStmt->bind_param("i", $newUserId);
    $patientStmt->execute();
    $patientStmt->close();

    header("Location: register_success.php?name=" . urlencode($fullname));
    exit;
} else {
    $insertStmt->close();
    header("Location: register.php?error=" . urlencode("Something went wrong. Please try again."));
    exit;
}
?>
