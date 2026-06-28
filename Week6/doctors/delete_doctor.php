<?php
/**
 * MediCare Clinic Management System
 * Week 6 - CRUD: Doctors (DELETE)
 *
 * Same cascade pattern as Week 5's delete_patient.php: deleting
 * the linked "users" row cascades to remove the "doctors" row.
 * Any appointments tied to this doctor are also removed by the
 * ON DELETE CASCADE set up on appointments.doctor_id in Week5db.sql.
 */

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
