// Confirm deletion of a post
document.querySelectorAll(".deletePost").forEach(button => {
    button.addEventListener("submit", function(e) {
        if (!confirm("Are you sure you want to delete this post?")) e.preventDefault();
    });
});


// Month form submissions
document.getElementById("monthSelect").onchange = function() {
    if (this.value === "all") window.location.href = window.location.pathname;
    else this.form.submit();
}