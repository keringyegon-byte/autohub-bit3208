<?php
/**
 * MediCare Clinic Management System
 * Week 4 - Task 1: Dynamic Welcome Page
 *
 * register_process.php redirects here after a successful save,
 * passing the patient's name in the URL. This demonstrates the
 * Week 4 example pattern:
 *   $name = $_GET['username']; echo "Welcome " . $name;
 * except we use $_GET['name'] since that's what we passed along.
 */

$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : "Patient";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="hello-box">
        <h1>Welcome, <?php echo $name; ?>!</h1>
        <p>Your MediCare account has been created successfully.</p>
        <p><a href="login.php">Click here to log in</a></p>
    </div>
</body>
</html>
