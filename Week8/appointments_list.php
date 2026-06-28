<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - CRUD: Appointments (READ)
 *
 * Week 7 update: restricted to Admin and Receptionist. Doctors and
 * Patients see only their OWN appointments through doctor_dashboard.php
 * and patient_dashboard.php - this full cross-everyone list is a
 * staff-only management view.
 */

require_once("includes/auth_check.php");
require_role(['admin', 'receptionist']);

include("includes/connection.php");

$sql = "SELECT appointments.id,
               pu.fullname AS patient_name,
               du.fullname AS doctor_name,
               doctors.specialization,
               appointments.appointment_date,
               appointments.status,
               appointments.notes
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.id
        JOIN users pu ON patients.user_id = pu.id
        JOIN doctors ON appointments.doctor_id = doctors.id
        JOIN users du ON doctors.user_id = du.id
        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($conn, $sql);

// For the Add Appointment dropdowns, we need a simple list of
// existing patients and doctors (built fully in add_appointment.php,
// but kept short here just so the page can show a quick count).
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

    <div class="crud-page">
        <div class="crud-header">
            <h1>Appointments</h1>
            <a href="appointments/add_appointment.php" class="btn-add">+ Book Appointment</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <p class="crud-message"><?php echo htmlspecialchars($_GET['msg']); ?></p>
        <?php endif; ?>

        <div class="crud-table-wrapper">
        <table class="crud-table">
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date/Time</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                        <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><?php echo htmlspecialchars($row['notes']); ?></td>
                        <td>
                            <a href="appointments/edit_appointment.php?id=<?php echo $row['id']; ?>">Edit</a>
                            |
                            <a href="appointments/delete_appointment.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Cancel and delete this appointment?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No appointments found yet. Click "Book Appointment" to create one.</td></tr>
            <?php endif; ?>
        </table>
        </div>
    </div>

</body>
</html>
