<?php
/**
 * MediCare Clinic Management System
 * Week 6 - CRUD: Doctors (CREATE)
 *
 * Same two-table pattern as Week 5's add_patient.php: a doctor
 * needs a "users" row (for login later in Week 7) AND a "doctors"
 * row (for specialization/phone).
 */

include("../includes/connection.php");
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Add Doctor</h2>
        <p class="sub">Create a new doctor record</p>

        <?php if ($error): ?>
            <p class="error-msg" style="margin-bottom:10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="doctor_actions.php?action=add" method="post">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Dr. Otieno" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="name@medicare.test" required>

            <label for="specialization">Specialization</label>
            <input type="text" id="specialization" name="specialization" placeholder="Pediatrics" required>

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" placeholder="07XXXXXXXX">

            <button type="submit">Save Doctor</button>
        </form>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            <a href="../doctors_list.php">Back to Doctors List</a>
        </p>
    </div>

</body>
</html>
