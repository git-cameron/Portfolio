<?php
    session_start();

    require_once __DIR__."/../config.php";

    $stmt = $conn->prepare("SELECT posts.id, posts.title, posts.content, posts.created_at AS date, users.name AS author From posts LEFT JOIN users ON posts.user_id = users.id");
    $stmt->execute();
    $posts = $stmt->get_result();
    $stmt->close();
    $conn->close();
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
    <link rel="stylesheet" href="/assets/styles/blog.css">

    <title>Cameron - Blog</title>
</head>

<body>
    <?php include __DIR__."/partials/header.php"; ?>

    <main>
        <section id="blog">
            <h2>Blog Posts</h2>
            <?php if ($posts->num_rows === 0): ?>
                <p id="noPosts">No posts yet.</p>
            <?php else: ?>
                <ol id="posts">
                    <?php while ($post = $posts->fetch_assoc()): ?>
                        <li>
                            <article class="card">
                                <div class="postHeader">
                                    <h3 class="cardTitle"><?php echo htmlspecialchars($post["title"]); ?></h3>
                                    <div class="postMeta">
                                        <p class="date"><?php echo date("jS F Y, H:i T", strtotime($post["date"])); ?></p>
                                        <p class="author"><?php echo htmlspecialchars($post["author"] ?? "Deleted User"); ?></p>
                                    </div>
                                </div>
                                <p class="content"><?php echo nl2br(htmlspecialchars($post["content"])); ?></p>
                            </article>
                        </li>
                    <?php endwhile; ?>
                </ol>
            <?php endif; ?>
        </section>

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
    </main> 

    <?php include __DIR__."/partials/footer.php"; ?>    
</body>
</html>