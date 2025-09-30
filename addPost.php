<?php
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

    // Fetch the blog entries
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        date_default_timezone_set('Europe/London');

        $blogTitle = $_POST['title'];
        $postContent = $_POST['message'];
        $time = date('Y-m-d H:i:s');

        $sql = "INSERT INTO blog_entries (title, postContent, log_time) VALUES ('$blogTitle','$postContent', '$time')";

        if ($conn->query($sql) == TRUE) {
            $url = 'viewBlog.php';
            header("Location: $url");
        }

    }

    $conn -> close();

?>