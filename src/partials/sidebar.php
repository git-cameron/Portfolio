<aside id="sideBar" class="card">
    <?php if(isset($_SESSION["id"])): ?>
        <p><?php echo htmlspecialchars($_SESSION["name"]); ?></p>

        <?php if($_SESSION["admin"]): ?>
            <a class="buttonLink" href="/new-post">+ New Post</a>
        <?php endif; ?>
        
        <a class="buttonLink" href="/logout">Log Out</a>

    <?php else: ?>
    <p>Log in to comment</p>
    <a class="buttonLink" href="/login">Login</a>
    <a class="buttonLink" href="/signup">Sign Up</a>
    <?php endif; ?>
</aside>