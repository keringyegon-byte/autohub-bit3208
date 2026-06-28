<?php
/**
 * MediCare Clinic Management System
 * Week 5 - Task 4: CRUD - READ
 *
 * Lists every patient by joining "patients" with "users" (since
 * the patient's name and email live in users, but their clinical
 * details like dob/gender/phone/address live in patients).
 *
 * Note: this page has no login check yet - that access control
 * (so only Admin/Receptionist can reach this page) is built in
 * Week 7. For now it is open so we can focus purely on CRUD.
 */

include("includes/connection.php");

$sql = "SELECT patients.id, users.fullname, users.email, patients.dob,
               patients.gender, patients.phone, patients.address
        FROM patients
        JOIN users ON patients.user_id = users.id
        ORDER BY patients.id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

    <div class="crud-page">
        <div class="crud-header">
            <h1>Patients</h1>
            <a href="patients/add_patient.php" class="btn-add">+ Add Patient</a>
        </div>

        <?php
        // patient_actions.php redirects back here with ?msg=... after add/edit/delete.
        if (isset($_GET['msg'])) {
            echo "<p class='crud-message'>" . htmlspecialchars($_GET['msg']) . "</p>";
        }
        ?>

        <table class="crud-table">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['dob']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td>
                            <a href="patients/edit_patient.php?id=<?php echo $row['id']; ?>">Edit</a>
                            |
                            <a href="patients/delete_patient.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Delete this patient record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No patients found yet. Click "Add Patient" to create one.</td></tr>
            <?php endif; ?>
        </table>
    </div>

</body>
</html>
