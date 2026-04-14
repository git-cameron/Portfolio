<?php
    session_start();
    $redirect = $_SERVER["HTTP_REFERER"] ?? "/";
    if (!str_contains($redirect, "/login") && !str_contains($redirect, "/signup")) $_SESSION["redirect"] = $redirect;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=Oxanium:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/styles/reset.css">
    <link rel="stylesheet" href="/assets/styles/default.css">
    <link rel="stylesheet" href="/assets/styles/card.css">
    <link rel="stylesheet" href="/assets/styles/form.css">

    <script src="/assets/scripts/signup.js" defer></script>

    <title>Cameron - Sign Up</title>
</head>

<body>
    <?php include PARTIALS."header.php"; ?>

    <main>
        <?php if (isset($_SESSION["id"])): ?>
            <section class="card infoCard">
                <h2>Already Logged In</h2>
                <p>Hi <?php echo htmlspecialchars($_SESSION["name"]); ?>, you are already logged in.</p>
                <div class="buttons">
                    <a class="buttonLink" href="/blog">Blog</a>
                    <a class="buttonLink" href="/process/logout">Log Out</a>
                </div>
            </section>

        <?php else: ?>
            <section class="card formCard">
                <h2>Sign Up</h2>

                <?php if (isset($_SESSION["error"])): ?>
                    <p class="errorMessage"><?php echo htmlspecialchars($_SESSION["error"]); unset($_SESSION["error"]); ?></p>
                <?php endif; ?>

                <form method="post" action="/process/signup" novalidate>
                    <div class="inputGroup">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" placeholder="Name" maxlength="100">
                        <p class="errorMessage"></p>
                    </div>

                    <div class="inputGroup">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Email" maxlength="255">
                        <p class="errorMessage"></p>
                    </div>

                    <div class="inputGroup">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Password">
                        <p class="errorMessage"></p>
                    </div>

                    <div class="inputGroup">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password">
                        <p class="errorMessage"></p>
                    </div>

                    <div class="buttons">
                        <button type="submit">Sign Up</button>
                    </div>
                    
                    <p class="link">Already have an account? <a href="/login">Log in</a></p>
                </form>
            </section>
        <?php endif; ?>
    </main>

    <?php include PARTIALS."footer.php"; ?>
</body>
</html>