<?php
    session_start();

    if (!isset($_SESSION["id"]) || !$_SESSION["admin"]) {
        http_response_code(403);
        header("Location: /login");
        exit;
    }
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

    <script src="/assets/scripts/add-entry.js" defer></script>

    <title>Cameron - New Post</title>
</head>

<body>
    <?php include __DIR__."/partials/header.php"; ?>

    <main>
        <section class="card formCard">
            <h2>New Blog Post</h2>

            <?php if (isset($_SESSION["error"])): ?>
                <p class="errorMessage"><?php echo htmlspecialchars($_SESSION["error"]); unset($_SESSION["error"]); ?></p>
            <?php endif; ?>

            <form method="post" action="/new-post-process">
                <div class="inputGroup">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" placeholder="Title">
                    <p class="errorMessage"></p>
                </div>

                <div class="inputGroup">
                    <label for="content">Blog Content</label>
                    <textarea id="content" name="content" placeholder="Blog Content"></textarea>
                    <p class="errorMessage"></p>
                </div>

                <div class="buttons">
                    <button type="submit">Post</button>
                    <button type="reset">Clear</button>
                </div>
            </form>
        </section>
    </main>

    <?php include __DIR__."/partials/footer.php"; ?>
</body>
</html>