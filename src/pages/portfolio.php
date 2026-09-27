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
    <link rel="stylesheet" href="/assets/styles/portfolio.css">

    <title>Cameron - Portfolio</title>
</head>

<body>
    <?php include PARTIALS."header.php"; ?>

    <main>
        <section id="featured">
            <h2>Featured Projects</h2>
            <ul>
                <li>
                    <article class="card featuredCard">
                        <figure>
                            <img src="/assets/images/website.png" alt="Preview of Portfolio Website">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Portfolio Website</h3>
                            <p>
                                This website you're currently on, showcasing my projects, education and skills.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/HTML5.svg" alt="HTML5 Icon" title="HTML"></li>
                                    <li><img src="/assets/images/CSS3.svg" alt="CSS3 Icon" title="CSS"></li>
                                    <li><img src="/assets/images/JavaScript.svg" alt="JavaScript Icon" title="JavaScript"></li>
                                    <li><img src="/assets/images/PHP.svg" alt="PHP Icon" title="PHP"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Portfolio">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="card featuredCard">
                        <figure>
                            <img src="/assets/images/raytrace.png" alt="Preview of Ray Tracing">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Ray Tracing</h3>
                            <p>
                                A Monte Carlo ray tracer for simulating lighting, shadows and reflections running on the GPU with implemented BVH acceleration.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/C++.svg" alt="C++ Icon" title="C++"></li>
                                    <li><img src="/assets/images/OpenGL.svg" alt="OpenGL Icon" title="OpenGL"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Ray-Tracing">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="card featuredCard">
                        <figure>
                            <img src="/assets/images/sorting.png" alt="Preview of Sound of Sorting">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Sound of Sorting</h3>
                            <p>
                                A visualisation tool demonstrating a variety of sorting algorithms with audible tones related to each comparison.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/Java.svg" alt="Java Icon" title="Java"></li>
                                    <li><img class="libGDX" src="/assets/images/libGDX.png" alt="libGDX Icon" title="libGDX"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Sorting">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>
            </ul>
        </section>

        <section id="other">
            <h2>More Projects</h2>
            <ul>
                <li>
                    <article class="card jump otherCard">
                        <figure>
                            <img src="/assets/images/calc.png" alt="Preview of GUI Calculator">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">GUI Calculator</h3>
                            <p>
                                A calculator implementing the Shunting Yard algorithm for expression parsing, with scientific functions and memory support.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/Java.svg" alt="Java Icon" title="Java"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Calculator">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="card jump otherCard">
                        <figure>
                            <img src="/assets/images/verlet.png" alt="Preview of Verlet Physics Simulator">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Verlet Physics Simulator</h3>
                            <p>
                                A real-time, interactive 2D physics simulation using Verlet integration with spatial partitioning for efficient collision handling.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/Java.svg" alt="Java Icon" title="Java"></li>
                                    <li><img class="libGDX" src="/assets/images/libGDX.png" alt="libGDX Icon" title="libGDX"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Verlet-Simulation">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="card jump otherCard">
                        <figure>
                            <img src="/assets/images/noughts.png" alt="Preview of Noughts and Crosses">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Noughts and Crosses</h3>
                            <p>
                                A multi-mode Noughts and Crosses game featuring both traditional and infinite gameplay modes, with an AI powered by a Minimax algorithm.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/Java.svg" alt="Java Icon" title="Java"></li>
                                    <li><img class="libGDX" src="/assets/images/libGDX.png" alt="libGDX Icon" title="libGDX"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Tic-tac-toe">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="card jump otherCard">
                        <figure>
                            <img src="/assets/images/breakout.png" alt="Preview of Breakout">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Breakout</h3>
                            <p>
                                A Breakout-style game featuring power-ups, difficulty scaling, and physics-based ball collisions.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/Java.svg" alt="Java Icon" title="Java"></li>
                                    <li><img class="libGDX" src="/assets/images/libGDX.png" alt="libGDX Icon" title="libGDX"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Breakout">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="card jump otherCard">
                        <figure>
                            <img src="/assets/images/snake.png" alt="Preview of Snake">
                        </figure>
                        <div class="content">
                            <h3 class="cardTitle">Snake</h3>
                            <p>
                                A classic Snake game with score tracking.
                            </p>
                            <div class="contentFooter">
                                <ul class="tags">
                                    <li><img src="/assets/images/Java.svg" alt="Java Icon" title="Java"></li>
                                    <li><img class="libGDX" src="/assets/images/libGDX.png" alt="libGDX Icon" title="libGDX"></li>
                                </ul>
                                <a class="codeLink" href="https://github.com/git-cameron/Snake">
                                    View Code
                                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                                </a>
                            </div>
                        </div>
                    </article>
                </li>
            </ul>

            <p id="githubLink">
                See more on
                <a href="https://github.com/git-cameron">
                    <img src="/assets/images/GitHub_Invertocat_White_Clearspace.svg" alt="GitHub Icon">
                    git-cameron
                </a>
            </p>
        </section>
    </main>

    <?php include PARTIALS."footer.php"; ?>    
</body>
</html>