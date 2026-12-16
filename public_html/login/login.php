<?php if(isset($_COOKIE['username'])) { header('Location: https://jaconn.my'); }

session_start();

# LOGIN HANDLING

require("../../private/credentials.php");

$user_nick = $_POST['login'];
$user_pass = $_POST['pass'];

$connection = new mysqli($server, $name, $pass, $db);

$find_user = "SELECT * FROM users WHERE nickname='$user_nick'";


if($result = $connection -> query($find_user))
{
    
$row = mysqli_fetch_array($result);

$error1 = mysqli_num_rows(mysqli_query($connection, "SELECT * FROM users WHERE nickname='$user_nick'")) == 0;
$error2 = $row[3] != $user_pass;

if ($error1) { header("Location: https://jaconn.my/login?error=1");  exit(); }
if ($error2) { header("Location: https://jaconn.my/login?error=2");  exit(); }


setcookie('loggedin', 1, [
    "expires" => time() + 60*24,
    "path" => "/",
    "domain" => ".jaconn.my"
]);

setcookie("user_id", $row[0], [
    "expires" => time() + 60*24,
    "path" => "/",
    "domain" => ".jaconn.my"
]);

setcookie("username", $user_nick, [
    "expires" => time() + 60*24,
    "path" => "/",
    "domain" => ".jaconn.my"
]);

    $result -> free_result();
    
    header('Location: https://jaconn.my?loggedin=1');
}
else {die;}
?>		