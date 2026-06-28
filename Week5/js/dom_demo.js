/**
 * MediCare Clinic Management System
 * Week 3 - Task 2: DOM Manipulation Practice
 *
 * Three small, separate demos in this file:
 *   1. Dynamic menu  - show/hide an element
 *   2. Interactive buttons - respond to clicks, update content
 *   3. Live text preview - update the page as the user types
 */


// ===== 1. Dynamic Menu =====
const menuToggleBtn = document.getElementById("menuToggleBtn");
const dynamicMenu = document.getElementById("dynamicMenu");

menuToggleBtn.addEventListener("click", function () {
    // classList.toggle adds the class if it's missing, removes it if present.
    dynamicMenu.classList.toggle("hidden");

    // Change the button text depending on the menu's current state.
    if (dynamicMenu.classList.contains("hidden")) {
        menuToggleBtn.textContent = "Open Menu";
    } else {
        menuToggleBtn.textContent = "Close Menu";
    }
});


// ===== 2. Interactive Buttons =====
const colorBtn = document.getElementById("colorBtn");
const counterBtn = document.getElementById("counterBtn");
const clickCountSpan = document.getElementById("clickCount");
const buttonMessage = document.getElementById("buttonMessage");

// A small list of background colors to cycle through.
const colorOptions = ["#ffffff", "#eaf2f8", "#fdf2e9", "#eafaf1"];
let colorIndex = 0;

colorBtn.addEventListener("click", function () {
    colorIndex = (colorIndex + 1) % colorOptions.length;
    document.body.style.backgroundColor = colorOptions[colorIndex];
    buttonMessage.textContent = "Background color changed!";
});

let clickCount = 0;

counterBtn.addEventListener("click", function () {
    clickCount++;
    clickCountSpan.textContent = clickCount;
});


// ===== 3. Live Text Preview =====
const previewInput = document.getElementById("previewInput");
const livePreview = document.getElementById("livePreview");

previewInput.addEventListener("input", function () {
    // If the box is empty, show the placeholder message instead of nothing.
    livePreview.textContent = previewInput.value === ""
        ? "Your text will appear here as you type."
        : previewInput.value;
});
