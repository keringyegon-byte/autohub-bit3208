<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - CRUD: Doctors (UPDATE - show prefilled form)
 *
 * Week 7 update: restricted to Admin only.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin'], $basePath);

include("../includes/connection.php");

if (!isset($_GET['id'])) {
    header("Location: ../doctors_list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT doctors.id, users.id AS user_id, users.fullname, users.email,
            doctors.specialization, doctors.phone
     FROM doctors
     JOIN users ON doctors.user_id = users.id
     WHERE doctors.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: ../doctors_list.php?msg=" . urlencode("Doctor not found."));
    exit;
}

$doctor = $result->fetch_assoc();
$stmt->close();

$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Edit Doctor</h2>
        <p class="sub">Update doctor record #<?php echo $doctor['id']; ?></p>

        <?php if ($error): ?>
            <p class="error-msg" style="margin-bottom:10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="doctor_actions.php?action=edit" method="post">
            <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
            <input type="hidden" name="user_id" value="<?php echo $doctor['user_id']; ?>">

            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($doctor['fullname']); ?>" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($doctor['email']); ?>" required>

            <label for="specialization">Specialization</label>
            <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($doctor['phone']); ?>">

            <button type="submit">Update Doctor</button>
        </form>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            <a href="../doctors_list.php">Back to Doctors List</a>
        </p>
    </div>

</body>
</html>
