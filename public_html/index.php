<?php

# MAIN PAGE WEBSITE
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jaconn main page</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <nav>
    <div class="nav">
        <a class="nav" href="https://jaconn.my">
            Home Page
        </a>
    </div>
    <div class="nav">
        <a class="nav" href="https://jaconn.my/forum">
            Forum
        </a>
    </div>
    <div class="nav">
        <a class="nav" href="https://jaconn.pages.dev">
            TEST2
        </a>
    </div>
<?php
    if(isset($_COOKIE['loggedin']) && $_COOKIE['loggedin']==1) { 
        echo '<div id="vertical">
        <div id="upper"><a href="https://jaconn.my/account">'.$_COOKIE['username'].'</a></div>
        <div id="lower"><a href=https://jaconn.my/logout.php>LOG OUT</a></div></div>'; }
    else {
        echo '<div id="login"><a href="https://jaconn.my/login">Log in</a></div>'; }
?>
    </nav>
<script>
history.replaceState({}, "", location.pathname);
</script>
</body>