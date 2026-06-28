<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Showcase - Week 8 Task 2</title>
    <link rel="stylesheet" href="products.css">
</head>
<body>

    <!--
        Week 8 - Task 2: Responsive Product Showcase
        Scenario adapted to fit the MediCare theme: a small showcase
        of clinic supplies instead of a generic business. Requirements
        from the lesson: 4 products (image, name, description, price),
        CSS Grid, responsive images, mobile-first, 2+ breakpoints.
    -->

    <header class="showcase-header">
        <h1>MediCare Supplies</h1>
        <p>A few essentials available at our front desk</p>
    </header>

    <main class="cards">

        <div class="card">
            <img src="https://placehold.co/300x200/eaf2f8/1b6ca8?text=First+Aid+Kit" alt="First aid kit">
            <h2>First Aid Kit</h2>
            <p class="card-desc">Compact kit with bandages, antiseptic wipes, and basic tools for minor injuries.</p>
            <p class="card-price">KES 1,200</p>
        </div>

        <div class="card">
            <img src="https://placehold.co/300x200/eaf2f8/1b6ca8?text=Digital+Thermometer" alt="Digital thermometer">
            <h2>Digital Thermometer</h2>
            <p class="card-desc">Fast, accurate readings with a large display, suitable for all ages.</p>
            <p class="card-price">KES 800</p>
        </div>

        <div class="card">
            <img src="https://placehold.co/300x200/eaf2f8/1b6ca8?text=Blood+Pressure+Monitor" alt="Blood pressure monitor">
            <h2>Blood Pressure Monitor</h2>
            <p class="card-desc">Automatic upper-arm monitor for easy at-home blood pressure tracking.</p>
            <p class="card-price">KES 3,500</p>
        </div>

        <div class="card">
            <img src="https://placehold.co/300x200/eaf2f8/1b6ca8?text=Hand+Sanitizer" alt="Hand sanitizer bottle">
            <h2>Hand Sanitizer (500ml)</h2>
            <p class="card-desc">Alcohol-based sanitizer gel, kills 99.9% of common germs on contact.</p>
            <p class="card-price">KES 350</p>
        </div>

    </main>

</body>
</html>
