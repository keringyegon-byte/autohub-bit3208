<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Profile Page - Week 8 Task 1</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>

    <!--
        Week 8 - Task 1: Responsive Personal Profile Page
        Requirements from the lesson: name, profile picture, about
        section, contact information. Built mobile-first with
        Flexbox, a responsive image, and two media query breakpoints.
    -->

    <div class="profile-card">

        <div class="profile-header">
            <!-- A placeholder image is used here since no real photo
                 was provided. max-width:100% in profile.css means
                 this never overflows its container on any screen size. -->
            <img src="https://placehold.co/200x200/1b6ca8/ffffff?text=Photo"
                 alt="Profile photo placeholder" class="profile-photo">

            <div class="profile-name-block">
                <h1>Jane Mwangi</h1>
                <p class="profile-title">BIT3208 Student &middot; Web Developer</p>
            </div>
        </div>

        <section class="profile-section">
            <h2>About</h2>
            <p>
                I'm a student building the MediCare Clinic Management System
                as my BIT3208 practical project. This profile page is a
                standalone Week 8 exercise practicing responsive layout
                techniques: Flexbox, media queries, and flexible images.
            </p>
        </section>

        <section class="profile-section">
            <h2>Contact</h2>
            <ul class="contact-list">
                <li><strong>Email:</strong> jane.mwangi@example.com</li>
                <li><strong>Phone:</strong> +254 700 000 000</li>
                <li><strong>Location:</strong> Nairobi, Kenya</li>
            </ul>
        </section>

    </div>

</body>
</html>
