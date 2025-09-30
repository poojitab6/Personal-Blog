<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Blog</title>
        <link rel = "stylesheet" href = "./CSS/blog.css">
        <link rel = "stylesheet" href = "./CSS/stylesheet.css">
        <link rel = "reset stylesheet" href = "./CSS/reset.css">
        <link rel = "stylesheet" href = "./CSS/mobile.css" media = "screen and (max-width: 768px)">
        <link rel = "preconnect" href = "https://fonts.googleapis.com">
        <link rel = "preconnect" href = "https://fonts.gstatic.com" crossorigin>
        <link href = "https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel = "stylesheet">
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
                    <div id = "page"><li><a href = "viewBlog.php">Blog</a></li></div>
                    <li><a href = "viewBlog.php#contact">Contact</a></li>
                </ul>
            </nav>
        </header>

        <div class = "main">
            <?php 
                session_start();
                $servername = "127.0.0.1";
                $username = "root";
                $password = "";
                $dbname = "blog";

                // Create a connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn -> connect_error) {
                    die("Connection failed: ".$conn->connect_error);
                }

                $sql = "SELECT * FROM blog_entries";
                $result = $conn -> query($sql);

                $entries = [];
                if ($result -> num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $entries[] = $row;
                    }
                }
                else {
                    $url = 'login.php';
                    header("Location: $url");
                    session_end();
                }

                // Insertion sort by post_date (latest first)
                function insertionSort(&$array) {
                    for ($i = 1; $i < count($array); $i++) {
                        $key = $array[$i];
                        $keyDate = strtotime($key['log_time']);
                        $j = $i - 1;

                        while ($j >= 0 && strtotime($array[$j]['log_time']) < $keyDate) {
                            $array[$j + 1] = $array[$j];
                            $j--;
                        }
                        $array[$j + 1] = $key;

                    }
                }

                // Sort entries
                insertionSort($entries);

                //Blog Post
                function blogPost(&$entries) {
                    foreach ($entries as $entry) {
                        echo "<div class = 'post'>";
                        echo "<section id = 'head'>";
                        echo "<h3 id = 'title'>".$entry['title']."</h3>";
                        echo "<p id = 'time'>".$entry['log_time']."</p>";
                        echo "</section>";
                        echo "<p id = 'postContent'>".$entry['postContent']."</p>";
                        echo "</div>";
                    }
                }

                $monthsArray = [["January", "01"], ["February", "02"], ["March", "03"], ["April", "04"], ["May", "05"], ["June", "06"], ["July", "07"], ["August", "08"], ["September", "09"], ["October", "10"], ["November", "11"], ["December", "12"]];

                echo "<h1>Blog</h1>";

                if (isset($_SESSION['email']) && $_SESSION['email'] === 'ec24306@qmul.ac.uk') {
                    echo "<div id = 'header_loggedIn'>";
                    echo "<section id = 'postButton'>";
                    echo "<a href = 'addEntry.html'>";
                    echo "<button type = 'submit' id = 'addPostButton'>Add Post</button>";
                    echo "</a>";
                    echo "</section>";
                    echo "<section id = 'form'>";
                    echo "<form action='".$_SERVER['PHP_SELF']."' method='POST'>";
                    echo "<select name = 'month'>";
                    echo "<option value = ''>Choose month</option>"; 
                    for ($i = 0; $i<=11; $i++) {
                        echo "<option value = '".$monthsArray[$i][0]."'>".$monthsArray[$i][0]."</option>";
                    }
                    echo "</select>";
                    echo "<input type = 'submit' value = 'Filter' id = 'filterButton'>";
                    echo "</form>";
                    echo "</section>";
                    echo "<section id = 'logoutButton'>";
                    echo "<a href = 'logout.php'>";
                    echo "<button type = 'submit' id = 'logout_Button'>Logout</button>";
                    echo "</a>";
                    echo "</section>";
                    echo "</div>";
                }
                else if (isset($_SESSION['email'])) {
                    echo "<div id = 'header_loggedIn'>";
                    echo "<section id = 'form'>";
                    echo "<form action='".$_SERVER['PHP_SELF']."' method='POST'>";
                    echo "<select name = 'month'>";
                    echo "<option value = ''>Choose month</option>"; 
                    for ($i = 0; $i<=11; $i++) {
                        echo "<option value = '".$monthsArray[$i][0]."'>".$monthsArray[$i][0]."</option>";
                    }
                    echo "</select>";
                    echo "<input type = 'submit' value = 'Filter' id = 'filterButton'>";
                    echo "</form>";
                    echo "</section>";
                    echo "<section id = 'logoutButton'>";
                    echo "<a href = 'logout.php'>";
                    echo "<button type = 'submit' id = 'logout_Button'>Logout</button>";
                    echo "</a>";
                    echo "</section>";
                    echo "</div>";
                }
                else {
                    echo "<div id = 'header_loggedOut'>";
                    echo "<section id = 'form'>";
                    echo "<form action='".$_SERVER['PHP_SELF']."' method='POST'>";
                    echo "<select name = 'month'>";
                    echo "<option value = ''>Choose month</option>"; 
                    for ($i = 0; $i<=11; $i++) {
                        echo "<option value = '".$monthsArray[$i][0]."'>".$monthsArray[$i][0]."</option>";
                    }
                    echo "<input type = 'submit' value = 'Filter' id = 'filterButton'>";
                    echo "</form>";
                    echo "</section>";
                    echo "</div>";
                }

                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $filteredPosts = [];
                    $index = 0;
                    $filterMonth = $_POST['month'];
                    $blogMonth = null;
                    foreach ($monthsArray as $month) {
                        if ($filterMonth == $month[0]) {
                            $blogMonth = $month[1];
                        }
                    }

                    if ($blogMonth == null) {
                        blogPost($entries);
                    }
                    else {
                        foreach ($entries as $entry) {
                            if ($blogMonth == date("m", strtotime($entry['log_time']))) {
                                $filteredPosts[$index] = $entry;
                                $index = $index + 1;
                            }
                        }

                        blogPost($filteredPosts);

                    }

                }
                else {
                    blogPost($entries);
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