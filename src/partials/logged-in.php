<section class="card infoCard">
    <h2>Already Logged In</h2>
    <p>Hi <?php echo htmlspecialchars($_SESSION["name"]); ?>, you are already logged in.</p>
    <div class="buttons">
        <a class="buttonLink" href="/blog">Blog</a>
        <a class="buttonLink" href="/logout">Log Out</a>
    </div>
</section>