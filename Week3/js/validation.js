/**
 * MediCare Clinic Management System
 * Week 3 - Task 1: JavaScript Form Validation
 *
 * This file validates the patient registration form BEFORE it is
 * ever sent to the server. It does not talk to PHP or MySQL yet -
 * that connection is built in Week 4. The goal this week is to
 * practice: variables, functions, events, and input handling.
 */

// ---- Step 1: Get references to the form and its fields ----
// "Variables" step from Task 1: storing elements so we don't have
// to search the page every time we need them.
const form = document.getElementById("registrationForm");
const fullnameInput = document.getElementById("fullname");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirmPassword");

const fullnameError = document.getElementById("fullnameError");
const emailError = document.getElementById("emailError");
const confirmError = document.getElementById("confirmError");
const strengthBar = document.getElementById("strengthBar");
const strengthText = document.getElementById("strengthText");
const formSuccess = document.getElementById("formSuccess");


/**
 * Checks whether a typed email looks valid.
 * Uses a simple regular expression: text@text.text
 * This is the "Email validation" practical activity from Task 1.
 */
function isValidEmail(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}


/**
 * Checks the strength of a password and returns a score from 0 to 4.
 * This is the "Password strength checker" practical activity.
 *
 * Scoring rules (simple, beginner-friendly):
 *   +1 if length is 8 or more
 *   +1 if it contains a lowercase letter
 *   +1 if it contains an uppercase letter
 *   +1 if it contains a number or special character
 */
function getPasswordStrength(password) {
    let score = 0;

    if (password.length >= 8) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9!@#$%^&*]/.test(password)) score++;

    return score;
}


/**
 * Updates the strength meter bar and label as the user types.
 * This shows "input handling" - reacting live to what the user types.
 */
function updateStrengthMeter() {
    const password = passwordInput.value;
    const score = getPasswordStrength(password);

    // Map score (0-4) to a width percentage and color/label
    const levels = [
        { width: "0%",   color: "#eee",    label: "" },
        { width: "25%",  color: "#d9534f", label: "Weak" },
        { width: "50%",  color: "#f0ad4e", label: "Fair" },
        { width: "75%",  color: "#5bc0de", label: "Good" },
        { width: "100%", color: "#4caf50", label: "Strong" }
    ];

    const level = levels[score];
    strengthBar.style.width = level.width;
    strengthBar.style.backgroundColor = level.color;
    strengthText.textContent = password.length > 0 ? level.label : "";
}


/**
 * Validates the full name field.
 * Rule: must not be empty, and must contain at least two words
 * (a simple stand-in for "first name + last name").
 */
function validateFullname() {
    const value = fullnameInput.value.trim();

    if (value === "") {
        showError(fullnameInput, fullnameError, "Full name is required.");
        return false;
    }
    if (value.split(" ").length < 2) {
        showError(fullnameInput, fullnameError, "Please enter your first and last name.");
        return false;
    }
    showSuccess(fullnameInput, fullnameError);
    return true;
}


/**
 * Validates the email field using isValidEmail().
 */
function validateEmail() {
    const value = emailInput.value.trim();

    if (value === "") {
        showError(emailInput, emailError, "Email is required.");
        return false;
    }
    if (!isValidEmail(value)) {
        showError(emailInput, emailError, "Please enter a valid email address.");
        return false;
    }
    showSuccess(emailInput, emailError);
    return true;
}


/**
 * Validates that password and confirm-password match,
 * and that the password meets a minimum strength.
 */
function validatePasswords() {
    const password = passwordInput.value;
    const confirm = confirmPasswordInput.value;
    let isValid = true;

    if (getPasswordStrength(password) < 2) {
        strengthText.textContent = "Password is too weak.";
        isValid = false;
    }

    if (confirm === "") {
        showError(confirmPasswordInput, confirmError, "Please confirm your password.");
        isValid = false;
    } else if (password !== confirm) {
        showError(confirmPasswordInput, confirmError, "Passwords do not match.");
        isValid = false;
    } else {
        showSuccess(confirmPasswordInput, confirmError);
    }

    return isValid;
}


/**
 * Small helper functions to mark a field as invalid/valid
 * and display (or clear) its error message.
 */
function showError(inputEl, errorEl, message) {
    inputEl.classList.add("invalid");
    inputEl.classList.remove("valid");
    errorEl.textContent = message;
}

function showSuccess(inputEl, errorEl) {
    inputEl.classList.add("valid");
    inputEl.classList.remove("invalid");
    errorEl.textContent = "";
}


// ---- Step 2: Attach event listeners ----
// "Events" step from Task 1: running our functions when the user
// types or submits the form, instead of only checking once at the end.

passwordInput.addEventListener("input", updateStrengthMeter);
emailInput.addEventListener("blur", validateEmail);
fullnameInput.addEventListener("blur", validateFullname);
confirmPasswordInput.addEventListener("blur", validatePasswords);

form.addEventListener("submit", function (event) {
    // Stop the form from actually submitting - Week 3 is JS-only practice.
    event.preventDefault();

    const nameOk = validateFullname();
    const emailOk = validateEmail();
    const passwordsOk = validatePasswords();

    if (nameOk && emailOk && passwordsOk) {
        formSuccess.textContent = "All fields look valid! (In Week 4 this will be sent to PHP.)";
    } else {
        formSuccess.textContent = "";
        alert("Please fix the highlighted fields before continuing.");
    }
});
