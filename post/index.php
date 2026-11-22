<?php if(!isset($_COOKIE['username'])) { header('Location: http://login.jaconn.my'); } 
session_start();
# POST VIEW WEBSITE

$server = getenv('DB_HOST');
$name = getenv('DB_USER');
$pass = getenv('DB_PASS');
$db = getenv('DB_NAME');

$connection = new mysqli($server, $name, $pass, $db);

$id = $_GET['id'];
$find = "SELECT * FROM posts WHERE id='$id'";
$result = $connection -> query($find);
$row = mysqli_fetch_array($result);

$user_id = $row[1];
$username = $row[2];
$title = html_entity_decode($row[3]);
$text = html_entity_decode($row[4]);
$image = $row[5];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jaconn</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0&icon_names=history_edu" />
</head>
<body>
<nav>
    <div class="nav">
        <a href="http://jaconn.my
    ">
            Home Page
        </a>
    </div>
    <div class="nav">
        <a class="nav" href="http://forum.jaconn.my
    ">
            Forum
        </a>
    </div>
    <div class="nav">
        <a href="https://jaconn.pages.dev">
            TEST
        </a>
    </div>
    
<?php
    if($_COOKIE['loggedin']==1) { echo '<div id="vertical"><div id="upper"><a href="http://account.jaconn.my
    ">'.$_COOKIE['username'].'</a></div><div id="lower"><a href=http://jaconn.my
    /logout.php>LOG OUT</a></div></div>'; }
    else { echo '<div id="login"><a href="http://login.jaconn.my
    ">Log in</a></div>'; }
?>
</nav>
<div id="sidebar">
    <div class="item-container create-post"><img src="/images/create-post.svg"></div>
</div>

<div id="window">
     <div id="title">
        <?php echo $title; ?>
     </div>
     <div id="text">
         <?php echo $text; ?>
     </div>
</div>
<script src="create-post.js"></script>
<script src="sidebar.js"></script>
<script src="post.js"></script>
</body>	