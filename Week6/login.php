<?php
// session_start() must run before ANY HTML output, so it goes first
// in the file even though this page mostly displays a login form.
session_start();

// If someone is already logged in, send them straight to the
// session welcome page instead of showing the login form again.
if (isset($_SESSION['user'])) {
    header("Location: welcome_session.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>MediCare Clinic</h2>
        <p class="sub">Login</p>

        <?php
        // login_process.php sends us back here with ?error=... if the
        // username/password did not match a record in the database.
        if (isset($_GET['error'])) {
            $error = htmlspecialchars($_GET['error']);
            echo "<p class='error-msg' style='margin-bottom:10px;'>$error</p>";
        }
        ?>

        <form action="login_process.php" method="post">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="name@example.com">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="********">

            <button type="submit">Login</button>
        </form>

        <p style="font-size:12px; text-align:center; margin-top:14px;">
            No account? <a href="register.php">Register as patient</a>
        </p>
    </div>

</body>
</html>
