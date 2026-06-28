<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - CRUD: Doctors (CREATE and UPDATE processing)
 *
 * Week 7 update: restricted to Admin only.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin'], $basePath);

include("../includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../doctors_list.php");
    exit;
}

$action = $_GET['action'] ?? '';

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$specialization = trim($_POST['specialization'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($fullname === '' || $email === '' || $specialization === '') {
    $back = $action === 'edit' ? "edit_doctor.php?id=" . (int)($_POST['doctor_id'] ?? 0) : "add_doctor.php";
    header("Location: $back&error=" . urlencode("Full name, email, and specialization are required."));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $back = $action === 'edit' ? "edit_doctor.php?id=" . (int)($_POST['doctor_id'] ?? 0) : "add_doctor.php";
    header("Location: $back&error=" . urlencode("Please enter a valid email address."));
    exit;
}


// ============================================================
// CREATE
// ============================================================
if ($action === 'add') {

    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $checkStmt->close();
        header("Location: add_doctor.php&error=" . urlencode("That email is already registered."));
        exit;
    }
    $checkStmt->close();

    // Temporary password, same approach as Week 5's add_patient flow.
    // Real login for doctors is wired up properly in Week 7.
    $tempPassword = password_hash("changeme123", PASSWORD_DEFAULT);

    $userStmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'doctor')");
    $userStmt->bind_param("sss", $fullname, $email, $tempPassword);
    $userStmt->execute();
    $newUserId = $conn->insert_id;
    $userStmt->close();

    $doctorStmt = $conn->prepare("INSERT INTO doctors (user_id, specialization, phone) VALUES (?, ?, ?)");
    $doctorStmt->bind_param("iss", $newUserId, $specialization, $phone);
    $doctorStmt->execute();
    $doctorStmt->close();

    header("Location: ../doctors_list.php?msg=" . urlencode("Doctor added successfully."));
    exit;
}


// ============================================================
// UPDATE
// ============================================================
if ($action === 'edit') {

    $doctorId = (int) ($_POST['doctor_id'] ?? 0);
    $userId = (int) ($_POST['user_id'] ?? 0);

    if ($doctorId === 0 || $userId === 0) {
        header("Location: ../doctors_list.php?msg=" . urlencode("Invalid doctor record."));
        exit;
    }

    $userStmt = $conn->prepare("UPDATE users SET fullname = ?, email = ? WHERE id = ?");
    $userStmt->bind_param("ssi", $fullname, $email, $userId);
    $userStmt->execute();
    $userStmt->close();

    $doctorStmt = $conn->prepare("UPDATE doctors SET specialization = ?, phone = ? WHERE id = ?");
    $doctorStmt->bind_param("ssi", $specialization, $phone, $doctorId);
    $doctorStmt->execute();
    $doctorStmt->close();

    header("Location: ../doctors_list.php?msg=" . urlencode("Doctor updated successfully."));
    exit;
}


header("Location: ../doctors_list.php?msg=" . urlencode("Unknown action."));
exit;
?>
