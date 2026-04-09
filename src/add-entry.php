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

    <title>Cameron - New Post</title>
</head>

<body>
    <?php include __DIR__."/partials/header.php"; ?>

    <main>
        <section class="card formCard">
            <h2>New Blog Post</h2>
            <form method="post" action="https://drusmannaeem.co.uk/process.php">
                <input type="text" name="title" placeholder="Title" required>
                <textarea name="content" placeholder="Blog Content" required></textarea>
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