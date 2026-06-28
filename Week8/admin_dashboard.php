<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - Admin Dashboard
 *
 * Week 7 update: this page is now restricted to the 'admin' role
 * only. Any other logged-in role (or anyone not logged in at all)
 * is redirected away before any of the queries below even run.
 */

require_once("includes/auth_check.php");
require_role(['admin']);

include("includes/connection.php");

$totalDoctors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM doctors"))['count'];
$totalPatients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM patients"))['count'];

$todayAppointmentsResult = mysqli_query($conn,
    "SELECT COUNT(*) AS count FROM appointments WHERE DATE(appointment_date) = CURDATE()"
);
$todayAppointments = mysqli_fetch_assoc($todayAppointmentsResult)['count'];

$doctorsResult = mysqli_query($conn,
    "SELECT doctors.id, users.fullname, doctors.specialization
     FROM doctors JOIN users ON doctors.user_id = users.id
     ORDER BY doctors.id DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <div class="dashboard-layout">
        <nav class="sidebar">
            <p class="brand">MediCare</p>
            <a href="admin_dashboard.php" class="nav-item active">Dashboard</a>
            <a href="doctors_list.php" class="nav-item">Doctors</a>
            <a href="patients_list.php" class="nav-item">Patients</a>
            <a href="appointments_list.php" class="nav-item">Appointments</a>
            <a href="logout.php" class="nav-item">Logout</a>
        </nav>

        <main class="dashboard-content">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h1>

            <div class="stats-row">
                <div class="stat-card">
                    <p class="stat-label">Total Doctors</p>
                    <p class="stat-value"><?php echo $totalDoctors; ?></p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Total Patients</p>
                    <p class="stat-value"><?php echo $totalPatients; ?></p>
                </div>
                <div class="stat-card">
                    <p class="stat-label">Today's Appointments</p>
                    <p class="stat-value"><?php echo $todayAppointments; ?></p>
                </div>
            </div>

            <h2>Manage Doctors</h2>
            <div class="crud-table-wrapper">
            <table class="crud-table">
                <tr>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Action</th>
                </tr>
                <?php if (mysqli_num_rows($doctorsResult) > 0): ?>
                    <?php while ($d = mysqli_fetch_assoc($doctorsResult)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($d['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($d['specialization']); ?></td>
                            <td><a href="doctors/edit_doctor.php?id=<?php echo $d['id']; ?>">Edit</a></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No doctors added yet.</td></tr>
                <?php endif; ?>
            </table>
            </div>
            <p style="margin-top:10px;"><a href="doctors_list.php">View all doctors &rarr;</a></p>
        </main>
    </div>

</body>
</html>
