<?php if(!isset($_COOKIE['username'])) { header('Location: https://jaconn.my/login'); }

# LOGGING OUT HANDLING

session_start();

setcookie('loggedin', 0, [
    "expires" => time() - 1,
    "path" => "/",
    "domain" => ".jaconn.my"
]);
unset($_COOKIE['loggedin']);

setcookie('username', '', [
    "expires" => time() - 1,
    "path" => "/",
    "domain" => ".jaconn.my" 
    ]);
unset($_COOKIE['username']);


setcookie('user_id', 0, [
    "expires" => time() - 1,
    "path" => "/",
    "domain" => ".jaconn.my"
]);
unset($_COOKIE['user_id']);

header('Location: https://jaconn.my?loggedout=1');

die();

?>	