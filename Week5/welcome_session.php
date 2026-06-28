<?php
/**
 * MediCare Clinic Management System
 * Week 4 - Task 3: Session-Based Welcome Page
 *
 * This page can ONLY be reached by someone with an active session
 * (i.e. someone who just logged in successfully). If $_SESSION['user']
 * is not set, we send them back to the login page.
 */

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="hello-box">
        <h1>Welcome, <?php echo htmlspecialchars($user['fullname']); ?>!</h1>
        <p>You are logged in as: <strong><?php echo htmlspecialchars($user['role']); ?></strong></p>
        <p>This is a simple session-based welcome page for Week 4.</p>
        <p>Full role-based dashboards (Admin / Doctor / Receptionist / Patient) are built in Week 7.</p>
        <p><a href="logout.php">Logout</a></p>
    </div>
</body>
</html>
