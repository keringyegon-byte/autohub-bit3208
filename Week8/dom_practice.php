<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOM Manipulation Practice - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dom_demo.css">
</head>
<body>

    <div class="demo-page">
        <h1>Week 3 - Task 2: DOM Manipulation Practice</h1>
        <p class="intro">
            This page is a sandbox to practice the three DOM skills from
            the Week 3 lesson: dynamic menus, interactive buttons, and a
            live text preview. None of this is part of the final
            MediCare system - it is practice only.
        </p>

        <!-- ===== 1. Dynamic Menu (hide/show elements) ===== -->
        <section class="demo-block">
            <h2>1. Dynamic Menu</h2>
            <button id="menuToggleBtn">Open Menu</button>
            <nav id="dynamicMenu" class="dynamic-menu hidden">
                <a href="#">Dashboard</a>
                <a href="#">Patients</a>
                <a href="#">Appointments</a>
                <a href="#">Logout</a>
            </nav>
        </section>

        <!-- ===== 2. Interactive Buttons (click handling, changing content) ===== -->
        <section class="demo-block">
            <h2>2. Interactive Buttons</h2>
            <button id="colorBtn">Change Background Color</button>
            <button id="counterBtn">Clicked: <span id="clickCount">0</span> times</button>
            <p id="buttonMessage"></p>
        </section>

        <!-- ===== 3. Live Text Preview ===== -->
        <section class="demo-block">
            <h2>3. Live Text Preview</h2>
            <label for="previewInput">Type a message:</label>
            <input type="text" id="previewInput" placeholder="Start typing...">
            <div class="preview-box">
                <p id="livePreview">Your text will appear here as you type.</p>
            </div>
        </section>
    </div>

    <script src="js/dom_demo.js"></script>
</body>
</html>
