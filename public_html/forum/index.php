<?php if(!isset($_COOKIE['username'])) { header('Location: https://jaconn.my/login'); } 
session_start();
# FORUM MAIN PAGE
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum main page</title>
    <link rel="stylesheet" href="https://jaconn.my/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0&icon_names=history_edu" />
</head>
<body>
<?php

$default = "Something went wrong.";
if(isset($_SESSION['title'])) $fail = "You already have a post titled '".$_SESSION['title']."'. Please use another title" ;
$succ = "Post successfully created. Click on the window to view the post";
if(isset($_SESSION['id'])) $href = "https://jaconn.my/post?id=".$_SESSION['id']."'";

if(isset($_GET['error']) && $_GET['error'] == 1)   { echo "<messages id='unsuccessful'> $default </messages>"; $_GET['error'] = 0; $_GET['posted'] = 0;}
else if(isset($_GET['posted']) && $_GET['posted'] == 1)   { echo "<messages id='successful'> $fail </messages>"; $_GET['posted'] = 0; $_GET['error'] = 0;}
else if(isset($_GET['posted']) && $_GET['posted'] == 2)   { echo "<a href='$href'><messages id='successful'> $succ </messages></a>"; $_GET['posted'] = 0; $_GET['error'] = 0; }
?>
<nav class="not-post">
    <div class="nav">
        <a href="https://jaconn.my">
            Home Page
        </a>
    </div>
    <div class="nav">
        <a class="nav" href="https://jaconn.my/forum">
            Forum
        </a>
    </div>
    <div class="nav">
        <a href="https://jaconn.pages.dev">
            TEST
        </a>
    </div>
    
<?php
    if(isset($_COOKIE['loggedin']) && $_COOKIE['loggedin']==1) { echo '<div id="vertical"><div id="upper"><a href="https://jaconn.my/account">'.$_COOKIE['username'].'</a></div><div id="lower"><a href=https://jaconn.my/logout.php>LOG OUT</a></div></div>'; }
    else { echo '<div id="login"><a href="https://jaconn.my/login">Log in</a></div>'; }
?>
</nav>
<div id="sidebar" class="not-post">
    <div class="item-container create-post"><img src='images/create-post.svg' id="create"><span id="createText"></span></div>
</div>
<div id="main">
    <div id="search" class="not-post">
        <form action="search.php" method="post">
            <input type="text" name="searchQuery" id="searchQuery" placeholder="What do you want to search for...">
            <input type="submit" id="mg">
            <label for="mg" id="mg-label"><img src="images/magnifying.svg" alt="mg" id="mg"></label>
        </form>
    </div>
    <div id="posts" class="not-post">
        <?php
            require("../../private/credentials.php");

            $con = mysqli_connect($server, $name, $pass, $db);
            $query = "SELECT posts.id, nickname, title, formated_text, posts.created FROM posts JOIN users ON posts.author_id=users.id ORDER BY RAND() LIMIT 5;";

            $res = mysqli_query($con, $query);

            while($row = mysqli_fetch_row($res))
            {
                echo "
                    <div class=\"post\">
                        <a id=\"postLink\" href=\"https://jaconn.my/post?id=$row[0]\">
                            <div id=\"postAuthor\"><img src='images/pfp.svg' alt='pfp' id='pfp'> $row[1]</div>
                            <div id=\"postTitle\">$row[2]</div>
                            <div id=\"postContent\">".
                            (strlen($row[3]) > 500 ? substr($row[3], 0, 500)."..." : $row[3])
                            ."</div>
                            <div id=\"postDate\">$row[4]</div>
                        </a>
                </div><hr>";
            }
            mysqli_close($con);
        ?>
    </div>
    <div id="window">
        <span id="close"><img src="images/close.svg" alt="close"></span>
        <form action="post-a-post.php" method="post" enctype="multipart/form-data" id="post-a-post">
            <input type="text" name="title" id="title" placeholder="Title">
            
            <!--
            <div id="format">
                <div class="style" id="italic"><img src="images/italic.svg"></div>
                <div class="style" id="bold"><img src="images/bold.svg"></div>
                <div class="style" id="underline"><img src="images/underline.svg"></div>
                <div class="style" id="size">
                    <select id="sizes">
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                        <option value="12">12</option>
                        <option value="14">14</option>
                        <option value="16">16</option>
                        <option value="18">18</option>
                        <option selected="selected" value="20">20</option>
                        <option value="22">22</option>
                        <option value="24">24</option>
                        <option value="26">26</option>
                        <option value="28">28</option>
                        <option value="36">36</option>
                        <option value="48">48</option>
                        <option value="72">72</option>
                    </select></div>
                <div class="style" id="decrease"><img src="images/decrease.svg"></div>
                <div class="style" id="increase"><img src="images/increase.svg"></div>
            </div>
            -->
            
            <textarea name="text" id="text"></textarea>
            <input type="file" name="image" accept=".png, .jpeg, .jpg" id="imgs" multiple hidden>
            <label for="imgs" id="file-label" class="bottom-button">Add an image</label>
            <input id="post" name="post" type="submit" hidden>
            <label for="post" id="post-button" class="bottom-button">Post</label>
        </form>
    </div>
</div>
<script src="scripts/create-post.js"></script>
<script src="scripts/sidebar.js"></script>
<script src="scripts/post.js"></script>
<script src="scripts/format.js"></script>
<script>history.replaceState({}, "", location.pathname);</script>
</body>	
