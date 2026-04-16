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
    <link rel="stylesheet" href="/assets/styles/home.css">

    <title>Cameron - Home</title>
</head>

<body>
    <?php $title = "Cameron Dennis"; include PARTIALS."header.php"; ?>

    <main>
        <section id="about" class="card">
            <figure>
                <img src="/assets/images/headShot.JPG" alt="Image of me">
                <figcaption>Future Software Engineer</figcaption>
            </figure>

            <div id="aboutContent">
                <h2 class="cardTitle">About</h2>
                <p id="aboutSubTitle">BSc Computer Science student studying at <a href="https://www.qmul.ac.uk/">Queen Mary University of London</a></p>
                <p>
                    Currently a BSc Computer Science student at Queen Mary University of London with a strong interest in software engineering. 
                    I enjoy solving complex problems and developing my technical skills through various projects.
                </p>
            </div>
        </section>

        <section id="preview">
            <h2>Previews</h2>

            <ul>
                <li>
                    <article class="card jump">
                        <h3 class="cardTitle"><a href="/portfolio">Portfolio</a></h3>
                        <p>
                            A collection of personal projects demonstrating my interests and development within Computer Science.
                        </p>
                    </article>
                </li>
            
                <li>
                    <article class="card jump">
                        <h3 class="cardTitle"><a href="/education">Education</a></h3>
                        <p>
                            An overview of my education and qualifications gained as a Computer Science student.
                        </p>
                    </article>
                </li>
            
                <li>
                    <article class="card jump">
                        <h3 class="cardTitle"><a href="/skills">Skills</a></h3>
                        <p>
                            A summary of the languages, libraries and tools I have used throughout my studies and projects.
                        </p>
                    </article>
                </li>
                
                <li>
                    <article class="card jump">
                        <h3 class="cardTitle"><a href="/blog">Blog</a></h3>
                        <p>
                            A collection of my thoughts on Computer Science, technology, and my experience as an undergraduate student.
                        </p>
                    </article>
                </li>
            </ul>

        </section>
    </main>
    
    <?php include PARTIALS."footer.php"; ?>
</body>
</html>