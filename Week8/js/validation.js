/**
 * MediCare Clinic Management System
 * Week 7 - Form Validation (carried forward from Week 4)
 *
 * Validates the patient registration form in the browser BEFORE
 * it is sent to PHP. PHP re-validates everything again on the
 * server in register_process.php - this is the first line of
 * defense only, never the only check.
 */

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

function isValidEmail(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

function getPasswordStrength(password) {
    let score = 0;
    if (password.length >= 8) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9!@#$%^&*]/.test(password)) score++;
    return score;
}

function updateStrengthMeter() {
    const password = passwordInput.value;
    const score = getPasswordStrength(password);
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

passwordInput.addEventListener("input", updateStrengthMeter);
emailInput.addEventListener("blur", validateEmail);
fullnameInput.addEventListener("blur", validateFullname);
confirmPasswordInput.addEventListener("blur", validatePasswords);

form.addEventListener("submit", function (event) {
    const nameOk = validateFullname();
    const emailOk = validateEmail();
    const passwordsOk = validatePasswords();

    if (nameOk && emailOk && passwordsOk) {
        // All checks passed - let the form submit normally to
        // register_process.php (do NOT call preventDefault() here).
        return true;
    } else {
        event.preventDefault();
        alert("Please fix the highlighted fields before continuing.");
    }
});
