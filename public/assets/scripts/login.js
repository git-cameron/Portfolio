// Validate input for login
document.querySelector("form").addEventListener("submit", function(e) {
    const email = document.getElementById("email");
    const password = document.getElementById("password");

    document.querySelectorAll(".errorMessage").forEach(e => e.textContent = "");
    document.querySelectorAll(".inputError").forEach(e => e.classList.remove("inputError"));

    let valid = true;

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

    if (!valid) e.preventDefault();
});