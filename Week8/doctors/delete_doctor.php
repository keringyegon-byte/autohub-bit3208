<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - CRUD: Doctors (DELETE)
 *
 * Week 7 update: restricted to Admin only. Same cascade pattern
 * as delete_patient.php: deleting the linked "users" row cascades
 * to remove the "doctors" row and any of that doctor's appointments.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin'], $basePath);

include("../includes/connection.php");

if (!isset($_GET['id'])) {
    header("Location: ../doctors_list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT user_id FROM doctors WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: ../doctors_list.php?msg=" . urlencode("Doctor not found."));
    exit;
}

$row = $result->fetch_assoc();
$userId = $row['user_id'];
$stmt->close();

$deleteStmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$deleteStmt->bind_param("i", $userId);

if ($deleteStmt->execute()) {
    $deleteStmt->close();
    header("Location: ../doctors_list.php?msg=" . urlencode("Doctor deleted successfully."));
    exit;
} else {
    $deleteStmt->close();
    header("Location: ../doctors_list.php?msg=" . urlencode("Could not delete doctor."));
    exit;
}
?>
