<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request-Response Practice - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
</head>
<body>
    <div class="form-card">
        <h2>Request-Response Practice</h2>
        <p class="sub">Week 4 - Task 1: Server-Side Programming Basics</p>

        <!--
            This page demonstrates the request-response cycle in its
            simplest form, matching the Week 4 lesson example:
                $name = $_POST['username'];
                echo "Welcome " . $name;
            The form sends a POST request to itself (action="" means
            "submit to this same file"), and the PHP block below reads
            the data straight back out of $_POST.
        -->
        <form method="post" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter any name">
            <button type="submit">Submit</button>
        </form>

        <?php
        // Step 1: the browser sends a POST request to this same file.
        // Step 2: PHP runs on the server and reads $_POST['username'].
        // Step 3: PHP sends back HTML containing the welcome message.
        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['username'])) {
            $name = htmlspecialchars($_POST['username']);
            echo "<p class='form-success'>Welcome " . $name . "</p>";
        }
        ?>
    </div>
</body>
</html>
