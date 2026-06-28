<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Receptionist Dashboard
 *
 * Matches the receptionist_dashboard_wireframe.png from Week 2:
 * receptionist has full CRUD on patients/appointments, but no
 * link to manage doctors (that stays Admin-only).
 */

require_once("includes/auth_check.php");
require_role(['receptionist']);

include("includes/connection.php");

$upcomingResult = mysqli_query($conn,
    "SELECT appointments.id, pu.fullname AS patient_name, du.fullname AS doctor_name,
            appointments.appointment_date, appointments.status
     FROM appointments
     JOIN patients ON appointments.patient_id = patients.id
     JOIN users pu ON patients.user_id = pu.id
     JOIN doctors ON appointments.doctor_id = doctors.id
     JOIN users du ON doctors.user_id = du.id
     WHERE appointments.appointment_date >= NOW()
     ORDER BY appointments.appointment_date ASC
     LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

    <div class="dashboard-layout">
        <nav class="sidebar">
            <p class="brand">MediCare</p>
            <a href="receptionist_dashboard.php" class="nav-item active">Dashboard</a>
            <a href="patients/add_patient.php" class="nav-item">Register Patient</a>
            <a href="appointments/add_appointment.php" class="nav-item">Book Appointment</a>
            <a href="appointments_list.php" class="nav-item">All Appointments</a>
            <a href="logout.php" class="nav-item">Logout</a>
        </nav>

        <main class="dashboard-content">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h1>

            <h2>Upcoming Appointments</h2>
            <div class="crud-table-wrapper">
            <table class="crud-table">
                <tr><th>Patient</th><th>Doctor</th><th>Date/Time</th><th>Status</th></tr>
                <?php if (mysqli_num_rows($upcomingResult) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($upcomingResult)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No upcoming appointments.</td></tr>
                <?php endif; ?>
            </table>
            </div>

            <p style="margin-top:14px;">
                <a href="patients/add_patient.php">+ Register a new patient</a>
                &nbsp;|&nbsp;
                <a href="appointments/add_appointment.php">+ Book an appointment</a>
            </p>

            <p style="font-size:11px; color:#999; margin-top:16px;">
                Receptionist has full access to patients and appointments,
                but cannot manage doctor accounts (Admin only).
            </p>
        </main>
    </div>

</body>
</html>
