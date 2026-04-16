// Remove all error messages
function clearErrors() {
    document.querySelectorAll(".errorMessage").forEach(e => e.textContent = "");
    document.querySelectorAll(".inputError").forEach(e => e.classList.remove("inputError"));
}


// Validate input for adding a comment
document.getElementById("newComment").addEventListener("submit", function(e) {
    const comment = document.getElementById("newCommentContent");

    clearErrors();

    let valid = true;

    if (!comment.value.trim()) {
        comment.nextElementSibling.textContent = "Please write a comment.";
        comment.classList.add("inputError");
        valid = false;
    }

    if (!valid) e.preventDefault();
});


// Confirm clearing of new coment content
document.getElementById("newComment").addEventListener("reset", function(e) {
    if (document.getElementById("newCommentContent").value) {
        if (!confirm("Are you sure you want to clear?")) e.preventDefault();
        else clearErrors();
    }
});


// Confirm deletion of a comment
document.querySelectorAll(".deleteComment").forEach(button => {
    button.addEventListener("submit", function(e) {
        if (!confirm("Are you sure you want to delete this comment?")) e.preventDefault();
    });
});