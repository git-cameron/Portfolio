<?php
    session_start();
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
            <ol id="posts">
                <li>
                    <article class="card">
                        <div class="postHeader">
                            <h3 class="cardTitle">Applications of Formal Languages</h3>
                            <p class="date">4th April 2026, 19:29 UTC</p>
                        </div>
                        <p class="content">
                            Formal Languages, Finite State Automata and Context-Free Grammars are 
                            all theoretical concepts in computer science that can be found in numerous 
                            real-world applications.
                            <br><br>
                            Formal languages underpin how compilers check code for errors before 
                            it is run. They are also responsible for the regular expressions used 
                            in search engines and text-editors to help you quickly find text.
                            <br><br>
                            Finite State Automata(FSA) are used to model systems with a limited 
                            number of states/conditions. In the real-world this can include traffic 
                            lights, lifts and characters in video games where the states are changed 
                            through some input whether that be a timer or button.
                            <br><br>
                            Context-Free Grammars(CFGs) are able to handle more complex, nested 
                            structures that FSA's cannot. Real-world examples of these can be found 
                            in the natural language processing of voice assistants and chatbots to 
                            model the structure of human speech. They can also be found in something 
                            as simple as a calculator where they parse mathematical expressions. 
                        </p>
                    </article>
                </li>
                
                <li>
                    <article class="card">
                        <div class="postHeader">
                            <h3 class="cardTitle">Why Computer Science?</h3>
                            <p class="date">1st March 2026, 1:00 UTC</p>
                        </div>
                        <p class="content">
                            I chose Computer Science because I wanted to understand how things work, not just use them.
                        </p>
                    </article>
                </li>

                <li>
                    <article class="card">
                        <div class="postHeader">
                            <h3 class="cardTitle">Why Do Programmers Prefer Dark Mode?</h3>
                            <p class="date">28th February 2026, 20:11 UTC</p>
                        </div>
                        <p class="content">
                            Because light attracts bugs.
                        </p>
                    </article>
                </li>

                <li>
                    <article class="card">
                        <div class="postHeader">
                            <h3 class="cardTitle">Recursion</h3>
                            <p class="date">31st January 2026, 13:49 UTC</p>
                        </div>
                        <p class="content">
                            To understand recursion, you must first understand recursion.
                        </p>
                    </article>
                </li>
            </ol>
        </section>

        <aside id="sideBar" class="card">
            <?php if(isset($_SESSION["id"])): ?>
                <p><?php echo htmlspecialchars($_SESSION["name"]); ?></p>

                <?php if($_SESSION["admin"]): ?>
                    <a class="buttonLink" href="/add-entry">+ Add Post</a>
                <?php endif; ?>
                
                <a class="buttonLink" href="/logout">Logout</a>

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