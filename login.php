<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel = "stylesheet" href = "./CSS/login.css">
        <link rel = "stylesheet" href = "./CSS/stylesheet.css">
        <link rel = "reset stylesheet" href = "./CSS/reset.css">
        <link rel = "stylesheet" href = "./CSS/mobile.css" media = "screen and (max-width: 768px)">
        <link rel = "preconnect" href = "https://fonts.googleapis.com">
        <link rel = "preconnect" href = "https://fonts.gstatic.com" crossorigin>
        <link href = "https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel = "stylesheet">
        <script src = "./JavaScript/login.js" defer></script>
    </head>
    <body>
        
        <header>
            <nav>
                <ul>
                    <li><a href = "index.php">Home</a></li>
                    <li><a href = "about.html">About Me</a></li>
                    <li><a href = "education.html">Education</a></li>
                    <li><a href = "experience.html">Experience</a></li>
                    <li><a href = "projects.html">Projects</a></li>
                    <li><a href = "viewBlog.php">Blog</a></li>
                    <li><a href = "login.php#contact">Contact</a></li>
                </ul>
            </nav>
        </header>

        <div class = "main">

            <form action = "<?php echo $_SERVER['PHP_SELF']?>" method = "POST" id = "loginForm">
                <legend>Login</legend>
                <fieldset>
                    <fieldset id = "email">
                        <input type = "email" name = "email" placeholder="Email" required>
                    </fieldset>

                    <fieldset id = "password">
                        <input type = "password" name = "password" placeholder = "Password" required>
                    </fieldset>

                    <div class = "buttons">
                        <input type = "submit" id = "submitButton">
                        <input type = "reset" id = "resetButton">
                    </div>

                </fieldset>

            </form>

            <div class = 'overlay'>
                <button type = "button" class = 'closeButton'>&times;</button>
                <h1>Welcome Poojita!</h1>
            </div>

            <?php
                $servername = "127.0.0.1";
                $username = "root";
                $password = "";
                $dbname = "blog";

                // Creates connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Checks connection
                if ($conn->connect_error) {
                    die("Connection failed: ".$conn->connect_error);
                }
                
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                    $email = $_POST['email'];
                    $password = $_POST['password'];

                    $sql = "SELECT * FROM LOGIN_DETAILS WHERE (email = '$email' AND password = '$password')";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {

                        $row = $result->fetch_assoc();

                        if ($result == TRUE) {

                            session_start();

                            if ($email === 'ec24306@qmul.ac.uk' && $password === 'p') {
                                $_SESSION['email'] = $email;
                                $url = 'addEntry.html';
                                header("Location: $url");
                                exit();
                            }
                            else if ($row['email'] === $email && $row['password'] === $password) {
                                $_SESSION['email'] = $email;
                                $url = 'viewBlog.php';
                                header("Location: $url");
                                exit();
                            }
                            else {
                                $url = 'login.php';
                                header("Location: $url");
                                exit();
                            }

                        }
                        else {
                            echo "Error: " . $sql . "<br>" . $conn->error;
                        }

                    }
                    else {
                        $url = "login.php";
                        header("Location: $url");
                        exit();
                    }

                    $conn->close();

                }
            ?>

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