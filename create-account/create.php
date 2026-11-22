<?php if(isset($_COOKIE['username'])) { header('Location: http://jaconn.my'); }

# ACCOUNT CREATION HANDLING

session_start();

$server = getenv('DB_HOST');
$name = getenv('DB_USER');
$pass = getenv('DB_PASS');
$db = getenv('DB_NAME');

$email_check = '/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}\b/';
$user_nick = $_POST['nick'];
$user_email = $_POST['email'];
$user_pass = $_POST['pass'];
$user_pass2 = $_POST['pass_repeat'];

$connection = new mysqli($server, $name, $pass, $db);

$query = "INSERT INTO users VALUES (NULL, '$user_nick', '$user_email', '$user_pass');";
$error = 0;

$err_1 = empty($user_nick) || empty($user_email) || empty($user_pass);
$err_2 = mysqli_num_rows(mysqli_query($connection, "SELECT * FROM users WHERE nickname='$user_nick'")) != 0;
$err_3 = !(preg_match($email_check, $user_email));
$err_4 = mysqli_num_rows(mysqli_query($connection, "SELECT * FROM users WHERE email='$user_email'")) !=0;
$err_5 = !(strlen($user_pass) >= 8);
$err_6 = !($user_pass == $user_pass2);

if ($err_1) { $error = 1;  header("Location: http://create-account.jaconn.my?error=1");  exit(); }
if ($err_2) { $error += 2; }
if ($err_3) { $error += 4; }
if ($err_4) { $error += 8; }
if ($err_5) { $error += 16; }
if ($err_6) { $error += 32; }

if ($error != 0)
{
    header("Location: http://create-account.jaconn.my?error=$error");
    exit();
}

elseif($result = $connection -> query($query))
{
    header('Location: http://jaconn.my?created=1');

    $result -> free_result();
}
else {die();}
?>