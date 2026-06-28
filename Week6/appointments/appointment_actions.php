<?php
/**
 * MediCare Clinic Management System
 * Week 6 - CRUD: Appointments (CREATE and UPDATE processing)
 *
 * Simpler than patient_actions.php / doctor_actions.php because
 * appointments doesn't touch the "users" table at all - it only
 * links IDs that already exist in patients and doctors.
 */

include("../includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../appointments_list.php");
    exit;
}

$action = $_GET['action'] ?? '';

$patientId = (int) ($_POST['patient_id'] ?? 0);
$doctorId = (int) ($_POST['doctor_id'] ?? 0);
$appointmentDateRaw = $_POST['appointment_date'] ?? '';
$status = $_POST['status'] ?? 'pending';
$notes = trim($_POST['notes'] ?? '');

// Convert the "Y-m-dTH:i" value from the datetime-local input
// back into MySQL's expected "Y-m-d H:i:s" format.
$appointmentDate = str_replace('T', ' ', $appointmentDateRaw);
if (strlen($appointmentDate) === 16) {
    $appointmentDate .= ':00';
}

if ($patientId === 0 || $doctorId === 0 || $appointmentDateRaw === '') {
    $back = $action === 'edit' ? "edit_appointment.php?id=" . (int)($_POST['appointment_id'] ?? 0) : "add_appointment.php";
    header("Location: $back&error=" . urlencode("Patient, doctor, and date/time are all required."));
    exit;
}

$allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];
if (!in_array($status, $allowedStatuses)) {
    $status = 'pending';
}


// ============================================================
// CREATE
// ============================================================
if ($action === 'add') {

    $stmt = $conn->prepare(
        "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status, notes)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("iisss", $patientId, $doctorId, $appointmentDate, $status, $notes);
    $stmt->execute();
    $stmt->close();

    header("Location: ../appointments_list.php?msg=" . urlencode("Appointment booked successfully."));
    exit;
}


// ============================================================
// UPDATE
// ============================================================
if ($action === 'edit') {

    $appointmentId = (int) ($_POST['appointment_id'] ?? 0);

    if ($appointmentId === 0) {
        header("Location: ../appointments_list.php?msg=" . urlencode("Invalid appointment record."));
        exit;
    }

    $stmt = $conn->prepare(
        "UPDATE appointments
         SET patient_id = ?, doctor_id = ?, appointment_date = ?, status = ?, notes = ?
         WHERE id = ?"
    );
    $stmt->bind_param("iisssi", $patientId, $doctorId, $appointmentDate, $status, $notes, $appointmentId);
    $stmt->execute();
    $stmt->close();

    header("Location: ../appointments_list.php?msg=" . urlencode("Appointment updated successfully."));
    exit;
}


header("Location: ../appointments_list.php?msg=" . urlencode("Unknown action."));
exit;
?>
