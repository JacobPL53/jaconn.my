<?php if(!isset($_COOKIE['username'])) { header('Location: https://jaconn.my/login'); } 
session_start();
# POST VIEW WEBSITE

require("../../private/credentials.php");

$connection = new mysqli($server, $name, $pass, $db);

$id = $_GET['id'];
$find = "SELECT posts.id, users.nickname, title, formated_text, image, posts.created FROM posts JOIN users ON posts.author_id=users.id WHERE posts.id='$id'";
$result = $connection -> query($find);
$row = mysqli_fetch_array($result);

$user_id = $row[0];
$username = $row[1];
$title = html_entity_decode($row[2]);
$text = html_entity_decode($row[3]);
$image = $row[4];
$created = $row[5];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_COOKIE['username']; ?>'s post</title>
    <link rel="stylesheet" href="https://jaconn.my/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0&icon_names=history_edu" />
</head>
<body>
<nav>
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
    if($_COOKIE['loggedin']==1) { echo '<div id="vertical"><div id="upper"><a href="https://jaconn.my/account
    ">'.$_COOKIE['username'].'</a></div><div id="lower"><a href=https://jaconn.my
    /logout.php>LOG OUT</a></div></div>'; }
    else { echo '<div id="login"><a href="https://jaconn.my/login
    ">Log in</a></div>'; }
?>
</nav>
<!--<div id="sidebar">
<div class="item-container create-post"><img src="/images/create-post.svg"></div>
</div>-->

<div id="post-window">
     <span id="post-title">
        <?php echo $title; ?>
     </span>
     <span id="user-info"><?php echo "<img src='images/pfp.svg' alt='pfp' id='pfp'>$username"; ?></span>
     <div id="post-content">
         <?php echo $text; ?>
     </div>
     <div id="post-created">
         <?php echo $created; ?>
     </div>
</div>
<script src="create-post.js"></script>
<script src="sidebar.js"></script>
<script src="post.js"></script>
</body>	