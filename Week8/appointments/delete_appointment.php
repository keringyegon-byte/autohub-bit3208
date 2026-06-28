<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - CRUD: Appointments (DELETE)
 *
 * Week 7 update: restricted to Admin/Receptionist.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin', 'receptionist'], $basePath);

include("../includes/connection.php");

if (!isset($_GET['id'])) {
    header("Location: ../appointments_list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../appointments_list.php?msg=" . urlencode("Appointment deleted successfully."));
    exit;
} else {
    $stmt->close();
    header("Location: ../appointments_list.php?msg=" . urlencode("Could not delete appointment."));
    exit;
}
?>
