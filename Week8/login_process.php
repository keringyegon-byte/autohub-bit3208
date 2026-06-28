<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Login Processing with Role-Based Redirect
 *
 * Builds on Week 4's login_process.php. The credential-checking
 * logic (prepared statement lookup + password_verify) is unchanged.
 * What's new this week: after login succeeds, we send each role to
 * its OWN dashboard instead of one shared welcome_session.php page.
 */

session_start();
include("includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: login.php?error=" . urlencode("Please enter both email and password."));
    exit;
}

$stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: login.php?error=" . urlencode("No account found with that email."));
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

if (!password_verify($password, $user['password'])) {
    header("Location: login.php?error=" . urlencode("Incorrect password."));
    exit;
}

// ---- Login successful: start the session ----
// We store both a nested array (kept from Week 4, in case other
// pages still read $_SESSION['user']['fullname'] etc.) AND flat
// $_SESSION['user_id'] / $_SESSION['role'] keys, since that's the
// simpler shape includes/auth_check.php checks against.
$_SESSION['user'] = [
    'id' => $user['id'],
    'fullname' => $user['fullname'],
    'role' => $user['role']
];
$_SESSION['user_id'] = $user['id'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['role'] = $user['role'];

// ---- Redirect based on role ----
switch ($user['role']) {
    case 'admin':
        header("Location: admin_dashboard.php");
        break;
    case 'doctor':
        header("Location: doctor_dashboard.php");
        break;
    case 'receptionist':
        header("Location: receptionist_dashboard.php");
        break;
    case 'patient':
        header("Location: patient_dashboard.php");
        break;
    default:
        header("Location: login.php?error=" . urlencode("Unknown account role."));
}
exit;
?>
