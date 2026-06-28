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

        <!--
            Week 3 note: this form does NOT submit to PHP yet.
            That wiring happens in Week 4. For now, the "Register"
            button is only used to trigger JavaScript validation,
            so students can see validation working on its own first.
        -->
        <form id="registrationForm" novalidate>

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

            <p class="form-success" id="formSuccess"></p>
        </form>
    </div>

    <script src="js/validation.js"></script>
</body>
</html>
