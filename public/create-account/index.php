<?php if(isset($_COOKIE['username'])) { header('Location: https://jaconn.my'); }

# ACCOUNT CREATION WEBSITE
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account</title>
    <link rel="stylesheet" href="https://jaconn.my/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<?php

$error1 = $error2 = $error3 = $error4 = $error5 = $error6 = "";

function getErrors(int $n)
{
    $result = [];

    for($i = 1; $i <= 6; $i++)
    {
        if($n % 2)  array_push($result, $i); 

        $n = floor($n / 2);

        if($n < 1) break;
    }
    return $result;
}

if(isset($_GET['error']))
{

    $error1 = "Fill in all blank spaces";
    $error2 = "Name already taken";
    $error3 = "Incorrect e-mail address";
    $error4 = "This e-mail is used for another account";
    $error5 = "Password is too short";
    $error6 = "Passwords are not the same";


    for($i = 1; $i <= 6; $i++)
    {
        $e = 'error' . $i;

        if(in_array($i, getErrors($_GET['error'])))
        {            
            continue;
        }
        $$e = '';
    }
}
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
        Create your account!
        <br>
        <div class="input-error">
            <?php echo $error1; ?>
        </div>
        <form  method="post" action="create.php">
            <input type="text" name="nick" placeholder="Nickname" value="">
            <div class="input-error">
                <?php echo $error2; ?>
            </div>
            <input type="text" name="email" placeholder="E-mail address">
            <div class="input-error">
                <?php echo $error3; echo $error4; ?>
            </div>
            <input type="password" name="pass" placeholder="Password">
            <div class="input-error">
                <?php echo $error5; ?>
            </div>
            <input type="password" name="pass_repeat" placeholder="Repeat password">
            <div class="input-error">
                <?php echo $error6; ?>
            </div>
            <input id="submit" type="submit" value="Create account">
        </form>
        <div id="instead"><a href="https://jaconn.my/login">Log in instead</a></div>  
    </div>
<script>
history.replaceState({}, "", location.pathname);
</script>
</body>		