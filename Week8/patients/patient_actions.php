<?php
/**
 * MediCare Clinic Management System
 * Week 5/7 - CRUD: CREATE and UPDATE processing
 *
 * Week 7 update: restricted to Admin/Receptionist. This guard
 * matters just as much here as on the form pages themselves -
 * without it, someone could skip the form entirely and POST
 * directly to this URL to create or edit patient records.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin', 'receptionist'], $basePath);

include("../includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../patients_list.php");
    exit;
}

$action = $_GET['action'] ?? '';

// ---- Collect and clean shared fields ----
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$dob = $_POST['dob'] ?? null;
$gender = $_POST['gender'] ?? 'other';
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

// ---- Shared validation ----
if ($fullname === '' || $email === '') {
    $back = $action === 'edit' ? "edit_patient.php?id=" . (int)($_POST['patient_id'] ?? 0) : "add_patient.php";
    header("Location: $back&error=" . urlencode("Full name and email are required."));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $back = $action === 'edit' ? "edit_patient.php?id=" . (int)($_POST['patient_id'] ?? 0) : "add_patient.php";
    header("Location: $back&error=" . urlencode("Please enter a valid email address."));
    exit;
}


// ============================================================
// CREATE - add a new patient
// ============================================================
if ($action === 'add') {

    // Check the email isn't already used by another account.
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $checkStmt->close();
        header("Location: add_patient.php&error=" . urlencode("That email is already registered."));
        exit;
    }
    $checkStmt->close();

    // A temporary password is generated since this patient was
    // added by staff, not self-registered. In a real clinic this
    // would normally trigger a "set your password" email; that
    // workflow is outside this unit's scope, so we hash a default
    // placeholder password instead.
    $tempPassword = password_hash("changeme123", PASSWORD_DEFAULT);

    // Step 1: create the login account in "users"
    $userStmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'patient')");
    $userStmt->bind_param("sss", $fullname, $email, $tempPassword);
    $userStmt->execute();
    $newUserId = $conn->insert_id;
    $userStmt->close();

    // Step 2: create the matching clinical record in "patients"
    $patientStmt = $conn->prepare(
        "INSERT INTO patients (user_id, dob, gender, phone, address) VALUES (?, ?, ?, ?, ?)"
    );
    $patientStmt->bind_param("issss", $newUserId, $dob, $gender, $phone, $address);
    $patientStmt->execute();
    $patientStmt->close();

    header("Location: ../patients_list.php?msg=" . urlencode("Patient added successfully."));
    exit;
}


// ============================================================
// UPDATE - edit an existing patient
// ============================================================
if ($action === 'edit') {

    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $userId = (int) ($_POST['user_id'] ?? 0);

    if ($patientId === 0 || $userId === 0) {
        header("Location: ../patients_list.php?msg=" . urlencode("Invalid patient record."));
        exit;
    }

    // Update the name/email in "users"
    $userStmt = $conn->prepare("UPDATE users SET fullname = ?, email = ? WHERE id = ?");
    $userStmt->bind_param("ssi", $fullname, $email, $userId);
    $userStmt->execute();
    $userStmt->close();

    // Update the clinical details in "patients"
    $patientStmt = $conn->prepare(
        "UPDATE patients SET dob = ?, gender = ?, phone = ?, address = ? WHERE id = ?"
    );
    $patientStmt->bind_param("ssssi", $dob, $gender, $phone, $address, $patientId);
    $patientStmt->execute();
    $patientStmt->close();

    header("Location: ../patients_list.php?msg=" . urlencode("Patient updated successfully."));
    exit;
}


// If we reach here, the action wasn't recognized.
header("Location: ../patients_list.php?msg=" . urlencode("Unknown action."));
exit;
?>
