<?php
/**
 * MediCare Clinic Management System
 * Week 5/7 - CRUD: Patients (DELETE)
 *
 * Week 7 update: restricted to Admin/Receptionist.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin', 'receptionist'], $basePath);

include("../includes/connection.php");

if (!isset($_GET['id'])) {
    header("Location: ../patients_list.php");
    exit;
}

$id = (int) $_GET['id'];

// Find the linked user_id first, since deleting from "users" is
// what triggers the cascade delete of the "patients" row.
$stmt = $conn->prepare("SELECT user_id FROM patients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: ../patients_list.php?msg=" . urlencode("Patient not found."));
    exit;
}

$row = $result->fetch_assoc();
$userId = $row['user_id'];
$stmt->close();

$deleteStmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$deleteStmt->bind_param("i", $userId);

if ($deleteStmt->execute()) {
    $deleteStmt->close();
    header("Location: ../patients_list.php?msg=" . urlencode("Patient deleted successfully."));
    exit;
} else {
    $deleteStmt->close();
    header("Location: ../patients_list.php?msg=" . urlencode("Could not delete patient."));
    exit;
}
?>
