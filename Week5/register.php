<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
</head>
<body>

    <div class="form-card">
        <h2>Patient Registration</h2>
        <p class="sub">Create your MediCare account</p>

        <?php
        // ---- Display a message if we were redirected back here after a failed save ----
        // register_process.php redirects back here with ?error=... on failure.
        if (isset($_GET['error'])) {
            $error = htmlspecialchars($_GET['error']);
            echo "<p class='error-msg' style='margin-bottom:10px;'>$error</p>";
        }
        ?>

        <!--
            Week 4 change from Week 3: this form now actually submits.
            method="post" + action="register_process.php" sends the
            data to our PHP script instead of just being validated by JS.
            The JS validation from Week 3 still runs first, in the browser,
            as the first line of defense before PHP checks it again.
        -->
        <form id="registrationForm" action="register_process.php" method="post" novalidate>

            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Jane Mwangi">
            <span class="error-msg" id="fullnameError"></span>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="name@example.com">
            <span class="error-msg" id="emailError"></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="********">
            <div class="strength-meter">
                <div class="strength-bar" id="strengthBar"></div>
            </div>
            <span class="strength-text" id="strengthText"></span>

            <label for="confirmPassword">Confirm Password</label>
            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="********">
            <span class="error-msg" id="confirmError"></span>

            <button type="submit">Register</button>
        </form>
    </div>

    <script src="js/validation.js"></script>
</body>
</html>
