<?php
    session_start();

    $postId = $_GET["id"] ?? null;

    // Invalid post id
    if (!$postId || !is_numeric($postId)) {
        http_response_code(404);
        require PAGES."404.php";
        exit;
    }

    require_once CONFIG;

    $stmt = $conn->prepare("SELECT posts.id, posts.title, posts.content, posts.created_at AS date, users.name AS author From posts LEFT JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt = $conn->prepare("SELECT comments.id, comments.content, comments.created_at AS date, users.id AS userId, users.name AS author From comments LEFT JOIN users ON comments.user_id = users.id WHERE comments.post_id = ? ORDER BY comments.created_at DESC");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $comments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $conn->close();

    // Post not found
    if (!$post) {
        http_response_code(404);
        require PAGES."404.php";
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
    <link rel="stylesheet" href="/assets/styles/post.css">

    <script src="/assets/scripts/post.js" defer></script>
    
    <title>Cameron - <?php echo htmlspecialchars($post["title"]); ?></title>
</head>

<body>
    <?php include PARTIALS."header.php"; ?>

    <main>
        <section id="post">
            <h2><?php echo htmlspecialchars($post["title"]); ?></h2>

            <article id="postBody" class="card">
                <div class="postMeta">
                    <p class="author"><?php echo htmlspecialchars($post["author"] ?? "Deleted User"); ?></p>
                    <p class="date"><?php echo date("jS F Y, H:i T", strtotime($post["date"])); ?></p>
                </div>
                <p class="content"><?php echo nl2br(htmlspecialchars($post["content"])); ?></p>
            </article>

            <section id="comments">
                <h3>Comments</h3>

                <?php if (isset($_SESSION["id"])): ?>
                    <?php if (isset($_SESSION["error"])): ?>
                        <p class="errorMessage"><?php echo htmlspecialchars($_SESSION["error"]); unset($_SESSION["error"]); ?></p>
                    <?php endif; ?>

                    <form id="newComment" class="card formCard" method="post" action="/process/new-comment">
                        <input type="hidden" name="postId" value="<?php echo $post["id"]; ?>">
                        <div class="inputGroup">
                            <label for="newCommentContent">Add a comment</label>
                            <textarea id="newCommentContent" name="content" placeholder="Add a comment"></textarea>
                            <p class="errorMessage"></p>
                        </div>
                        <div class="buttons">
                            <button type="submit">Post</button>
                            <button type="reset">Clear</button>
                        </div>
                    </form>
                <?php endif; ?>
                    

                <?php if (count($comments) === 0): ?>
                    <p id="noComments">No comments yet.</p>
                <?php else: ?>
                    <ol>
                        <?php foreach($comments as $comment): ?>
                            <li class="card comment">
                                <div class="postMeta">
                                    <p class="author"><?php echo htmlspecialchars($comment["author"] ?? "Deleted User"); ?></p>
                                    <p class="date"><?php echo date("jS F Y, H:i T", strtotime($comment["date"])); ?></p>
                                </div>

                                <p class="content"><?php echo nl2br(htmlspecialchars($comment["content"])); ?></p>

                                <?php if(isset($_SESSION["id"]) && ($_SESSION["admin"] || $_SESSION["id"] === $comment["userId"])): ?>
                                    <form class="deleteComment" method="post" action="/process/delete-comment">
                                        <input type="hidden" name="commentId" value="<?php echo $comment["id"]; ?>">
                                        <div class="buttons">
                                            <button type="submit">Delete</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </li>
                        <?php endforeach ?>
                    </ol>
                <?php endif; ?>
            </section>
        </section>

        <aside id="sideBar" class="card">            
            <?php if(isset($_SESSION["id"])): ?>
                <p><?php echo htmlspecialchars($_SESSION["name"]); ?></p>

                <div class="sideButtons">
                    <?php if($_SESSION["admin"]): ?>
                        <a class="buttonLink" href="/new-post">+ New Post</a>
                    <?php endif; ?>
                    <a class="buttonLink" href="/process/logout">Log Out</a>

            <?php else: ?>
                <p>Log in to comment</p>
                <div class="sideButtons">
                    <a class="buttonLink" href="/login">Login</a>
                    <a class="buttonLink" href="/signup">Sign Up</a>
            <?php endif; ?>
                    <a class="buttonLink" href="/blog">Back</a>
                </div>
        </aside>

    </main>

    <?php include PARTIALS."footer.php"; ?>
</body>
</html>