<?php
    session_start();
    $_SESSION = array();
    $_SESSION['email'] = null;
    session_destroy();
    $_SESSION['REFERER'] = $_SERVER['HTTP_REFERER'];
    $url = 'index.php';
    header("Location: " . $url);
?>