<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>Home</title>
        <link rel = "stylesheet" href = "./CSS/index.css">
        <link rel = "stylesheet" href = "./CSS/stylesheet.css">
        <link rel = "reset stylesheet" href = "./CSS/reset.css">
        <link rel = "stylesheet" href = "./CSS/mobile.css" media = "screen and (max-width: 768px)">
        <link rel = "preconnect" href = "https://fonts.googleapis.com">
        <link rel = "preconnect" href = "https://fonts.gstatic.com" crossorigin>
        <link href = "https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel = "stylesheet">
    </head>
    <body class = "background">
        
        <header>
            <nav>
                <ul>
                    <div id = "page"><li><a href = "index.php">Home</a></li></div>
                    <li><a href = "about.html">About Me</a></li>
                    <li><a href = "education.html">Education</a></li>
                    <li><a href = "experience.html">Experience</a></li>
                    <li><a href = "projects.html">Projects</a></li>
                    <li><a href = "viewBlog.php">Blog</a></li>
                    <li><a href = "index.php#contact">Contact</a></li>
                </ul>
            </nav>
        </header>

        <div class = "main">
            <section id = "title">
                <h1>Poojita Bondalapati</h1>
            </section>
            <?php session_start(); if (empty($_SESSION['email'])) { ?>
            <section id = "loginButton">
                <a href = "login.php">
                    <button type = "submit" id = "loginButton">Login</button>
                </a>
            </section>
            <?php } else {?>
                <section id = "loginButton">
                <a href = "logout.php">
                    <button type = "submit" id = "loginButton">Logout</button>
                </a>
            </section>
            <?php } ?>
        </div>

        <footer id = "contact">
            <div class = "buttons">
                <hr>
                <a href = "https://github.com/poojitab6">
                    <button type = "submit" id = "github"><img src = "images/github-mark.png" alt = "GitHub Logo"> GitHub</button>
                </a>

                <a href = "https://www.linkedin.com/in/poojita-bondalapati-866515330">
                    <button type = "submit" id = "linkedin"><img src = "images/LI-In-Bug.png" alt = "LinkedIn Logo"> LinkedIn</button>
                </a>

                <a href = "mailto://ec24306@qmul.ac.uk">
                    <button type = "submit" id = "email"><img src = "images/mail.png" alt = "Email Logo"> Email</button>
                </a>

            </div>
        </footer>

    </body>
</html>