<?php if(isset($_COOKIE['username'])) { header('Location: https://jaconn.my'); }

# LOGIN PAGE

session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link rel="stylesheet" href="https://jaconn.my/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<?php

$error1 = "Account not found";
$error2 = "Wrong login or password";

if(!isset($_GET['error']) || $_GET['error'] != 1)  $error1 = '';
if(!isset($_GET['error']) || $_GET['error'] != 2)  $error2 = '';

?>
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
    <div id="login">
        <a href="https://jaconn.my/login">
            Log in
        </a>
    </div>
    </nav>
    <div id="form-window">
        Log in<br>
        <div class="input-error"></div>
        <form method="post" action="login.php">
            <input type="text" name="login" placeholder="Login: ">
            <div class="input-error">
                <?php echo $error1; ?>
            </div>
            <input type="password" name="pass" placeholder="Password: ">
            <div class="input-error">
                <?php echo $error2; ?>
            </div>
            <input id="submit" type="submit" value="Log in">
        </form>
        <div id="instead"><a href="https://jaconn.my/create-account">Create a free account!</a></div>  
    </div>
<script>
//history.replaceState({}, "", location.pathname);
</script>
</body>	