document.querySelector("form").addEventListener("submit", validate);
document.querySelector("form").addEventListener("reset", clear);

function validate(e) {
    const comment = document.getElementById("newCommentContent");

    document.querySelectorAll(".errorMessage").forEach(e => e.textContent = "");
    document.querySelectorAll(".inputError").forEach(e => e.classList.remove("inputError"));

    let valid = true;

    if (!comment.value.trim()) {
        comment.nextElementSibling.textContent = "Please write a comment.";
        comment.classList.add("inputError");
        valid = false;
    }

    if (!valid) e.preventDefault();
}

function clear(e) {
    if (document.getElementById("newCommentContent").value) {
        if (!confirm("Are you sure you want to clear?")) e.preventDefault();
    }
}