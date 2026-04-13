// Validate input for signup
document.querySelector("form").addEventListener("submit", function(e) {
    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword");

    document.querySelectorAll(".errorMessage").forEach(e => e.textContent = "");
    document.querySelectorAll(".inputError").forEach(e => e.classList.remove("inputError"));

    let valid = true;

    if (!name.value.trim()) {
        name.nextElementSibling.textContent = "Please enter your name.";
        name.classList.add("inputError");
        valid = false;
    }

    if (!email.value.trim()) {
        email.nextElementSibling.textContent = "Please enter your email.";
        email.classList.add("inputError");
        valid = false;
    } else if (!email.validity.valid) {
        email.nextElementSibling.textContent = "Invalid email.";
        email.classList.add("inputError");
        valid = false;
    }

    if (!password.value) {
        password.nextElementSibling.textContent = "Please enter your password.";
        password.classList.add("inputError");
        valid = false;
    }

    if (!confirmPassword.value) {
        confirmPassword.nextElementSibling.textContent = "Please confirm your password.";
        confirmPassword.classList.add("inputError");
        valid = false;
    } else if (password.value !== confirmPassword.value) {
        confirmPassword.nextElementSibling.textContent = "Passwords do not match.";
        confirmPassword.classList.add("inputError");
        valid = false;
    }

    if (!valid) e.preventDefault();
});