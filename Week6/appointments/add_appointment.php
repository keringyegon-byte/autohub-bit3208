<?php
/**
 * MediCare Clinic Management System
 * Week 6 - CRUD: Appointments (CREATE)
 *
 * Unlike add_patient.php / add_doctor.php, this form does NOT
 * create a new user. It links two EXISTING people together: a
 * patient and a doctor, both already saved through their own
 * CRUD pages. So instead of text inputs, we use <select> dropdowns
 * populated by querying the patients and doctors tables.
 */

include("../includes/connection.php");
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

// Build the patient dropdown options
$patientsResult = mysqli_query($conn,
    "SELECT patients.id, users.fullname FROM patients
     JOIN users ON patients.user_id = users.id
     ORDER BY users.fullname"
);

// Build the doctor dropdown options
$doctorsResult = mysqli_query($conn,
    "SELECT doctors.id, users.fullname, doctors.specialization FROM doctors
     JOIN users ON doctors.user_id = users.id
     ORDER BY users.fullname"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Book Appointment</h2>
        <p class="sub">Link a patient with a doctor</p>

        <?php if ($error): ?>
            <p class="error-msg" style="margin-bottom:10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (mysqli_num_rows($patientsResult) === 0 || mysqli_num_rows($doctorsResult) === 0): ?>
            <p class="error-msg">
                You need at least one patient and one doctor before booking an appointment.
                Add them first from the Patients and Doctors pages.
            </p>
        <?php else: ?>

        <form action="appointment_actions.php?action=add" method="post">
            <label for="patient_id">Patient</label>
            <select id="patient_id" name="patient_id" required>
                <option value="">Select patient</option>
                <?php while ($p = mysqli_fetch_assoc($patientsResult)): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['fullname']); ?></option>
                <?php endwhile; ?>
            </select>

            <label for="doctor_id">Doctor</label>
            <select id="doctor_id" name="doctor_id" required>
                <option value="">Select doctor</option>
                <?php while ($d = mysqli_fetch_assoc($doctorsResult)): ?>
                    <option value="<?php echo $d['id']; ?>">
                        <?php echo htmlspecialchars($d['fullname'] . " (" . $d['specialization'] . ")"); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="appointment_date">Date and Time</label>
            <input type="datetime-local" id="appointment_date" name="appointment_date" required>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
            </select>

            <label for="notes">Notes</label>
            <input type="text" id="notes" name="notes" placeholder="Reason for visit (optional)">

            <button type="submit">Book Appointment</button>
        </form>

        <?php endif; ?>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            <a href="../appointments_list.php">Back to Appointments List</a>
        </p>
    </div>

</body>
</html>
