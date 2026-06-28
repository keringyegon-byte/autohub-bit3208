<?php
/**
 * MediCare Clinic Management System
 * Week 3 - Task 3: Welcome Message Page
 *
 * A simple PHP page that builds a welcome message using
 * variables, similar to a future "Welcome, [user]!" dashboard
 * header we will build in Week 7 once login is working.
 */

$clinicName = "MediCare Clinic";
$today = date("l, j F Y"); // e.g. "Thursday, 25 June 2026"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="hello-box">
        <h1>Welcome to <?php echo $clinicName; ?></h1>
        <p>Today is <?php echo $today; ?>.</p>
        <p>This page is a PHP syntax practice file for Week 3.</p>
    </div>
</body>
</html>
