<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Patient Dashboard
 *
 * Matches the patient_dashboard_wireframe.png from Week 2: a
 * patient can only see THEIR OWN appointment history, never
 * another patient's. The WHERE clause below is tied to the
 * logged-in patient's own patients.id (looked up from their
 * user_id), so there is no way for a patient to view someone
 * else's appointments by editing the URL - their identity comes
 * entirely from the session.
 */

require_once("includes/auth_check.php");
require_role(['patient']);

include("includes/connection.php");

// Find this patient's own "patients.id" using their logged-in user_id.
$patientStmt = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$patientStmt->bind_param("i", $_SESSION['user_id']);
$patientStmt->execute();
$patientRow = $patientStmt->get_result()->fetch_assoc();
$patientStmt->close();

$patientId = $patientRow['id'] ?? 0;

$appointmentsStmt = $conn->prepare(
    "SELECT appointments.id, du.fullname AS doctor_name, doctors.specialization,
            appointments.appointment_date, appointments.status
     FROM appointments
     JOIN doctors ON appointments.doctor_id = doctors.id
     JOIN users du ON doctors.user_id = du.id
     WHERE appointments.patient_id = ?
     ORDER BY appointments.appointment_date DESC"
);
$appointmentsStmt->bind_param("i", $patientId);
$appointmentsStmt->execute();
$appointmentsResult = $appointmentsStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

    <div class="dashboard-layout">
        <nav class="sidebar">
            <p class="brand">MediCare</p>
            <a href="patient_dashboard.php" class="nav-item active">My Appointments</a>
            <a href="logout.php" class="nav-item">Logout</a>
        </nav>

        <main class="dashboard-content">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h1>

            <h2>My Appointment History</h2>
            <div class="crud-table-wrapper">
            <table class="crud-table">
                <tr><th>Date/Time</th><th>Doctor</th><th>Specialization</th><th>Status</th></tr>
                <?php if ($appointmentsResult->num_rows > 0): ?>
                    <?php while ($row = $appointmentsResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">You have no appointments yet.</td></tr>
                <?php endif; ?>
            </table>
            </div>

            <p style="font-size:11px; color:#999; margin-top:16px;">
                You can only see your own appointments here - this page has
                no way to view another patient's records.
            </p>
        </main>
    </div>

</body>
</html>
