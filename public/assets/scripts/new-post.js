// Remove all error messages
function clearErrors() {
    document.querySelectorAll(".errorMessage").forEach(e => e.textContent = "");
    document.querySelectorAll(".inputError").forEach(e => e.classList.remove("inputError"));
}


// Validate input for adding a post
document.querySelector("form").addEventListener("submit", function(e) {
    const title = document.getElementById("title");
    const content = document.getElementById("content");

    clearErrors()

    let valid = true;

    if (!title.value.trim()) {
        title.nextElementSibling.textContent = "Please enter the blog title.";
        title.classList.add("inputError");
        valid = false;
    }

    if (!content.value.trim()) {
        content.nextElementSibling.textContent = "Please enter the blog content.";
        content.classList.add("inputError");
        valid = false;
    }

    if (!valid) e.preventDefault();
});


// Confirm clearing of post content
document.querySelector("form").addEventListener("reset", function(e) {
    if (document.getElementById("title").value || document.getElementById("content").value) {
        if (!confirm("Are you sure you want to clear?")) e.preventDefault();
        else clearErrors();
    }
});