<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Form Practice - MediCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>
    <div class="form-card">
        <h2>Simple Form Practice</h2>
        <p class="sub">Week 3 - Task 3: Forms Handling in PHP</p>

        <!--
            method="post" sends data privately in the request body
            (not visible in the URL), which is why login/registration
            forms always use POST instead of GET.
        -->
        <form action="simple_form_practice.php" method="post">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name">

            <button type="submit">Submit</button>
        </form>

        <?php
        // ---- This is the "form processor" part ----
        // $_SERVER["REQUEST_METHOD"] tells us how this page was loaded.
        // If it was loaded via POST, the form below has been submitted.
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Always check the field exists before using it, to avoid
            // PHP warnings if someone visits the page without submitting.
            if (!empty($_POST["name"])) {

                // htmlspecialchars() prevents basic HTML/JS injection when
                // we print user input back onto the page.
                $safeName = htmlspecialchars($_POST["name"]);
                echo "<p class='form-success'>Hello, $safeName! Your form was processed successfully by PHP.</p>";
            } else {
                echo "<p class='error-msg'>Please type your name before submitting.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
