<?php
    session_start();

    require_once CONFIG;

    // Earliest post date
    $stmt = $conn->prepare("SELECT MIN(created_at) AS date FROM posts");
    $stmt->execute();
    $firstDate = $stmt->get_result()->fetch_assoc()["date"];
    $stmt->close();

    // Month filtering
    $monthFilter = $_GET["month"] ?? null;
    if ($monthFilter) {
        $stmt = $conn->prepare("SELECT posts.id, posts.title, posts.content, posts.created_at AS date, users.id AS userId, users.name AS author From posts LEFT JOIN users ON posts.user_id = users.id WHERE DATE_FORMAT(posts.created_at, \"%Y-%m\") = ?");
        $stmt->bind_param("s", $monthFilter);
    } else $stmt = $conn->prepare("SELECT posts.id, posts.title, posts.content, posts.created_at AS date, users.id AS userId, users.name AS author From posts LEFT JOIN users ON posts.user_id = users.id");

    $stmt->execute();
    $posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $posts = mergeSort($posts, "date");
    $stmt->close();
    $conn->close();


    // AI sorting algorithm as required
    function mergeSort(array $arr, string $key): array {
        $n = count($arr);

        // Base case: arrays with 0 or 1 element are already sorted
        if ($n <= 1) return $arr;

        // Split the array into two halves
        $mid = (int)($n / 2);
        $left = mergeSort(array_slice($arr, 0, $mid), $key);
        $right = mergeSort(array_slice($arr, $mid), $key);

        return merge($left, $right, $key);
    }

    function merge(array $left, array $right, string $key): array {
        $sorted = [];
        $i = 0;
        $j = 0;

        while ($i < count($left) && $j < count($right)) {
            // Compare dates — strtotime converts date strings to Unix timestamps
            if (strtotime($left[$i][$key]) >= strtotime($right[$j][$key])) {
                $sorted[] = $left[$i];
                $i++;
            } else {
                $sorted[] = $right[$j];
                $j++;
            }
        }

        // Append any remaining elements from either half
        while ($i < count($left)) $sorted[] = $left[$i++];
        while ($j < count($right)) $sorted[] = $right[$j++];

        return $sorted;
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
    <link rel="stylesheet" href="/assets/styles/blog.css">

    <script src="/assets/scripts/blog.js" defer></script>

    <title>Cameron - Blog</title>
</head>

<body>
    <?php include PARTIALS."header.php"; ?>

    <main>
        <section id="blog">
            <h2>Blog Posts</h2>
            <?php if (count($posts) === 0): ?>
                <p id="noPosts">No posts yet.</p>
            <?php else: ?>
                <ol id="posts">
                    <?php foreach($posts as $post): ?>
                        <li>
                            <article class="card">
                                <div class="postHeader">
                                    <h3 class="cardTitle">
                                        <a href="/post?id=<?php echo $post["id"]; ?>"><?php echo htmlspecialchars($post["title"]); ?></a>
                                    </h3>
                                    <div class="postMeta">
                                        <p class="author"><?php echo htmlspecialchars($post["author"] ?? "Deleted User"); ?></p>
                                        <p class="date"><?php echo date("jS F Y, H:i T", strtotime($post["date"])); ?></p>
                                    </div>
                                </div>
                                
                                <?php
                                    $content = htmlspecialchars($post["content"]);
                                    $break = strpos($content, "\n");
                                    if ($break && $break <= 255) $content = substr($content, 0, $break);
                                    else if (strlen($content) > 255) $content = substr($content, 0, 255);
                                ?>

                                <p class="content"><?php echo nl2br($content); ?></p>
                                <a class="readMore" href="/post?id=<?php echo $post["id"]; ?>">Read more</a>

                                <?php if(isset($_SESSION["id"]) && ($_SESSION["admin"] || $_SESSION["id"] === $post["userId"])): ?>
                                    <form class="deletePost" method="post" action="/process/delete-post">
                                        <input type="hidden" name="postId" value="<?php echo $post["id"]; ?>">
                                        <div class="buttons">
                                            <button type="submit">Delete</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </article>
                        </li>
                    <?php endforeach ?>
                </ol>
            <?php endif; ?>
        </section>

        <aside id="sideBar" class="card">
            <?php if(isset($_SESSION["id"])): ?>
                <p><?php echo htmlspecialchars($_SESSION["name"]); ?></p>

                <div class="sideButtons">
                    <?php if($_SESSION["admin"]): ?>
                        <a class="buttonLink" href="/new-post">+ New Post</a>
                    <?php endif; ?>  
                    <a class="buttonLink" href="/process/logout">Log Out</a>
                </div>

            <?php else: ?>
            <p>Log in to comment</p>
            <div class="sideButtons">
                <a class="buttonLink" href="/login">Login</a>
                <a class="buttonLink" href="/signup">Sign Up</a>
            </div>
            <?php endif; ?>

            <form id="monthForm" method="get">
                <label for="monthSelect">Month</label>
                <select id="monthSelect" name="month">
                    <option value="all">All</option>
                    <?php
                        $start = new DateTime($firstDate);
                        $end = new DateTime("last day of this month");
                        $interval = new DateInterval("P1M");
                        $period = array_reverse(iterator_to_array(new DatePeriod($start, $interval, $end)));
                        foreach ($period as $date) {
                            $value = $date->format("Y-m");
                            $label = $date->format("F Y");
                            $selected = $value === $monthFilter ? "selected" : "";
                            echo "<option value=\"{$value}\" {$selected}>{$label}</option>";
                        }
                    ?>
                </select>
            </form>
        </aside>
        
    </main> 

    <?php include PARTIALS."footer.php"; ?>    
</body>
</html>
