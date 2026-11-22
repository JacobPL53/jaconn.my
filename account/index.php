<?php if(!isset($_COOKIE['username'])) { header('Location: http://login.jaconn.my'); }

# ACCOUNT INFO WEBSITE
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jaconn</title>
    <link rel="stylesheet" href="https://jaconn.my/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
   <nav>
    <div class="nav">
        <a href="http://jaconn.my">
            Home Page
        </a>
    </div>
    <div class="nav">
        <a class="nav" href="http://forum.jaconn.my">
            Forum
        </a>
    </div>
    <div class="nav">
        <a href="https://jaconn.pages.dev">
            TEST
        </a>
    </div>
    </nav>
    <div id="container">
        <div id="labels">
            Account name: <br>Password: <br>
        </div>
        <div id="account-info">
            <?php echo $_COOKIE['username']; ?><br>
            •••••••• <a>Change password</a> <br>
        </div>
    </div>
</body>
</html>