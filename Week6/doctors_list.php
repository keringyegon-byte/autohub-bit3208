<?php
/**
 * MediCare Clinic Management System
 * Week 6 - CRUD: Doctors (READ)
 *
 * Same pattern as Week 5's patients_list.php: doctors.specialization
 * and doctors.phone live in "doctors", while the doctor's name and
 * email live in "users", so we JOIN the two tables together.
 */

include("includes/connection.php");

$sql = "SELECT doctors.id, users.fullname, users.email,
               doctors.specialization, doctors.phone
        FROM doctors
        JOIN users ON doctors.user_id = users.id
        ORDER BY doctors.id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/crud.css">
</head>
<body>

    <div class="crud-page">
        <div class="crud-header">
            <h1>Doctors</h1>
            <a href="doctors/add_doctor.php" class="btn-add">+ Add Doctor</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <p class="crud-message"><?php echo htmlspecialchars($_GET['msg']); ?></p>
        <?php endif; ?>

        <table class="crud-table">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Specialization</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td>
                            <a href="doctors/edit_doctor.php?id=<?php echo $row['id']; ?>">Edit</a>
                            |
                            <a href="doctors/delete_doctor.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Delete this doctor record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No doctors found yet. Click "Add Doctor" to create one.</td></tr>
            <?php endif; ?>
        </table>
    </div>

</body>
</html>
