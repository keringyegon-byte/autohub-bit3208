<?php
/**
 * MediCare Clinic Management System
 * Week 6/7 - CRUD: Appointments (UPDATE - show prefilled form)
 *
 * Week 7 update: restricted to Admin/Receptionist.
 */

$basePath = "../";
require_once("../includes/auth_check.php");
require_role(['admin', 'receptionist'], $basePath);

include("../includes/connection.php");

if (!isset($_GET['id'])) {
    header("Location: ../appointments_list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: ../appointments_list.php?msg=" . urlencode("Appointment not found."));
    exit;
}

$appointment = $result->fetch_assoc();
$stmt->close();

$patientsResult = mysqli_query($conn,
    "SELECT patients.id, users.fullname FROM patients
     JOIN users ON patients.user_id = users.id
     ORDER BY users.fullname"
);

$doctorsResult = mysqli_query($conn,
    "SELECT doctors.id, users.fullname, doctors.specialization FROM doctors
     JOIN users ON doctors.user_id = users.id
     ORDER BY users.fullname"
);

// Convert the stored "Y-m-d H:i:s" datetime into the format the
// HTML datetime-local input expects: "Y-m-dTH:i"
$dateForInput = str_replace(' ', 'T', substr($appointment['appointment_date'], 0, 16));

$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Edit Appointment</h2>
        <p class="sub">Update appointment #<?php echo $appointment['id']; ?></p>

        <?php if ($error): ?>
            <p class="error-msg" style="margin-bottom:10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="appointment_actions.php?action=edit" method="post">
            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">

            <label for="patient_id">Patient</label>
            <select id="patient_id" name="patient_id" required>
                <?php while ($p = mysqli_fetch_assoc($patientsResult)): ?>
                    <option value="<?php echo $p['id']; ?>"
                        <?php echo ($p['id'] == $appointment['patient_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['fullname']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="doctor_id">Doctor</label>
            <select id="doctor_id" name="doctor_id" required>
                <?php while ($d = mysqli_fetch_assoc($doctorsResult)): ?>
                    <option value="<?php echo $d['id']; ?>"
                        <?php echo ($d['id'] == $appointment['doctor_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($d['fullname'] . " (" . $d['specialization'] . ")"); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="appointment_date">Date and Time</label>
            <input type="datetime-local" id="appointment_date" name="appointment_date"
                   value="<?php echo $dateForInput; ?>" required>

            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $statusOption): ?>
                    <option value="<?php echo $statusOption; ?>"
                        <?php echo ($appointment['status'] === $statusOption) ? 'selected' : ''; ?>>
                        <?php echo ucfirst($statusOption); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="notes">Notes</label>
            <input type="text" id="notes" name="notes" value="<?php echo htmlspecialchars($appointment['notes']); ?>">

            <button type="submit">Update Appointment</button>
        </form>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            <a href="../appointments_list.php">Back to Appointments List</a>
        </p>
    </div>

</body>
</html>
