<?php
/**
 * MediCare Clinic Management System
 * Week 5 - Task 4: CRUD - UPDATE (Part 1: show the prefilled form)
 *
 * Loads the existing patient by id and pre-fills the form fields,
 * so the receptionist/admin can see the current data before
 * changing it. The actual saving happens in patient_actions.php.
 */

include("../includes/connection.php");

if (!isset($_GET['id'])) {
    header("Location: ../patients_list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT patients.id, users.id AS user_id, users.fullname, users.email,
            patients.dob, patients.gender, patients.phone, patients.address
     FROM patients
     JOIN users ON patients.user_id = users.id
     WHERE patients.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: ../patients_list.php?msg=" . urlencode("Patient not found."));
    exit;
}

$patient = $result->fetch_assoc();
$stmt->close();

$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Edit Patient</h2>
        <p class="sub">Update patient record #<?php echo $patient['id']; ?></p>

        <?php if ($error): ?>
            <p class="error-msg" style="margin-bottom:10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="patient_actions.php?action=edit" method="post">
            <!-- Hidden fields carry the ids forward without the user seeing them -->
            <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
            <input type="hidden" name="user_id" value="<?php echo $patient['user_id']; ?>">

            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($patient['fullname']); ?>" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>

            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($patient['dob']); ?>">

            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="male" <?php echo $patient['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                <option value="female" <?php echo $patient['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                <option value="other" <?php echo $patient['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>">

            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($patient['address']); ?>">

            <button type="submit">Update Patient</button>
        </form>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            <a href="../patients_list.php">Back to Patients List</a>
        </p>
    </div>

</body>
</html>
