<?php
/**
 * MediCare Clinic Management System
 * Week 5 - Task 4: CRUD - CREATE
 *
 * This form is used by Admin/Receptionist to manually add a
 * patient (different from register.php, which is patient
 * self-registration from Week 4). Since "patients" requires a
 * user_id, this form creates BOTH a users row and a patients
 * row together in one submission.
 */

include("../includes/connection.php");
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Add Patient</h2>
        <p class="sub">Create a new patient record</p>

        <?php if ($error): ?>
            <p class="error-msg" style="margin-bottom:10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="patient_actions.php?action=add" method="post">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Jane Mwangi" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="name@example.com" required>

            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob">

            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" placeholder="07XXXXXXXX">

            <label for="address">Address</label>
            <input type="text" id="address" name="address" placeholder="Town, street">

            <button type="submit">Save Patient</button>
        </form>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            <a href="../patients_list.php">Back to Patients List</a>
        </p>
    </div>

</body>
</html>
