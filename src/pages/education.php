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
    <link rel="stylesheet" href="/assets/styles/education.css">

    <title>Cameron - Education</title>
</head>

<body>
    <?php include PARTIALS."header.php"; ?>

    <main>
        <section id="timeLine">
            <h2>Education Timeline</h2>

            <ol id="timeLineList">
                <li class="event">
                    <p class="date">2023-2025</p>
                    <div class="marker"></div>
                    <div class="card">
                        <h3 class="cardTitle">A Levels</h3>
                        <p>
                            Maths, Further Maths, and Computer Science.
                        </p>
                    </div>
                </li>

                <li class="event">
                    <p class="date">2025-2026</p>
                    <div class="marker"></div>
                    <div class="card">
                        <h3 class="cardTitle">University Year 1</h3>
                        <p>
                            BSc Computer Science with Industrial Experience at <a href="https://www.qmul.ac.uk/">Queen Mary University of London</a>.
                        </p>

                        <h4>Semester 1</h4>
                        <ul>
                            <li>Procedural Programming</li>
                            <li>Computer Systems and Networks</li>
                            <li>Logic and Discrete Structures</li>
                            <li>Professional and Research Practice</li>
                        </ul>

                        <h4>Semester 2</h4>
                        <ul>
                            <li>Object-Oriented Programming</li>
                            <li>Fundamentals of Web Technology</li>
                            <li>Information System Analysis</li>
                            <li>Automata and Formal Languages</li>
                        </ul>
                    </div>
                </li>

                <li class="event">
                    <p class="date">2026-Present</p>
                    <div class="marker"></div>
                    <div class="card">
                        <h3 class="cardTitle">University Year 2</h3>
                        <p>
                            BSc Computer Science with Industrial Experience at <a href="https://www.qmul.ac.uk/">Queen Mary University of London</a>.
                        </p>

                        <h4>Semester 3</h4>
                        <ul>
                            <li>Algorithms and Data Structures</li>
                            <li>Database Systems</li>
                            <li>Probability and Matrices</li>
                            <li>Software Engineering</li>
                        </ul>
                    </div>
                </li>
            </ol>
        </section>
    </main>

    <?php include PARTIALS."footer.php"; ?>    
</body>
</html>