<?php
/**
 * MediCare Clinic Management System
 * Week 5 - Task 4: CRUD - DELETE
 *
 * Deletes a patient record. Because the "patients" table has
 * FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 * we delete the "users" row and the matching "patients" row is
 * removed automatically by MySQL - we don't have to delete both
 * manually.
 *
 * In a real clinic, deleting medical records outright is rarely
 * appropriate (most systems "soft delete" instead). For this
 * unit's CRUD practice we use a real delete to clearly
 * demonstrate the "D" in CRUD, with a confirm() prompt in
 * patients_list.php as a safety check before this page is reached.
 */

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
