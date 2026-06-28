<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Doctor Dashboard
 *
 * Matches the doctor_dashboard_wireframe.png designed in Week 2:
 * a doctor sees ONLY their own appointments and assigned patients,
 * not the full lists every other role can see.
 *
 * The key line that makes this "restricted" is the WHERE clause
 * tying every query to the logged-in doctor's own doctor.id - a
 * doctor can never query another doctor's data, even by guessing
 * a different ID, because the ID always comes from $_SESSION,
 * never from the URL or a form field.
 */

require_once("includes/auth_check.php");
require_role(['doctor']);

include("includes/connection.php");

// Find this doctor's own "doctors.id" using their logged-in user_id.
// We need this because appointments links to doctors.id, not
// directly to users.id.
$doctorStmt = $conn->prepare("SELECT id, specialization FROM doctors WHERE user_id = ?");
$doctorStmt->bind_param("i", $_SESSION['user_id']);
$doctorStmt->execute();
$doctorRow = $doctorStmt->get_result()->fetch_assoc();
$doctorStmt->close();

$doctorId = $doctorRow['id'] ?? 0;

// Today's appointments for this doctor only.
$appointmentsStmt = $conn->prepare(
    "SELECT appointments.id, users.fullname AS patient_name,
            appointments.appointment_date, appointments.status
     FROM appointments
     JOIN patients ON appointments.patient_id = patients.id
     JOIN users ON patients.user_id = users.id
     WHERE appointments.doctor_id = ?
     AND DATE(appointments.appointment_date) = CURDATE()
     ORDER BY appointments.appointment_date ASC"
);
$appointmentsStmt->bind_param("i", $doctorId);
$appointmentsStmt->execute();
$appointmentsResult = $appointmentsStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

    <div class="dashboard-layout">
        <nav class="sidebar">
            <p class="brand">MediCare</p>
            <a href="doctor_dashboard.php" class="nav-item active">My Schedule</a>
            <a href="logout.php" class="nav-item">Logout</a>
        </nav>

        <main class="dashboard-content">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h1>
            <p style="font-size:13px; color:#777; margin-top:-10px;">
                Specialization: <?php echo htmlspecialchars($doctorRow['specialization'] ?? 'Not set'); ?>
            </p>

            <h2>Today's Appointments</h2>
            <div class="crud-table-wrapper">
            <table class="crud-table">
                <tr><th>Time</th><th>Patient</th><th>Status</th></tr>
                <?php if ($appointmentsResult->num_rows > 0): ?>
                    <?php while ($row = $appointmentsResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date("g:i A", strtotime($row['appointment_date'])); ?></td>
                            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No appointments scheduled for today.</td></tr>
                <?php endif; ?>
            </table>
            </div>

            <p style="font-size:11px; color:#999; margin-top:16px;">
                Doctors can only view their own schedule - this page never shows
                another doctor's appointments or patients.
            </p>
        </main>
    </div>

</body>
</html>
