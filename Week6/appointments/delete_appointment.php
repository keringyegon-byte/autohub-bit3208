<?php
/**
 * MediCare Clinic Management System
 * Week 6 - CRUD: Appointments (DELETE)
 *
 * Simplest delete so far - appointments has no child tables and
 * doesn't touch "users", so we just delete the row directly.
 */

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
